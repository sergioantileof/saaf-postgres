<?php

namespace App\Livewire\FormReader;

use App\Enums\FormDocumentStatus;
use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use App\Services\FormReader\Cotizacion\EmisionPolizaApi;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\Revisiones\ReaperturaCorreccion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Seguimiento de los envíos a la API Emisión Póliza (tabla form_cotizacion_envios).
 *
 * Muestra cada intento de envío: cuándo, de qué documento, quién lo originó, el resultado
 * (enviado / rechazado / error / no enviado), el código HTTP, el motivo, la respuesta de la API
 * y el JSON enviado. Incluye el estado de la configuración de la integración y permite
 * reenviar el último intento fallido de un documento.
 */
class FormEmisionPolizaIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $buscar = '';

    #[Url(except: '')]
    public string $estado = '';

    #[Url(except: '')]
    public string $origen = '';

    #[Url(except: '')]
    public string $desde = '';

    #[Url(except: '')]
    public string $hasta = '';

    /** Sólo el último intento de cada documento. */
    #[Url(except: false)]
    public bool $soloUltimo = false;

    /** Mensaje de resultado: ['tipo' => success|warning|danger|info, 'texto' => ...] */
    public ?array $aviso = null;

    public const ESTADOS = [
        FormCotizacionEnvio::ENVIADO   => 'Enviado',
        FormCotizacionEnvio::RECHAZADO => 'Rechazado por la API (4xx)',
        FormCotizacionEnvio::ERROR     => 'Error (5xx / sin conexión)',
        FormCotizacionEnvio::OMITIDO   => 'No enviado',
    ];

    public const ORIGENES = [
        FormCotizacionEnvio::ORIGEN_REVISION  => 'Cierre de revisión',
        FormCotizacionEnvio::ORIGEN_REINTENTO => 'Reintento automático',
        FormCotizacionEnvio::ORIGEN_MANUAL    => 'Reenvío manual',
        FormCotizacionEnvio::ORIGEN_COMANDO   => 'Comando',
    ];

    public function filtrar(): void
    {
        $this->validate([
            'desde'  => 'nullable|date',
            'hasta'  => 'nullable|date|after_or_equal:desde',
            'estado' => 'nullable|in:'.implode(',', array_keys(self::ESTADOS)),
            'origen' => 'nullable|in:'.implode(',', array_keys(self::ORIGENES)),
        ], ['hasta.after_or_equal' => 'La fecha "hasta" debe ser posterior a "desde".']);

        $this->resetPage();
    }

    /** Clic en una tarjeta del resumen: filtra por ese estado ('' = todos). */
    public function filtrarEstado(string $estado): void
    {
        $this->estado = array_key_exists($estado, self::ESTADOS) ? $estado : '';
        $this->resetPage();
    }

    public function borrarFiltros(): void
    {
        $this->reset(['buscar', 'estado', 'origen', 'desde', 'hasta', 'soloUltimo']);
        $this->resetValidation();
        $this->resetPage();
    }

    public function updatedSoloUltimo(): void
    {
        $this->resetPage();
    }

    /**
     * Reenvía la cotización de un documento (el JSON se arma de nuevo con los datos actuales).
     * Sólo documentos finalizados cuyo último envío no fue exitoso.
     */
    public function reenviar(int $envioId): void
    {
        try {
            $envio = FormCotizacionEnvio::with('document')->findOrFail($envioId);
            $document = $envio->document;

            if (! $document) {
                $this->avisar('warning', 'El documento de este envío ya no existe.');

                return;
            }
            if (! $document->estaBloqueado()) {
                $this->avisar('warning', 'El documento aún no completa sus revisiones; se envía al cerrar la última revisión.');

                return;
            }
            if (FormCotizacionEnvio::ultimoDe($document->id)?->exitoso()) {
                $this->avisar('info', "El documento {$document->original_name} ya fue enviado.");

                return;
            }

            $resultado = app(EmisionPolizaApi::class)->despachar($document, auth()->id(), FormCotizacionEnvio::ORIGEN_MANUAL);
            $tipo = match ($resultado['estado']) {
                FormCotizacionEnvio::ENVIADO => 'success',
                'en_cola'                    => 'info',
                FormCotizacionEnvio::RECHAZADO, FormCotizacionEnvio::ERROR => 'danger',
                default                      => 'warning',
            };
            $this->avisar($tipo, "{$document->original_name}: {$resultado['mensaje']}");
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reenviando a la API Emisión Póliza', ['envio' => $envioId, 'error' => $e->getMessage()]);
            $this->avisar('danger', 'No se pudo reenviar la cotización. Revise el log.');
        }
    }

    /**
     * Reabre el formulario de un envío fallido o no enviado para corregir los errores y lleva al
     * usuario a la pantalla de edición. Queda en la bitácora un registro por cada RUT del formulario.
     */
    public function reabrir(int $envioId): void
    {
        try {
            $user = auth()->user();
            if (! $user || ! $user->can('nominas.digitacion.reabrir.formulario')) {
                $this->avisar('warning', 'No tiene permiso para reabrir formularios.');

                return;
            }

            $envio = FormCotizacionEnvio::with('document')->findOrFail($envioId);
            if (! $envio->document) {
                $this->avisar('warning', 'El documento de este envío ya no existe.');

                return;
            }

            $registros = app(ReaperturaCorreccion::class)->reabrir($envio->document, (int) $user->id, (string) $user->name);

            session()->flash('fr-reabierto', "Formulario reabierto para corregir errores. Se registraron {$registros} entrada(s) en la bitácora.");
            $this->redirectRoute('form-reader.show', $envio->document);
        } catch (FormReaderException $e) {
            $this->avisar('warning', $e->getMessage());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reabriendo el formulario para corregir', ['envio' => $envioId, 'error' => $e->getMessage()]);
            $this->avisar('danger', 'No se pudo reabrir el formulario. Revise el log.');
        }
    }

    public function cerrarAviso(): void
    {
        $this->aviso = null;
    }

    private function avisar(string $tipo, string $texto): void
    {
        $this->aviso = ['tipo' => $tipo, 'texto' => $texto];
    }

    /* ---------------------------------------------------------------- */
    /* Consulta                                                          */
    /* ---------------------------------------------------------------- */

    private function query(): Builder
    {
        return FormCotizacionEnvio::query()
            ->when($this->soloUltimo, fn ($q) => $q->whereIn('id', FormCotizacionEnvio::query()
                ->selectRaw('max(id)')->groupBy('form_document_id')))
            ->when($this->estado !== '', fn ($q) => $q->where('estado', $this->estado))
            ->when($this->origen !== '', fn ($q) => $q->where('origen', $this->origen))
            ->when(trim($this->buscar) !== '', function ($q) {
                $t = trim($this->buscar);
                $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $t).'%';
                // whereLike: ILIKE en Postgres, LIKE en MySQL (sin distinguir mayúsculas).
                $q->where(fn ($w) => $w->whereLike('mensaje', $like, caseSensitive: false)
                    ->orWhereLike('identificador_externo', $like, caseSensitive: false)
                    ->orWhereHas('document', fn ($d) => $d->whereLike('original_name', $like, caseSensitive: false))
                    ->when(ctype_digit($t), fn ($x) => $x->orWhere('form_document_id', (int) $t)));
            })
            ->when($this->desde !== '' && strtotime($this->desde), fn ($q) => $q->whereDate('created_at', '>=', $this->desde))
            ->when($this->hasta !== '' && strtotime($this->hasta), fn ($q) => $q->whereDate('created_at', '<=', $this->hasta));
    }

    public function render()
    {
        try {
            $envios = $this->query()
                ->with(['document:id,uuid,original_name,status', 'user:id,name'])
                ->latest('id')
                ->paginate(25);

            // Resumen por estado del ÚLTIMO intento de cada documento.
            $ultimos = FormCotizacionEnvio::query()->selectRaw('max(id)')->groupBy('form_document_id');
            $resumen = FormCotizacionEnvio::query()->toBase()
                ->whereIn('id', $ultimos)
                ->selectRaw('estado, count(*) as total')
                ->groupBy('estado')
                ->pluck('total', 'estado');

            // Último intento de cada documento de la página (para mostrar "Reenviar" sólo ahí).
            $docIds = $envios->getCollection()->pluck('form_document_id')->unique()->values();
            $ultimoPorDocumento = FormCotizacionEnvio::query()->toBase()
                ->whereIn('form_document_id', $docIds)
                ->selectRaw('form_document_id, max(id) as ultimo')
                ->groupBy('form_document_id')
                ->pluck('ultimo', 'form_document_id');

            // Documentos finalizados sin ningún envío exitoso.
            $revisadosSinEnvio = FormDocument::query()
                ->where('status', FormDocumentStatus::Revisado)
                ->whereNotIn('id', FormCotizacionEnvio::query()->where('estado', FormCotizacionEnvio::ENVIADO)->select('form_document_id'))
                ->count();
            $tablaLista = true;
        } catch (Throwable $e) {
            // Sin la tabla form_cotizacion_envios (migración pendiente) la pantalla igual se muestra.
            Log::warning('[FormReader] Seguimiento Emisión Póliza: no se pudo consultar', ['error' => $e->getMessage()]);
            $envios = FormCotizacionEnvio::query()->whereRaw('1 = 0')->paginate(25);
            $resumen = collect();
            $ultimoPorDocumento = collect();
            $revisadosSinEnvio = null;
            $tablaLista = false;
        }

        try {
            $api = app(EmisionPolizaApi::class)->diagnostico();
        } catch (Throwable $e) {
            $api = ['habilitado' => false, 'modo' => '—', 'reintentos' => 0, 'enviar_con_errores' => false,
                'boveda_id' => null, 'url' => null, 'problema' => 'No se pudo leer la configuración: '.$e->getMessage()];
        }

        return view('livewire.form-reader.form-emision-poliza-index', [
            'envios'             => $envios,
            'resumen'            => $resumen,
            'ultimoPorDocumento' => $ultimoPorDocumento,
            'revisadosSinEnvio'  => $revisadosSinEnvio,
            'tablaLista'         => $tablaLista,
            'api'                => $api,
            'estados'            => self::ESTADOS,
            'origenes'           => self::ORIGENES,
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Envíos a la API Emisión Póliza');
    }
}
