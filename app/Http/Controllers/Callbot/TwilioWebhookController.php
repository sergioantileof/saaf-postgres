<?php

namespace App\Http\Controllers\Callbot;

use App\Http\Controllers\Controller;
use App\Models\Call;
use App\Services\Callbot\CallCaseService;
use App\Services\Callbot\CallFlowService;
use App\Services\Callbot\TwimlBuilder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Webhooks que Twilio invoca durante la llamada.
 * Ante cualquier error se responde TwiML válido, para que el cliente
 * escuche una despedida en vez del mensaje genérico de error de Twilio.
 */
class TwilioWebhookController extends Controller
{
    public function __construct(
        protected CallFlowService $flow,
        protected CallCaseService $cases,
    ) {}

    /** El cliente contestó */
    public function voice(Request $request, string $call): Response
    {
        try {
            return $this->flow->answer($this->findCall($call), $request->post());
        } catch (Throwable $e) {
            $this->report('voice', $call, $e);

            return TwimlBuilder::goodbye();
        }
    }

    /** Respuesta hablada del cliente */
    public function gather(Request $request, string $call): Response
    {
        try {
            $stage = (string) $request->query('stage', CallFlowService::STAGE_QUESTION);
            $step = (int) $request->query('step', 0);

            return $this->flow->gather($this->findCall($call), $stage, $step, $request->post());
        } catch (Throwable $e) {
            $this->report('gather', $call, $e);

            return TwimlBuilder::goodbye();
        }
    }

    /** Cambios de estado de la llamada */
    public function status(Request $request, string $call): Response
    {
        try {
            $this->cases->handleStatusCallback($this->findCall($call), $request->post());
        } catch (Throwable $e) {
            $this->report('status', $call, $e);
        }

        // Se responde 204 siempre para que Twilio no reintente indefinidamente
        return response('', 204);
    }

    /** Grabación disponible */
    public function recording(Request $request, string $call): Response
    {
        try {
            $this->cases->handleRecording($this->findCall($call), $request->post());
        } catch (Throwable $e) {
            $this->report('recording', $call, $e);
        }

        return response('', 204);
    }

    protected function findCall(string $uuid): Call
    {
        return Call::with(['callCase', 'script'])->where('uuid', $uuid)->firstOrFail();
    }

    protected function report(string $hook, string $call, Throwable $e): void
    {
        Log::error("[Callbot] Error en webhook {$hook}", [
            'call' => $call,
            'error' => $e->getMessage(),
            'file' => $e->getFile().':'.$e->getLine(),
        ]);
    }
}
