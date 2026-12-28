<?php

namespace App\Services\FormReader\Revisiones;

use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Cotizacion\CotizacionConfiguracion;
use App\Services\FormReader\Cotizacion\EmisionPolizaApi;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Support\FormReader\Rut;
use App\Support\FormReader\ValidadorRut;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Reapertura de un formulario finalizado para corregir los errores que impidieron enviarlo a la
 * API Emisión Póliza (envío rechazado, con error o no enviado).
 *
 *  1. Verifica que el documento esté finalizado y que su último envío permita reabrir (punto 3.4):
 *     respuesta HTTP 4xx o 5xx, o no se pudo enviar (sin conexión, bloqueantes, configuración,
 *     API deshabilitada, o el documento se finalizó y no tiene envíos). Con HTTP 2xx no se reabre.
 *     Si había un reintento automático programado, se cancela: el reintento no envía un documento
 *     que volvió a estar en revisión.
 *  2. Anula la última revisión cerrada (FormReviewWorkflow::reabrir): el documento vuelve a quedar
 *     editable en esa revisión. Al cerrarla de nuevo, la cotización se arma y se envía otra vez
 *     con el mismo IdentificadorExterno (para la API es un reintento de la misma venta).
 *  3. Registra en la bitácora (tipo "proceso-ocr-digitacion") UN registro POR CADA RUT válido del
 *     formulario: "El formulario X fue reabierto por el usuario Y para corregir errores".
 *     Si el formulario no tiene ningún RUT válido, se registra uno sin RUT.
 */
class ReaperturaCorreccion
{
    public function __construct(private readonly FormReviewWorkflow $flujo)
    {
    }

    /** null si el documento se puede reabrir para corregir; si no, el motivo. */
    public function motivoNoPuedeReabrir(FormDocument $document): ?string
    {
        if (! $document->estaBloqueado()) {
            return 'El documento no está finalizado: se puede editar directamente.';
        }
        $ultimo = FormCotizacionEnvio::ultimoDe($document->id);
        if ($ultimo === null) {
            // Finalizado sin ningún envío registrado: no se pudo enviar (sólo con el envío activo).
            return $this->envioActivo()
                ? null
                : 'El documento no tiene envíos a la API Emisión Póliza y el envío está deshabilitado.';
        }
        if (! $ultimo->permiteReabrir()) {
            $http = (int) ($ultimo->http_status ?? 0);

            return $http >= 200 && $http < 300
                ? "La API Emisión Póliza recibió la cotización (HTTP {$http}): no se puede reabrir."
                : 'El documento ya fue enviado correctamente a la API Emisión Póliza.';
        }

        return null;
    }

    /** true si el envío a la API Emisión Póliza está activo (api.habilitado). */
    private function envioActivo(): bool
    {
        try {
            return app(EmisionPolizaApi::class)->habilitada();
        } catch (Throwable) {
            return false;
        }
    }

    /** Cancela el reintento automático pendiente del envío (lo deja sin hora programada). */
    private function cancelarReintento(?FormCotizacionEnvio $envio): void
    {
        if ($envio === null || $envio->proximo_reintento_at === null) {
            return;
        }
        try {
            $envio->forceFill([
                'proximo_reintento_at' => null,
                'mensaje'              => mb_substr(trim((string) $envio->mensaje).' · Reintento automático cancelado: el formulario se reabrió para corregir.', 0, 500),
            ])->save();
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo cancelar el reintento automático al reabrir', ['envio' => $envio->id, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Reabre el documento y registra la bitácora. Devuelve la cantidad de registros de bitácora.
     *
     * @throws FormReaderException si no se puede reabrir
     */
    public function reabrir(FormDocument $document, int $userId, string $usuario): int
    {
        if ($motivo = $this->motivoNoPuedeReabrir($document)) {
            throw new FormReaderException($motivo);
        }

        $ultimo = FormCotizacionEnvio::ultimoDe($document->id);
        $this->flujo->reabrir($document);
        $document->refresh();
        // El job de reintento también revisa que el documento siga finalizado; esto limpia la pantalla.
        $this->cancelarReintento($ultimo);

        Log::info('[FormReader] Formulario reabierto para corregir errores de envío', [
            'document' => $document->id, 'user_id' => $userId, 'envio' => $ultimo?->id,
        ]);

        return $this->registrarBitacora($document, $userId, $usuario, $ultimo);
    }

    /**
     * Un registro de bitácora por cada RUT válido del formulario. Un error aquí no revierte la
     * reapertura (queda en el log).
     */
    private function registrarBitacora(FormDocument $document, int $userId, string $usuario, ?FormCotizacionEnvio $envio): int
    {
        try {
            [$cobroId, $empresaId] = CotizacionConfiguracion::nominasAsociadas()[0]
                ?? [1, (int) (auth()->user()->empresa_id ?? 1)];

            $bitacoraTipo = BitacoraTipo::where('clasificacion', 'proceso-ocr-digitacion')
                ->where('cobro_id', $cobroId)
                ->first();
            if (! $bitacoraTipo) {
                Log::warning('[FormReader] Bitácora: no existe el tipo "proceso-ocr-digitacion" para la nómina', ['cobro_id' => $cobroId, 'document' => $document->id]);

                return 0;
            }

            $campos = FormField::where('form_document_id', $document->id)
                ->orderBy('page_number')->orderBy('position')->get();
            $ruts = $this->ruts($campos);
            if ($ruts === []) {
                $ruts = [[null, null, 'sin RUT válido']];
            }

            $fecha = now();
            $motivo = $envio
                ? 'Último envío: '.$envio->motivoReapertura().($envio->mensaje ? ' – '.$envio->mensaje : '')
                : 'Sin envíos: el formulario se finalizó y la cotización no se envió.';
            $texto = '<p>El formulario <strong>'.e($document->original_name).'</strong> (Id '.$document->id.') fue reabierto por <strong>'
                .e($usuario).'</strong> el '.$fecha->format('d-m-Y H:i').' para corregir errores.</p>'
                .'<p>'.e($motivo).'</p>'
                .'<p>Se anuló la última revisión cerrada; al cerrarla nuevamente la cotización se enviará otra vez a la API Emisión Póliza.</p>';

            foreach ($ruts as [$rut, $dv, $campo]) {
                Bitacora::createBitacora([
                    'bitacora_tipo_id' => $bitacoraTipo->id,
                    'categoria'        => $bitacoraTipo->descripcion,
                    'fecha'            => $fecha,
                    'glosa'            => mb_substr("Formulario {$document->original_name} Id: {$document->id} reabierto por {$usuario} para corregir errores"
                        .($rut !== null ? " · Rut: {$rut}-{$dv}" : ''), 0, 250),
                    'parametro1'       => 'Usuario: '.$usuario,
                    'parametro2'       => mb_substr('Campo: '.$campo, 0, 250),
                    'parametro3'       => 'Documento Id: '.$document->id,
                    'parametro4'       => mb_substr('Último envío: '.($envio?->estado ?? '—').($envio?->http_status ? ' HTTP '.$envio->http_status : ''), 0, 250),
                    'rut'              => $rut,
                    'texto'            => $texto,
                    'clasificacion'    => 'proceso',
                    'modulo'           => 'deuda',
                    'modulo_id'        => $document->id,
                    'modulo_type'      => FormDocument::class,
                    'empresa_id'       => $empresaId,
                    'cobro_id'         => $cobroId,
                ]);
            }

            return count($ruts);
        } catch (Throwable $e) {
            Log::error('[FormReader] Bitácora de reapertura: no se pudo registrar', [
                'document' => $document->id, 'error' => $e->getMessage(), 'linea' => $e->getLine(), 'archivo' => $e->getFile(),
            ]);

            return 0;
        }
    }

    /**
     * RUT válidos (con dígito verificador correcto) de los campos de RUT del formulario, sin repetir.
     * Se ignora el índice de empresa ("61.981.240-9/01").
     *
     * @return array<int, array{0: int, 1: string, 2: string}>  [rut, dv, nombre del campo]
     */
    private function ruts($campos): array
    {
        $ruts = [];
        foreach ($campos as $campo) {
            if (! ValidadorRut::esCampoRut($campo->key) || trim((string) $campo->value) === '') {
                continue;
            }
            if (ValidadorRut::error($campo->value) !== null) {
                continue;
            }
            $limpio = Rut::normalize(trim(explode('/', (string) $campo->value)[0]));
            $cuerpo = (int) substr($limpio, 0, -1);
            $ruts[$cuerpo] ??= [$cuerpo, substr($limpio, -1), (string) $campo->key];
        }

        return array_values($ruts);
    }
}
