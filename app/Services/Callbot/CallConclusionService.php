<?php

namespace App\Services\Callbot;

use App\Enums\CallOutcome;
use App\Enums\CallStatus;
use App\Enums\Speaker;
use App\Models\Call;
use App\Models\CallConclusion;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Genera y guarda la conclusión del llamado.
 * Las llamadas sin conversación real se resuelven localmente (sin costo de IA);
 * las que tienen diálogo con el titular se analizan con Claude.
 */
class CallConclusionService
{
    public function __construct(
        protected ClaudeClient $claude,
        protected ScriptRenderer $renderer,
        protected CallCaseService $cases,
    ) {}

    /**
     * @throws Throwable  Si Claude falla: el Job reintenta y, al agotar intentos, usa fallback()
     */
    public function conclude(Call $call): CallConclusion
    {
        $call->loadMissing(['callCase', 'script', 'transcripts']);

        if ($call->concluded && $call->conclusion) {
            return $call->conclusion; // Idempotente: Twilio puede reenviar el webhook final
        }

        $data = $this->localOutcome($call) ?? $this->analyzeWithClaude($call);

        return $this->persist($call, $data);
    }

    /**
     * Conclusión de respaldo cuando Claude no pudo responder tras todos los reintentos.
     */
    public function fallback(Call $call, string $error): CallConclusion
    {
        return $this->persist($call->loadMissing('callCase'), [
            'outcome' => CallOutcome::Other,
            'summary' => 'No fue posible generar la conclusión automática. Revise la transcripción manualmente.',
            'requires_human_followup' => true,
            'followup_reason' => 'Error de análisis automático: '.mb_substr($error, 0, 200),
            'confidence' => 0,
        ]);
    }

    /**
     * Casos que no requieren IA.
     */
    protected function localOutcome(Call $call): ?array
    {
        if ($call->status !== CallStatus::Completed || ! $call->answered_at) {
            return [
                'outcome' => CallOutcome::NoContact,
                'summary' => 'No hubo contacto: '.mb_strtolower($call->status->label()).'.'
                    .($call->error_message ? ' Detalle: '.$call->error_message : ''),
                'confidence' => 1,
            ];
        }

        if (str_starts_with((string) $call->answered_by, 'machine') || $call->answered_by === 'fax') {
            return [
                'outcome' => CallOutcome::Voicemail,
                'summary' => 'Contestó un buzón de voz o contestador automático. No se dejó mensaje.',
                'confidence' => 1,
            ];
        }

        $identity = data_get($call->meta, 'identity');

        if ($identity === 'denied') {
            return [
                'outcome' => CallOutcome::WrongNumber,
                'summary' => 'La persona que contestó indicó no ser el titular. No se entregaron datos de la deuda.',
                'requires_human_followup' => true,
                'followup_reason' => 'Verificar y actualizar el teléfono del deudor.',
                'confidence' => 0.8,
            ];
        }

        $customerTurns = $call->transcripts->where('speaker', Speaker::Customer)->count();

        if ($customerTurns === 0 || $identity === 'unconfirmed') {
            return [
                'outcome' => CallOutcome::NoResponse,
                'summary' => 'La llamada fue contestada, pero no se logró confirmar la identidad ni obtener respuesta del cliente.',
                'confidence' => 0.9,
            ];
        }

        return null;
    }

    /**
     * Pide a Claude que interprete la conversación.
     *
     * @throws Throwable
     */
    protected function analyzeWithClaude(Call $call): array
    {
        $case = $call->callCase;
        $vars = $this->renderer->variables($case);
        $outcomes = collect(CallOutcome::cases())
            ->map(fn (CallOutcome $o) => "  - {$o->value}: {$o->label()}")
            ->implode("\n");

        $system = <<<PROMPT
Eres un analista de cobranza. Recibirás la transcripción de un llamado automático entre un bot y un deudor.
La transcripción de la voz del cliente proviene de reconocimiento automático y puede tener errores: interpreta la intención.

Responde SOLO con un objeto JSON válido con esta estructura:
{
  "outcome": "<uno de los valores permitidos>",
  "summary": "Resumen en español, máximo 3 frases, de lo que señaló el cliente",
  "customer_sentiment": "positivo" | "neutral" | "negativo",
  "promised_amount": número en pesos sin puntos ni símbolos, o null,
  "promised_date": "YYYY-MM-DD" o null (resuelve fechas relativas como "el viernes" usando la fecha del llamado),
  "requires_human_followup": true | false,
  "followup_reason": "motivo" o null,
  "key_points": ["punto clave 1", "punto clave 2"],
  "confidence": número entre 0 y 1 sobre tu certeza en la clasificación
}

Valores permitidos para "outcome":
{$outcomes}

Criterios:
- payment_promise solo si el cliente se compromete explícitamente a pagar (con fecha o monto).
- Marca requires_human_followup = true si pide convenio, disputa la deuda, pide hablar con una persona,
  menciona un problema grave (cesantía, enfermedad) o si la transcripción es confusa.
- No inventes datos que el cliente no dijo.
PROMPT;

        $callDate = ($call->answered_at ?? $call->created_at)
            ->setTimezone(config('callbot.dispatch.timezone'))
            ->locale('es')
            ->isoFormat('dddd D [de] MMMM [de] YYYY');

        $user = "Fecha del llamado: {$callDate}\n"
            ."Cliente: {$vars['{nombre}']} (RUT {$case->debtor_rut})\n"
            ."Deuda: {$vars['{monto}']} con vencimiento {$vars['{fecha_vencimiento}']}\n"
            .'Modo del bot: '.$call->mode->label()."\n\n"
            ."Transcripción:\n".$call->transcriptAsText();

        $result = $this->claude->json(
            config('callbot.claude.conclusion_model'),
            $system,
            [['role' => 'user', 'content' => $user]],
            config('callbot.claude.max_tokens_conclusion'),
            config('callbot.claude.timeout_conclusion'),
        );

        return $this->normalize($result['data']) + [
            'model' => $result['model'],
            'raw_response' => ['data' => $result['data'], 'usage' => $result['usage']],
        ];
    }

    /** Valida y normaliza el JSON de Claude para que nunca rompa la base de datos */
    protected function normalize(array $data): array
    {
        $outcome = CallOutcome::tryFrom((string) ($data['outcome'] ?? '')) ?? CallOutcome::Other;

        $date = null;
        if (! empty($data['promised_date'])) {
            try {
                $date = Carbon::createFromFormat('Y-m-d', (string) $data['promised_date'])->toDateString();
            } catch (Throwable) {
                $date = null; // Fecha mal formada: se descarta
            }
        }

        $amount = $data['promised_amount'] ?? null;
        $amount = is_numeric($amount) ? (float) $amount : null;

        $sentiment = in_array($data['customer_sentiment'] ?? null, ['positivo', 'neutral', 'negativo'], true)
            ? $data['customer_sentiment'] : null;

        return [
            'outcome' => $outcome,
            'summary' => trim((string) ($data['summary'] ?? 'Sin resumen.')),
            'customer_sentiment' => $sentiment,
            'promised_amount' => $amount,
            'promised_date' => $date,
            'requires_human_followup' => (bool) ($data['requires_human_followup'] ?? false) || $outcome === CallOutcome::Other,
            'followup_reason' => $data['followup_reason'] ?? null,
            'key_points' => array_values(array_filter(Arr::wrap($data['key_points'] ?? []), 'is_string')),
            'confidence' => is_numeric($data['confidence'] ?? null) ? max(0, min(1, (float) $data['confidence'])) : null,
        ];
    }

    /** Guarda la conclusión, marca la llamada y actualiza el estado del caso en una transacción */
    protected function persist(Call $call, array $data): CallConclusion
    {
        return DB::transaction(function () use ($call, $data) {
            $conclusion = CallConclusion::updateOrCreate(
                ['call_id' => $call->id],
                array_merge([
                    'call_case_id' => $call->call_case_id,
                    'customer_sentiment' => null,
                    'promised_amount' => null,
                    'promised_date' => null,
                    'requires_human_followup' => false,
                    'followup_reason' => null,
                    'key_points' => [],
                    'model' => null,
                    'raw_response' => null,
                ], $data, ['outcome' => $data['outcome']->value])
            );

            $call->forceFill(['concluded' => true])->save();

            $this->cases->applyOutcome($call->callCase, $data['outcome'], $call);

            Log::info('[Callbot] Conclusión registrada', [
                'call' => $call->uuid, 'outcome' => $data['outcome']->value,
            ]);

            return $conclusion;
        });
    }
}
