<?php

namespace App\Jobs\FormReader;

use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use App\Services\FormReader\Cotizacion\EmisionPolizaApi;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Envía en segundo plano el JSON Cotización a la API Emisión Póliza.
 *
 * Se usa con api.modo = "cola" y para reintentar envíos que fallaron por 5xx o falta de conexión.
 * Los rechazos 4xx no se reintentan (hay que corregir los datos). La cantidad de intentos es
 * api.reintentos (configuraciones), con esperas crecientes. Cada intento queda en
 * form_cotizacion_envios. Corre en la cola del OCR (form-reader).
 */
class EnviarEmisionPolizaJob implements ShouldQueue
{
    use Queueable;

    /** Límite duro; el número real de intentos lo controla api.reintentos en handle(). */
    public int $tries = 10;

    public int $timeout = 120;

    public function __construct(
        public readonly int $documentId,
        public readonly ?int $userId = null,
        public readonly string $origen = FormCotizacionEnvio::ORIGEN_REINTENTO,
    ) {
        $this->onConnection(config('form_reader.queue.connection'));
        $this->onQueue(config('form_reader.queue.name'));
    }

    /** Esperas entre intentos (segundos). */
    public function backoff(): array
    {
        return [120, 600, 1800, 3600];
    }

    public function handle(EmisionPolizaApi $api): void
    {
        $document = FormDocument::find($this->documentId);
        if (! $document || ! $document->status->hasData()) {
            return;
        }

        $parametros = $api->parametros();
        if (! ($parametros['habilitado'] ?? false)) {
            return;
        }

        // Ya quedó enviado (por ejemplo, un reenvío manual mientras esperaba en la cola).
        $ultimo = FormCotizacionEnvio::ultimoDe($document->id);
        if ($ultimo && $ultimo->exitoso() && $this->origen === FormCotizacionEnvio::ORIGEN_REINTENTO) {
            return;
        }

        $envio = $api->enviar($document, $this->userId, $this->origen);

        if ($envio->reintentable()) {
            $maximo = max(1, (int) ($parametros['reintentos'] ?? 3));
            if ($this->attempts() < $maximo) {
                // Se lanza para que la cola lo reintente con backoff().
                throw new RuntimeException('Envío de cotización a la API Emisión Póliza fallido (documento '.$document->id.'): '.$envio->mensaje);
            }
            Log::warning('[FormReader] API Emisión Póliza: se agotaron los reintentos', ['document_id' => $document->id, 'intentos' => $this->attempts()]);
        }
    }

    public function failed(?Throwable $e): void
    {
        Log::error('[FormReader] API Emisión Póliza: el job de envío terminó con error', [
            'document_id' => $this->documentId,
            'error'       => $e?->getMessage(),
        ]);
    }
}
