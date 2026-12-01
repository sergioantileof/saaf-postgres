<?php

namespace App\Services\Callbot;

use App\Enums\CallStatus;
use App\Enums\ScriptMode;
use App\Enums\Speaker;
use App\Exceptions\Callbot\ClaudeException;
use App\Models\Call;
use App\Models\CallScript;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Orquesta la conversación en vivo: decide qué TwiML devolver a Twilio en cada webhook
 * y registra cada turno en la transcripción.
 *
 * Etapas (parámetro "stage" en la URL del Gather):
 *   identity      -> confirma que habla con el titular antes de mencionar la deuda
 *   question      -> modo A: preguntas fijas del guion (parámetro "step" = índice)
 *   conversation  -> modo B: respuestas generadas por Claude en tiempo real
 */
class CallFlowService
{
    public const STAGE_IDENTITY = 'identity';
    public const STAGE_QUESTION = 'question';
    public const STAGE_CONVERSATION = 'conversation';

    /** Reintentos cuando el cliente no responde nada a una misma pregunta */
    protected const MAX_SILENT_RETRIES = 1;

    public function __construct(
        protected ScriptRenderer $renderer,
        protected ClaudeClient $claude,
    ) {}

    /* =====================================================================
     |  1) El cliente contestó: Twilio llama al webhook "voice"
     * ===================================================================== */
    public function answer(Call $call, array $payload): Response
    {
        $answeredBy = $payload['AnsweredBy'] ?? null;

        $call->forceFill([
            'status' => CallStatus::InProgress,
            'answered_at' => $call->answered_at ?? now(),
            'answered_by' => $answeredBy ?: $call->answered_by,
        ])->save();

        // Contestador automático: no se deja mensaje para no exponer la deuda a terceros
        if ($answeredBy && (str_starts_with($answeredBy, 'machine') || $answeredBy === 'fax')) {
            $call->addTranscript(Speaker::System, 'Contestador automático detectado. Se cortó sin dejar mensaje.');

            return (new TwimlBuilder)->hangup()->toResponse();
        }

        $script = $call->script;
        $twiml = $this->builderFor($script);

        $disclosure = str_replace(':empresa', config('callbot.bot.company_name'), config('callbot.bot.disclosure'));
        $this->botSays($call, $twiml, $disclosure);

        // Confirmación de identidad antes de leer cualquier dato de la deuda
        $question = '¿Me comunico con '.$this->renderer->render('{nombre}', $call->callCase).'?';

        return $this->ask($call, $twiml, $question, self::STAGE_IDENTITY, 0);
    }

    /* =====================================================================
     |  2) Twilio envía lo que dijo el cliente: webhook "gather"
     * ===================================================================== */
    public function gather(Call $call, string $stage, int $step, array $payload): Response
    {
        $speech = trim((string) ($payload['SpeechResult'] ?? ''));
        $confidence = isset($payload['Confidence']) ? (float) $payload['Confidence'] : null;

        $twiml = $this->builderFor($call->script);

        // --- El cliente no dijo nada -------------------------------------
        if ($speech === '') {
            $retryKey = "silent.{$stage}.{$step}";
            $retries = (int) data_get($call->meta, $retryKey, 0);

            if ($retries < self::MAX_SILENT_RETRIES) {
                $this->setMeta($call, $retryKey, $retries + 1);
                $this->botSays($call, $twiml, config('callbot.bot.no_input_message'));

                return $this->ask($call, $twiml, $this->lastBotQuestion($call), $stage, $step, record: false);
            }

            $call->addTranscript(Speaker::System, 'El cliente no respondió.', null, $step);

            // Sin respuesta en identidad: no se entrega información de la deuda
            if ($stage === self::STAGE_IDENTITY) {
                $this->setMeta($call, 'identity', 'unconfirmed');

                return $this->close($call, $twiml, config('callbot.bot.fallback_goodbye'));
            }

            return $this->advance($call, $twiml, $stage, $step);
        }

        // --- El cliente habló --------------------------------------------
        $call->addTranscript(Speaker::Customer, $speech, $confidence, $step);

        return match ($stage) {
            self::STAGE_IDENTITY => $this->handleIdentity($call, $twiml, $speech),
            self::STAGE_CONVERSATION => $this->handleConversation($call, $twiml),
            default => $this->advance($call, $twiml, $stage, $step),
        };
    }

    /* =====================================================================
     |  Etapas
     * ===================================================================== */

    protected function handleIdentity(Call $call, TwimlBuilder $twiml, string $speech): Response
    {
        $answer = $this->classifyIdentity($speech);

        if ($answer === 'no') {
            $this->setMeta($call, 'identity', 'denied');

            return $this->close($call, $twiml, 'Disculpe la molestia. Que tenga un buen día.');
        }

        if ($answer === 'unknown') {
            $retries = (int) data_get($call->meta, 'identity_retries', 0);

            if ($retries < 1) {
                $this->setMeta($call, 'identity_retries', $retries + 1);
                $question = 'Disculpe, ¿usted es '.$this->renderer->render('{nombre}', $call->callCase).'? Por favor responda sí o no.';

                return $this->ask($call, $twiml, $question, self::STAGE_IDENTITY, 0);
            }

            $this->setMeta($call, 'identity', 'unconfirmed');

            return $this->close($call, $twiml, config('callbot.bot.fallback_goodbye'));
        }

        // Identidad confirmada: se lee el guion
        $this->setMeta($call, 'identity', 'confirmed');
        $this->botSays($call, $twiml, $call->rendered_script ?: $this->renderer->renderBody($call->script, $call->callCase));

        $questions = $call->script->questionList();

        if ($call->mode === ScriptMode::Conversational) {
            $opening = $questions[0] ?? '¿Qué nos puede comentar respecto a este pago?';

            return $this->ask($call, $twiml, $this->renderer->render($opening, $call->callCase), self::STAGE_CONVERSATION, 0);
        }

        if ($questions === []) {
            return $this->close($call, $twiml);
        }

        return $this->ask($call, $twiml, $this->renderer->render($questions[0], $call->callCase), self::STAGE_QUESTION, 0);
    }

    /** Modo A: pasa a la siguiente pregunta fija o cierra la llamada */
    protected function advance(Call $call, TwimlBuilder $twiml, string $stage, int $step): Response
    {
        if ($stage === self::STAGE_CONVERSATION) {
            return $this->handleConversation($call, $twiml);
        }

        $questions = $call->script->questionList();
        $next = $step + 1;

        $call->forceFill(['current_step' => $next])->save();

        if (isset($questions[$next])) {
            return $this->ask($call, $twiml, $this->renderer->render($questions[$next], $call->callCase), self::STAGE_QUESTION, $next);
        }

        return $this->close($call, $twiml);
    }

    /** Modo B: Claude genera la siguiente respuesta del bot */
    protected function handleConversation(Call $call, TwimlBuilder $twiml): Response
    {
        $call->increment('customer_turns');

        if ($call->customer_turns >= config('callbot.bot.max_conversation_turns')) {
            return $this->close($call, $twiml);
        }

        try {
            $result = $this->conversationalReply($call->fresh(['callCase', 'script', 'transcripts']));
        } catch (Throwable $e) {
            // Si Claude falla o se demora, se cierra de forma amable sin dejar al cliente en silencio
            Log::warning('[Callbot] Falla en modo conversacional, se cierra la llamada', [
                'call' => $call->uuid, 'error' => $e->getMessage(),
            ]);
            $this->setMeta($call, 'conversation_error', Str::limit($e->getMessage(), 250));

            return $this->close($call, $twiml);
        }

        if ($result['end_call']) {
            $this->botSays($call, $twiml, $result['reply']);

            return $this->close($call, $twiml);
        }

        return $this->ask($call, $twiml, $result['reply'], self::STAGE_CONVERSATION, (int) $call->customer_turns);
    }

    /**
     * Pide a Claude la próxima frase del bot.
     *
     * @return array{reply: string, end_call: bool}
     *
     * @throws ClaudeException
     */
    public function conversationalReply(Call $call): array
    {
        $case = $call->callCase;
        $script = $call->script;

        $system = <<<PROMPT
Eres un asistente virtual de cobranza telefónica de {$this->companyName()} y hablas por teléfono con un cliente en Chile.
Tu objetivo es informar la deuda y obtener un compromiso de pago (fecha y monto), una solicitud de convenio o el motivo de no pago.

Reglas obligatorias:
- Responde en español de Chile, con trato de "usted", cordial y profesional.
- Máximo 2 frases cortas por respuesta: tu texto será leído por una voz sintética.
- Nunca amenaces, presiones, ridiculices ni menciones consecuencias que no estén en el guion.
- No inventes montos, fechas, descuentos ni condiciones que no aparezcan en los datos.
- Si el cliente dice que no es el titular, pide disculpas y termina sin dar detalles.
- Si el cliente pide hablar con una persona, dile que un ejecutivo lo contactará y termina.
- Si el cliente ya dio un compromiso claro o no quiere seguir, agradece y termina.
- No uses números en dígitos para montos; escríbelos en palabras.

Responde SOLO con un objeto JSON: {"reply": "texto a decir", "end_call": true|false}
PROMPT;

        if ($script->conversation_instructions) {
            $system .= "\n\nInstrucciones adicionales del guion:\n".$script->conversation_instructions;
        }

        $vars = $this->renderer->variables($case);
        $context = "Datos del caso:\n"
            ."- Cliente: {$vars['{nombre}']}\n"
            ."- Monto adeudado: {$vars['{monto_palabras}']}\n"
            ."- Vencimiento: {$vars['{fecha_vencimiento}']} ({$vars['{dias_mora}']} días de mora)\n"
            ."- Documento: {$vars['{documento}']}\n"
            .'- Fecha de hoy: '.now(config('callbot.dispatch.timezone'))->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY')."\n\n"
            ."Guion leído al cliente:\n".($call->rendered_script ?? '')."\n\n"
            ."Conversación hasta ahora:\n".$call->transcriptAsText()."\n\n"
            .'Genera la siguiente intervención del bot.';

        $result = $this->claude->json(
            config('callbot.claude.conversation_model'),
            $system,
            [['role' => 'user', 'content' => $context]],
            config('callbot.claude.max_tokens_conversation'),
            config('callbot.claude.timeout_conversation'),
        );

        $reply = trim((string) ($result['data']['reply'] ?? ''));

        if ($reply === '') {
            throw new ClaudeException('Claude no entregó el campo "reply"');
        }

        return [
            'reply' => Str::limit($reply, 600, ''),
            'end_call' => (bool) ($result['data']['end_call'] ?? false),
        ];
    }

    /* =====================================================================
     |  Utilidades
     * ===================================================================== */

    /** Lee una frase y la registra como turno del bot */
    protected function botSays(Call $call, TwimlBuilder $twiml, string $text): void
    {
        if (trim($text) === '') {
            return;
        }

        $twiml->say($text);
        $call->addTranscript(Speaker::Bot, $text, null, $call->current_step);
    }

    /** Hace una pregunta y espera la respuesta hablada */
    protected function ask(Call $call, TwimlBuilder $twiml, string $question, string $stage, int $step, bool $record = true): Response
    {
        if ($record) {
            $call->addTranscript(Speaker::Bot, $question, null, $step);
            $this->setMeta($call, 'last_question', $question);
        }

        $twiml->gather(
            $this->webhookUrl('callbot.twilio.gather', $call, ['stage' => $stage, 'step' => $step]),
            fn (TwimlBuilder $g) => $g->say($question),
        );

        // Si Gather termina sin action (no debería por actionOnEmptyResult), se despide
        $twiml->say(config('callbot.bot.fallback_goodbye'))->hangup();

        return $twiml->toResponse();
    }

    /** Despedida y corte */
    protected function close(Call $call, TwimlBuilder $twiml, ?string $message = null): Response
    {
        $message ??= $call->script
            ? $this->renderer->render($call->script->closing_message, $call->callCase)
            : config('callbot.bot.fallback_goodbye');

        $this->botSays($call, $twiml, $message);

        return $twiml->hangup()->toResponse();
    }

    protected function lastBotQuestion(Call $call): string
    {
        return (string) data_get($call->meta, 'last_question', '¿Me puede repetir, por favor?');
    }

    protected function builderFor(?CallScript $script): TwimlBuilder
    {
        return new TwimlBuilder($script?->voice ?: null, $script?->language ?: null);
    }

    protected function setMeta(Call $call, string $key, mixed $value): void
    {
        $meta = $call->meta ?? [];
        data_set($meta, $key, $value);
        $call->forceFill(['meta' => $meta])->save();
    }

    protected function companyName(): string
    {
        return (string) config('callbot.bot.company_name');
    }

    /**
     * Clasifica la respuesta a "¿hablo con X?" usando palabras clave.
     * Se evita llamar a Claude aquí para no agregar latencia al inicio de la llamada.
     *
     * @return 'yes'|'no'|'unknown'
     */
    public function classifyIdentity(string $speech): string
    {
        $text = ' '.preg_replace('/[^a-z ]/', ' ', Str::lower(Str::ascii($speech))).' ';

        $negatives = ['no soy', 'equivocad', 'no esta', 'no se encuentra', 'no conozco', 'no vive',
            'numero errado', 'no hay nadie', 'no es aqui', 'no lo conozco', 'no la conozco', 'salio', 'fallecio'];
        foreach ($negatives as $n) {
            if (str_contains($text, $n)) {
                return 'no';
            }
        }

        if (preg_match('/\b(si|soy yo|con el|con ella|el habla|ella habla|el mismo|la misma|correcto|asi es|efectivamente|claro|digame|yo soy)\b/', $text)) {
            return 'yes';
        }

        if (preg_match('/\bno\b/', $text)) {
            return 'no';
        }

        return 'unknown';
    }

    /** URL absoluta y pública del webhook (respeta CALLBOT_WEBHOOK_BASE_URL) */
    public function webhookUrl(string $routeName, Call $call, array $query = []): string
    {
        $path = route($routeName, array_merge(['call' => $call->uuid], $query), false);

        // Se usa solo esquema + host (+ puerto) de la URL base; la ruta ya viene en $path
        $base = parse_url((string) config('callbot.twilio.webhook_base_url'));
        $origin = ($base['scheme'] ?? 'https').'://'.($base['host'] ?? request()->getHost())
            .(isset($base['port']) ? ':'.$base['port'] : '');

        return $origin.$path;
    }
}
