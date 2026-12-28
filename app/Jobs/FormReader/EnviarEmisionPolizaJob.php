<?php

namespace App\Jobs\FormReader;

use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use App\Services\FormReader\Cotizacion\EmisionPolizaApi;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Envía en segundo plano el JSON Cotización a la API Emisión Póliza.
 *
 * Se usa con api.modo = "cola" y para los reintentos automáticos de envíos que fallaron por 5xx
 * o falta de conexión (punto 4.1). Los rechazos 4xx no se reintentan (hay que corregir los datos).
 *
 * Cada job es UN intento de la secuencia ($intento = 1, 2, ...). Si falla y quedan intentos
 * (1 + api.reintentos), programa el siguiente con la espera de api.espera_reintentos y deja la
 * hora en form_cotizacion_envios.proximo_reintento_at; así la pantalla muestra
 * "Reintento automático: intento N de M a las HH:MM". El job no se relanza con excepciones
 * (la cola no lo reintenta por su cuenta): la secuencia la controla EmisionPolizaApi.
 *
 * $envioPrevioId: registro que programó este reintento. Si mientras esperaba hubo otro envío del
 * documento (reenvío manual, comando), este reintento ya no corresponde y se descarta.
 * Corre en la cola del OCR (form-reader).
 */
class EnviarEmisionPolizaJob implements ShouldQueue
{
    use Queueable;

    /** Un intento por job: los reintentos se programan como jobs nuevos (ver handle()). */
    public int $tries = 1;

    public int $timeout = 120;

    public function __construct(
        public readonly int $documentId,
        public readonly ?int $userId = null,
        public readonly string $origen = FormCotizacionEnvio::ORIGEN_REINTENTO,
        public readonly int $intento = 1,
        public readonly ?int $envioPrevioId = null,
    ) {
        $this->onConnection(config('form_reader.queue.connection'));
        $this->onQueue(config('form_reader.queue.name'));
    }

    public function handle(EmisionPolizaApi $api): void
    {
        // Jobs encolados con la versión anterior no traen $intento ni $envioPrevioId.
        $intento = max(1, (int) ($this->intento ?? 1));
        $envioPrevioId = $this->envioPrevioId ?? null;

        $document = FormDocument::find($this->documentId);
        if (! $document || ! $document->status->hasData()) {
            return;
        }

        if (! $api->habilitada()) {
            return;
        }

        // Se reabrió para corregir (punto 3.4) mientras esperaba: se enviará al cerrar la revisión.
        if (! $document->estaBloqueado()) {
            Log::info('[FormReader] API Emisión Póliza: reintento descartado (el formulario se reabrió para corregir)', [
                'document_id' => $document->id, 'intento' => $intento,
            ]);

            return;
        }

        $ultimo = FormCotizacionEnvio::ultimoDe($document->id);

        // Ya quedó enviado (por ejemplo, un reenvío manual mientras esperaba en la cola).
        if ($ultimo && $ultimo->exitoso() && $this->origen === FormCotizacionEnvio::ORIGEN_REINTENTO) {
            return;
        }

        // Hubo otro envío después del que programó este reintento: esa secuencia manda.
        if ($envioPrevioId !== null && $ultimo && (int) $ultimo->id !== (int) $envioPrevioId) {
            Log::info('[FormReader] API Emisión Póliza: reintento descartado (hubo un envío posterior)', [
                'document_id' => $document->id, 'intento' => $intento, 'envio_previo' => $envioPrevioId, 'ultimo' => $ultimo->id,
            ]);

            return;
        }

        // El reintento que se ejecuta ya no está "pendiente".
        if ($ultimo && $ultimo->proximo_reintento_at !== null) {
            try {
                $ultimo->forceFill(['proximo_reintento_at' => null])->save();
            } catch (Throwable) {
                // sin la migración de trazabilidad no hay nada que limpiar
            }
        }

        $envio = $api->enviar($document, $this->userId, $this->origen, false, $intento);

        if ($envio->reintentable() && $api->programarReintento($envio, $document, $this->userId) === null) {
            Log::warning('[FormReader] API Emisión Póliza: se agotaron los reintentos', ['document_id' => $document->id, 'intentos' => $intento]);
        }
    }

    public function failed(?Throwable $e): void
    {
        Log::error('[FormReader] API Emisión Póliza: el job de envío terminó con error', [
            'document_id' => $this->documentId,
            'intento'     => $this->intento ?? 1,
            'error'       => $e?->getMessage(),
        ]);
    }
}
