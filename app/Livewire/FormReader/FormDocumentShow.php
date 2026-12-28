<?php

namespace App\Livewire\FormReader;

use App\Enums\FormDocumentStatus;
use App\Jobs\FormReader\GenerateFormJsonJob;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\FormCotizacionEnvio;
use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\Catalogos\CatalogoRepositorio;
use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Services\FormReader\Cotizacion\CotizacionConfiguracion;
use App\Services\FormReader\Cotizacion\CotizacionJsonBuilder;
use App\Services\FormReader\Cotizacion\EmisionPolizaApi;
use App\Services\FormReader\Cotizacion\PrevisionSalud;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\FormIngestService;
use App\Services\FormReader\Revisiones\FormReviewWorkflow;
use App\Services\FormReader\Revisiones\ReaperturaCorreccion;
use App\Services\FormReader\Revisiones\ReservaFormulario;
use App\Support\FormReader\Rut;
use App\Support\FormReader\CamposDuplicados;
use App\Support\FormReader\MensajesPorCampo;
use App\Support\FormReader\ValidadorFecha;
use App\Support\FormReader\ValidadorRut;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;
use App\Services\FormReader\Catalogos\IndiceEmpresa;

/**
 * Detalle de un documento: visor de la imagen a la izquierda y campos
 * transcritos (editables) a la derecha, con alertas de baja confianza.
 */
class FormDocumentShow extends Component
{
    #[Locked]
    public int $documentId;

    /**
     * Campos editables. Cada elemento:
     * [id, key, value, page, confidence, legible, notes, is_edited, original_value, level, manual]
     */
    public array $campos = [];

    /** IDs de campos existentes que el usuario eliminó (se borran al guardar). */
    #[Locked]
    public array $eliminados = [];

    public bool $soloAlertas = false;

    /** Texto del buscador del select de catálogos grandes, por índice de campo. */
    public array $filtroCatalogo = [];

    /** Comentario opcional que el revisor deja al cerrar su revisión. */
    public string $comentarioRevision = '';

    /** Tramo Fonasa elegido en el aviso "falta el tramo" (punto 1.2). Se aplica en updatedTramoNuevo(). */
    public string $tramoNuevo = '';

    /**
     * Página que muestra el visor de imágenes.
     * Está enlazada (entangle) con Alpine en ambos sentidos:
     *  - si cambia en PHP (por ejemplo $this->paginaActual = 3), el visor salta a esa página;
     *  - si el usuario cambia de página en el visor, el valor se actualiza aquí
     *    en la siguiente petición a Livewire (sin generar peticiones extra).
     * También queda en la URL (?pagina=3), útil para compartir o recargar.
     */
    #[Url(as: 'pagina', except: 1)]
    public int $paginaActual = 1;

    /**
     * Identifica esta pestaña en la reserva de edición: al salir de la página sólo se libera
     * la reserva si la última renovación fue de esta pestaña.
     */
    #[Locked]
    public string $reservaToken = '';

    public function mount(FormDocument $document): void
    {
        $this->documentId = $document->id;
        $this->paginaActual = $this->paginaValida($this->paginaActual, $document->page_count);
        $this->cargarCampos();

        // Reserva de edición: el primer usuario habilitado (proceso_users) que abre el formulario lo toma.
        $this->reservaToken = (string) Str::uuid();
        if (! $document->estaBloqueado()) {
            app(ReservaFormulario::class)->tomar($document->id, (int) auth()->id(), $this->reservaToken);
        }
    }

    /* ---------------------------------------------------------------- */
    /* Reserva de edición (un usuario a la vez)                          */
    /* ---------------------------------------------------------------- */

    /**
     * Toma o renueva la reserva antes de un cambio. Si la tiene otro usuario avisa, recarga
     * los datos guardados (los cambios sin guardar no se aplican) y devuelve false.
     */
    protected function asegurarReserva(): bool
    {
        $estado = app(ReservaFormulario::class)->tomar($this->documentId, (int) auth()->id(), $this->reservaToken);

        if ($estado['estado'] === ReservaFormulario::PROPIA) {
            return true;
        }

        if ($estado['estado'] === ReservaFormulario::SIN_PERMISO) {
            $this->dispatch('fr-toast', type: 'warning', message: 'Su usuario no está habilitado para editar formularios: sólo puede visualizarlos. '
                .'Para habilitarlo, asígnelo al proceso '.$estado['proceso'].' en el menú Usuarios Procesos.');

            return false;
        }

        if ($estado['estado'] === ReservaFormulario::ERROR) {
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo registrar la reserva de edición del formulario. '
                .'Revise storage/logs/laravel.log (líneas "[FormReader] Reserva").');

            return false;
        }

        $this->cargarCampos();
        $this->resetErrorBag();
        $this->dispatch('fr-toast', type: 'warning', message: 'El formulario está siendo editado por '.($estado['usuario'] ?? 'otro usuario')
            .'. Se mostrarán los datos guardados; podrá editarlo cuando quede libre.');

        return false;
    }

    /**
     * Llamado desde el navegador mientras el usuario escribe (como máximo cada 30 segundos):
     * renueva el plazo sin volver a dibujar la página. Si otro usuario tomó el formulario,
     * se vuelve a dibujar en modo sólo lectura.
     *
     * @return array{estado: string, segundos: int}
     */
    public function renovarReserva(): array
    {
        try {
            $doc = FormDocument::select('id', 'status')->find($this->documentId);
            if (! $doc || $doc->estaBloqueado()) {
                return ['estado' => 'bloqueado', 'segundos' => 0];
            }

            $estado = app(ReservaFormulario::class)->tomar($this->documentId, (int) auth()->id(), $this->reservaToken);

            if ($estado['estado'] === ReservaFormulario::PROPIA) {
                $this->skipRender();

                return ['estado' => $estado['estado'], 'segundos' => $estado['segundos']];
            }

            $this->asegurarReserva();

            return ['estado' => $estado['estado'], 'segundos' => 0];
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al renovar', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->skipRender();

            return ['estado' => 'error', 'segundos' => 0];
        }
    }

    /**
     * Revisa si cambió la reserva (wire:poll mientras otro usuario lo edita o está libre, y al
     * terminar la cuenta regresiva del dueño). Sólo vuelve a dibujar la página si cambió.
     */
    public function verificarReserva(string $clave = ''): void
    {
        try {
            $doc = FormDocument::select('id', 'status')->find($this->documentId);
            if ($doc && ! $doc->estaBloqueado()) {
                $estado = app(ReservaFormulario::class)->estadoPara($this->documentId, (int) auth()->id());
                if ($estado['clave'] === $clave) {
                    $this->skipRender();
                }
            }
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al verificar', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->skipRender();
        }
    }

    /** Botón "Tomar para editar" cuando el formulario quedó libre. */
    public function tomarReserva(): void
    {
        try {
            if ($this->avisarSiBloqueado(false)) {
                return;
            }

            $anterior = app(ReservaFormulario::class)->estado($this->documentId, (int) auth()->id());
            if (! $this->asegurarReserva()) {
                return;
            }

            // Si el último en editarlo fue otro usuario, se muestran los datos que dejó guardados.
            if (! $anterior['era_mia']) {
                $this->cargarCampos();
                $this->resetErrorBag();
            }
            $this->dispatch('fr-toast', type: 'success', message: 'Tomó el formulario para editarlo.');
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al tomar', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo tomar el formulario.');
        }
    }

    /** Botón "Liberar": deja el formulario disponible para otro usuario (descarta lo no guardado). */
    public function liberarReserva(): void
    {
        try {
            app(ReservaFormulario::class)->liberar($this->documentId, (int) auth()->id());
            $this->cargarCampos();
            $this->resetErrorBag();
            $this->dispatch('fr-toast', type: 'info', message: 'Liberó el formulario: otro usuario puede tomarlo.');
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al liberar', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo liberar el formulario.');
        }
    }

    /* ---------------------------------------------------------------- */
    /* Control del visor desde Livewire                                  */
    /* ---------------------------------------------------------------- */

    /**
     * Mueve el visor a una página. Se puede llamar desde Blade
     * (wire:click="irAPagina(2)") o desde cualquier otro método del componente.
     */
    public function irAPagina(int $pagina): void
    {
        $this->paginaActual = $this->paginaValida($pagina);
    }

    /** Se ejecuta cuando paginaActual cambia desde el navegador: evita páginas fuera de rango. */
    public function updatedPaginaActual(mixed $valor): void
    {
        $this->paginaActual = $this->paginaValida((int) $valor);
    }

    /**
     * Vuelve a descargar las imágenes del visor (evita la caché del navegador).
     * Útil si las imágenes de las páginas se regeneraron (por ejemplo, tras releer el documento).
     */
    public function recargarVisor(): void
    {
        $this->dispatch('fr-visor-recargar');
    }

    private function paginaValida(int $pagina, ?int $total = null): int
    {
        $total ??= (int) FormDocument::whereKey($this->documentId)->value('page_count');

        return max(1, min($pagina, max(1, $total)));
    }

    /** Documento fresco desde la BD (no se guarda en el estado público del componente). */
    protected function documento(): FormDocument
    {
        return FormDocument::with(['pages', 'batch', 'reviewer:id,name'])->findOrFail($this->documentId);
    }

    protected function cargarCampos(): void
    {
        $this->campos = FormField::where('form_document_id', $this->documentId)
            ->orderBy('page_number')->orderBy('position')
            ->get()
            ->map(fn (FormField $f) => [
                'id'             => $f->id,
                'key'            => $f->key,
                // Fechas en pantalla con un solo formato: dd/mm/aaaa (punto 2.3). Si el valor guardado
                // es la misma fecha escrita de otra forma, al guardar no cuenta como corrección.
                'value'          => ValidadorFecha::esCampoFecha($f->key) ? ValidadorFecha::formatear((string) $f->value) : (string) $f->value,
                // Lo guardado, para saber en pantalla qué se corrigió y aún no se guarda (punto 3.5).
                'guardado'       => (string) $f->value,
                'guardado_key'   => (string) $f->key,
                'page'           => $f->page_number,
                'confidence'     => $f->confidence,
                'legible'        => $f->legible,
                'notes'          => $f->notes,
                'is_edited'      => $f->is_edited,
                'original_value' => $f->original_value,
                'level'          => $f->alertLevel(),
                'manual'         => $f->is_manual,
                'catalogo'        => $f->catalogoNombre(),
                'catalogo_codigo' => $f->catalogo,
                // Valor del select (string: así lo envía el navegador).
                'catalogo_id'     => $f->catalogo_id !== null ? (string) $f->catalogo_id : '',
                'catalogo_glosa'  => $f->catalogo_glosa,
                'catalogo_metodo' => $f->catalogo_metodo,
            ])
            ->all();

        $this->eliminados = [];
        $this->filtroCatalogo = [];
    }

    /** Llamado por wire:poll mientras el documento se procesa. */
    public function refrescar(): void
    {
        $doc = FormDocument::select('id', 'status')->find($this->documentId);
        if ($doc && ! $doc->status->isInProgress()) {
            $this->cargarCampos();
            // Las imágenes recién generadas pueden reemplazar a las anteriores con la misma URL.
            $this->recargarVisor();
        }
    }

    /**
     * Al salir de un campo (wire:model.blur) se ajusta lo que está en pantalla (no se guarda):
     *  - fecha  → se deja en dd/mm/aaaa si es una fecha válida con año de 4 dígitos (punto 2.3);
     *  - RUT de la empresa → el campo "Indice Empresa" se ajusta al nuevo RUT (punto 3.2).
     *
     * @param  string  $ruta  "3.value", "3.key", ...
     */
    public function updatedCampos(mixed $valor, ?string $ruta = null): void
    {
        try {
            if ($ruta === null || ! preg_match('/^(\d+)\.value$/', $ruta, $m) || ! isset($this->campos[(int) $m[1]])) {
                return;
            }
            $i = (int) $m[1];
            $key = (string) ($this->campos[$i]['key'] ?? '');

            if (ValidadorFecha::esCampoFecha($key) && ($fecha = ValidadorFecha::aFecha((string) $valor))) {
                $this->campos[$i]['value'] = $fecha->format(ValidadorFecha::FORMATO);

                return;
            }

            $indiceEmpresa = app(IndiceEmpresa::class);
            if ($indiceEmpresa->indiceCampoRut($this->campos) === $i) {
                $this->ajustarIndiceEmpresa($indiceEmpresa, (string) $valor);
            }
        } catch (Throwable $e) {
            // Sólo es una ayuda en pantalla: un error no debe impedir seguir editando.
            Log::warning('[FormReader] No se pudo ajustar el campo editado', ['document' => $this->documentId, 'ruta' => $ruta, 'error' => $e->getMessage()]);
        }
    }

    /**
     * "Indice Empresa" según el RUT de la empresa escrito en pantalla (punto 3.2):
     *  - la fila elegida es de otro RUT → se quita la selección (y el valor);
     *  - el RUT tiene una sola fila, o se escribió "/NN" y esa fila existe → se selecciona;
     *  - varias filas → queda vacío para que el revisor elija en la lista.
     */
    private function ajustarIndiceEmpresa(IndiceEmpresa $indiceEmpresa, string $valorRut): void
    {
        $j = null;
        foreach ($this->campos as $k => $c) {
            if (IndiceEmpresa::esCampo((string) ($c['key'] ?? ''))) {
                $j = $k;
                break;
            }
        }
        if ($j === null) {
            return;
        }

        $rut = IndiceEmpresa::rutSinDv($valorRut);
        $actual = (string) ($this->campos[$j]['catalogo_id'] ?? '');
        if ($actual !== '' && $indiceEmpresa->filaEsDelRut($actual, $rut)) {
            return;   // la selección sigue siendo válida
        }

        $seleccion = $indiceEmpresa->seleccionPara($valorRut);
        $this->campos[$j]['catalogo_id'] = $seleccion['catalogo_id'] ?? '';
        $this->campos[$j]['value'] = $seleccion['value'] ?? '';
        $this->dispatch('fr-toast', type: 'info', message: $seleccion
            ? 'Índice de la empresa ajustado al nuevo RUT (índice '.$seleccion['value'].'). Guarde los cambios para confirmarlo.'
            : 'Cambió el RUT de la empresa: elija el índice en el campo "'.IndiceEmpresa::KEY.'".');
    }

    /** Tramo elegido en el aviso de previsión Fonasa sin tramo (select enlazado a $tramoNuevo). */
    public function updatedTramoNuevo(mixed $valor): void
    {
        $letra = strtoupper(trim((string) $valor));
        $this->tramoNuevo = '';
        if ($letra !== '') {
            $this->asignarTramoFonasa($letra);
        }
    }

    /**
     * Tramo Fonasa (punto 1.2): si la previsión del titular es Fonasa y el formulario no trae el
     * tramo, el revisor lo elige (A, B, C o D). Se escribe en el campo del tramo si existe; si no,
     * se agrega el campo "Previsión › Tramo Fonasa" junto al de la previsión. Se guarda con
     * "Guardar cambios" como cualquier otra corrección.
     */
    public function asignarTramoFonasa(string $letra): void
    {
        if ($this->avisarSiBloqueado()) {
            return;
        }
        $letra = strtoupper(trim($letra));
        if (! in_array($letra, PrevisionSalud::TRAMOS, true)) {
            $this->dispatch('fr-toast', type: 'warning', message: 'Tramo Fonasa inválido: elija A, B, C o D.');

            return;
        }

        try {
            $estado = app(PrevisionSalud::class)->estado($this->campos);
            if ($estado['indice_tramo'] !== null) {
                $this->campos[$estado['indice_tramo']]['value'] = $letra;
            } else {
                $despues = $estado['indice_prevision'] ?? array_key_last($this->campos);
                $pagina = (int) ($this->campos[$despues]['page'] ?? $this->paginaActual);
                $nuevo = [
                    'id' => null, 'key' => PrevisionSalud::KEY_TRAMO, 'value' => $letra, 'page' => $this->paginaValida($pagina),
                    'confidence' => null, 'legible' => true, 'notes' => null, 'is_edited' => false,
                    'original_value' => null, 'level' => 'ok', 'manual' => true,
                    'catalogo' => null, 'catalogo_codigo' => null, 'catalogo_id' => '', 'catalogo_glosa' => null, 'catalogo_metodo' => null,
                ];
                $posicion = $despues === null ? count($this->campos) : ((int) $despues + 1);
                array_splice($this->campos, $posicion, 0, [$nuevo]);
                // Los buscadores de catálogo van por índice: se corren los que quedaron después.
                $filtros = [];
                foreach ($this->filtroCatalogo as $k => $texto) {
                    $filtros[(int) $k >= $posicion ? (int) $k + 1 : (int) $k] = $texto;
                }
                $this->filtroCatalogo = $filtros;
            }
            $this->dispatch('fr-toast', type: 'info', message: "Tramo Fonasa {$letra} asignado. Guarde los cambios para confirmarlo.");
        } catch (Throwable $e) {
            Log::error('[FormReader] Error asignando el tramo Fonasa', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo asignar el tramo Fonasa.');
        }
    }

    /** Agrega un campo manual; por defecto en la página que se está viendo en el visor. */
    public function agregarCampo(?int $pagina = null): void
    {
        if ($this->avisarSiBloqueado()) {
            return;
        }
        $this->campos[] = [
            'id' => null, 'key' => '', 'value' => '', 'page' => $this->paginaValida($pagina ?? $this->paginaActual),
            'confidence' => null, 'legible' => true, 'notes' => null, 'is_edited' => false,
            'original_value' => null, 'level' => 'ok', 'manual' => true,
            'catalogo' => null, 'catalogo_codigo' => null, 'catalogo_id' => '', 'catalogo_glosa' => null, 'catalogo_metodo' => null,
        ];
    }

    public function eliminarCampo(int $index): void
    {
        if ($this->avisarSiBloqueado()) {
            return;
        }
        if (! isset($this->campos[$index])) {
            return;
        }
        if ($id = $this->campos[$index]['id']) {
            $this->eliminados[] = (int) $id;
        }
        unset($this->campos[$index]);
        $this->campos = array_values($this->campos);
    }

    /**
     * Guarda las correcciones. Sólo se actualizan los campos que realmente cambiaron.
     */
    /**
     * Guarda las correcciones. Con $marcarRevisado = true ("Guardar y marcar revisado")
     * además cierra la revisión en curso del flujo: pasa a la siguiente o, si era la
     * última, finaliza el documento y lo deja bloqueado (sólo visualización).
     */
    public function guardar(bool $marcarRevisado = false): void
    {
        if ($this->avisarSiBloqueado()) {
            return;
        }

        $this->validate([
            'campos'                => 'array',
            'campos.*.key'          => 'required|string|max:500',
            'campos.*.value'        => 'nullable|string|max:5000',
            'campos.*.page'         => 'required|integer|min:1',
            'campos.*.catalogo_id'  => 'nullable|string|max:60',
            'comentarioRevision'    => 'nullable|string|max:1000',
        ], [
            'campos.*.key.required' => 'El nombre del campo es obligatorio.',
        ]);

        // Integridad de los RUT (formato y dígito verificador). Con errores no se puede cerrar la
        // revisión; "Guardar cambios" sí guarda, pero avisa qué campos corregir.
        $rutInvalidos = ValidadorRut::errores($this->campos);
        foreach ($rutInvalidos as $i => $mensaje) {
            $this->addError("campos.$i.value", $mensaje);
        }
        if ($rutInvalidos && $marcarRevisado) {
            $this->dispatch('fr-toast', type: 'warning', message: 'Hay '.count($rutInvalidos).' RUT con errores (formato o dígito verificador). Corríjalos antes de marcar la revisión.');

            return;
        }

        // Fechas (punto 2.3): formato dd/mm/aaaa con año de 4 dígitos. Las fechas de nacimiento con
        // error impiden cerrar la revisión; las demás fechas sólo se marcan.
        $fechasInvalidas = array_diff_key(ValidadorFecha::errores($this->campos), $rutInvalidos);
        foreach ($fechasInvalidas as $i => $mensaje) {
            $this->addError("campos.$i.value", $mensaje);
        }
        $nacimientoInvalidas = array_filter($fechasInvalidas, fn ($m, $i) => ValidadorFecha::esFechaNacimiento($this->campos[$i]['key'] ?? null), ARRAY_FILTER_USE_BOTH);
        if ($nacimientoInvalidas && $marcarRevisado) {
            $this->dispatch('fr-toast', type: 'warning', message: 'Hay '.count($nacimientoInvalidas).' fecha(s) de nacimiento con errores. Escríbalas como dd/mm/aaaa antes de marcar la revisión.');

            return;
        }

        $flujo = app(FormReviewWorkflow::class);
        $userId = auth()->id();

        // Antes de guardar: ¿este usuario puede cerrar la revisión en curso?
        if ($marcarRevisado && ($motivo = $flujo->motivoNoPuedeRevisar($this->documento(), $userId))) {
            $this->dispatch('fr-toast', type: 'warning', message: $motivo);

            return;
        }

        try {
            $document = $this->documento();
            $review = null;
            $cambios = 0;   // campos modificados, agregados o eliminados en este guardado (para la bitácora)

            DB::transaction(function () use ($document, $userId, $marcarRevisado, $flujo, &$review, &$cambios) {
                if ($this->eliminados) {
                    $cambios += FormField::where('form_document_id', $document->id)->whereIn('id', $this->eliminados)->delete();
                }

                $existentes = FormField::where('form_document_id', $document->id)->get()->keyBy('id');
                $position = 0;

                foreach ($this->campos as $i => $campo) {
                    $key = trim($campo['key']);
                    $value = trim((string) $campo['value']);
                    $page = min(max(1, (int) $campo['page']), max(1, $document->page_count));

                    if ($campo['id'] && ($field = $existentes->get($campo['id']))) {
                        // Fecha mostrada en dd/mm/aaaa que es la misma guardada (ej. "2000-03-02 00:00:00"):
                        // se conserva lo guardado y no se marca como corregida.
                        if ($field->key === $key && ValidadorFecha::esCampoFecha($key) && ValidadorFecha::mismaFecha((string) $field->value, $value)) {
                            $value = (string) $field->value;
                        }
                        $changed = $field->key !== $key || (string) $field->value !== $value;
                        $field->fill(['key' => $key, 'value' => $value, 'position' => $position]);

                        if ($changed) {
                            $field->fill(['is_edited' => true, 'edited_by' => $userId, 'edited_at' => now()]);
                            $cambios++;
                        }

                        $this->aplicarCatalogoManual($field, $i, (string) ($campo['catalogo_id'] ?? ''), $userId);

                        // "Indice Empresa" cuya selección se quitó en pantalla (cambió el RUT de la empresa,
                        // punto 3.2): se vuelve a buscar con el RUT y el valor que están en pantalla.
                        if (IndiceEmpresa::esCampo($key) && (string) ($campo['catalogo_id'] ?? '') === ''
                            && (string) ($field->getOriginal('catalogo_id') ?? '') !== '') {
                            $indice = app(IndiceEmpresa::class);
                            $field->fill($indice->columnas($indice->rutDeCampos($this->campos), $value));
                        }

                        // "Indice Empresa": si se escribió otro índice a mano (sin elegir en la lista),
                        // se vuelve a buscar con el RUT de la empresa que está en pantalla.
                        if (IndiceEmpresa::esCampo($key) && $changed
                            && (string) ($campo['catalogo_id'] ?? '') === (string) ($field->getOriginal('catalogo_id') ?? '')) {
                            $indice = app(IndiceEmpresa::class);
                            $field->fill($indice->columnas($indice->rutDeCampos($this->campos), $value));
                        }
                        $field->save();
                    } elseif (! $campo['id']) {
                        $cambios++;
                        FormField::create([
                            'form_document_id' => $document->id,
                            'page_number'      => $page,
                            'position'         => $position,
                            'key'              => $key,
                            'value'            => $value,
                            'is_manual'        => true,
                            'is_edited'        => true,
                            'edited_by'        => $userId,
                            'edited_at'        => now(),
                        ]);
                    }
                    $position++;
                }

                $document->refreshConfidenceStats();

                // Estado mientras no se cierre una revisión.
                $status = match (true) {
                    $document->status === FormDocumentStatus::EnRevision => FormDocumentStatus::EnRevision,
                    $document->low_confidence_count > 0                   => FormDocumentStatus::RequiereRevision,
                    default                                               => FormDocumentStatus::Transcrito,
                };
                $document->forceFill(['status' => $status])->save();

                // "Guardar y marcar revisado": cierra la revisión en curso (misma transacción:
                // si no se puede cerrar, tampoco se guardan los cambios).
                if ($marcarRevisado) {
                    $review = $flujo->cerrarRevision($document, $userId, $this->comentarioRevision);
                }
            });

            // Regenera el JSON de salida con los datos corregidos.
            GenerateFormJsonJob::dispatch(documentId: $document->id);

            /*
            14-12 SAF: Se agrega proceso para registrar las bitácoras de los documentos revisados, para poder tener un registro de los cambios realizados en los documentos y poder auditar los cambios realizados por los usuarios.
            Se registra cuando hubo cambios en este guardado o se cerró una revisión. Un error de la bitácora
            no afecta el guardado (ya confirmado) ni el envío a la API Emisión Póliza.
            */
            if ($cambios > 0 || $review !== null) {
                $this->registrarBitacora($document, $cambios, $review);
            }

            $this->cargarCampos();
            $this->comentarioRevision = '';

            // Revisión cerrada: el formulario queda libre para el siguiente revisor
            // (la misma persona no puede cerrar dos revisiones del documento).
            if ($review !== null) {
                app(ReservaFormulario::class)->liberar($document->id, (int) $userId);
            }

            $mensaje = match (true) {
                $review === null => 'Cambios guardados correctamente.',
                $review->final   => "Revisión {$review->numero} de {$review->de} cerrada. El documento quedó finalizado y bloqueado para edición.",
                default          => "Revisión {$review->numero} de {$review->de} cerrada. Queda pendiente la revisión ".($review->numero + 1).'; el formulario quedó libre para el siguiente revisor.',
            };
            $this->dispatch('fr-toast', type: 'success', message: $mensaje);
            if ($rutInvalidos) {
                $this->dispatch('fr-toast', type: 'warning', message: 'Se guardó, pero hay '.count($rutInvalidos).' RUT con errores (formato o dígito verificador). Revise los campos marcados.');
            }
            if ($fechasInvalidas) {
                $this->dispatch('fr-toast', type: 'warning', message: 'Se guardó, pero hay '.count($fechasInvalidas).' fecha(s) con errores. Use el formato dd/mm/aaaa.');
            }
            if ($rutInvalidos || $fechasInvalidas) {
                // cargarCampos() puede reordenar: se vuelven a marcar sobre la lista recargada.
                $this->resetErrorBag();
                foreach (ValidadorRut::errores($this->campos) + ValidadorFecha::errores($this->campos) as $i => $m) {
                    $this->addError("campos.$i.value", $m);
                }
            }

            // Última revisión cerrada: se arma de nuevo el JSON Cotización con los cambios guardados
            // y se envía a la API Emisión Póliza. Un error del envío no revierte la revisión.
            if ($review !== null && $review->final) {
                $this->enviarCotizacion($document->fresh(), $userId, FormCotizacionEnvio::ORIGEN_REVISION);
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (FormReaderException $e) {
            $this->dispatch('fr-toast', type: 'warning', message: $e->getMessage());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error guardando correcciones', ['document' => $this->documentId, 'error' => $e->getMessage(), 'Linea' => $e->getLine(), 'archivo' => $e->getFile()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudieron guardar los cambios. Intente nuevamente.');
        }
    }

    /**
     * Dato de catálogo elegido a mano en el select.
     *  - mismo ID que el guardado      : sin cambios.
     *  - "" (automático)               : se vuelve a buscar con el valor transcrito.
     *  - otro ID existente en catálogo : se guarda con método "manual".
     */
    private function aplicarCatalogoManual(FormField $field, int $indice, string $seleccion, ?int $userId): void
    {
        if (! $field->catalogo || $seleccion === (string) ($field->catalogo_id ?? '')) {
            return;
        }

        $resolver = app(FormCatalogResolver::class);

        $esIndiceEmpresa = IndiceEmpresa::esCampo((string) $field->key);

        if ($seleccion === '') {
            if ($field->catalogo_metodo === FormCatalogResolver::MANUAL) {
                $field->fill($esIndiceEmpresa
                    ? app(IndiceEmpresa::class)->columnas(app(IndiceEmpresa::class)->rutDeCampos($this->campos), (string) $field->value)
                    : $resolver->columnas((string) $field->key, $field->value));
            }

            return;
        }

        $fila = app(CatalogoRepositorio::class)->porId($field->catalogo, $seleccion);
        if (! $fila) {
            throw ValidationException::withMessages([
                "campos.{$indice}.catalogo_id" => 'La opción elegida no existe en el catálogo.',
            ]);
        }

        $field->fill([
            'catalogo_id'     => (string) $fila['valor_1'],
            'catalogo_glosa'  => mb_substr((string) $fila['key'], 0, 60),
            'catalogo_metodo' => FormCatalogResolver::MANUAL,
            'catalogo_score'  => 1,
            'edited_by'       => $userId,
            'edited_at'       => now(),
        ]);

        // "Indice Empresa": el valor del campo pasa a ser el índice de la fila elegida.
        if ($esIndiceEmpresa) {
            $field->fill([
                'value'          => (string) (int) $fila['valor_2'],
                'catalogo_glosa'  => mb_substr(app(CatalogoRepositorio::class)->etiqueta(IndiceEmpresa::CATALOGO, $fila), 0, 60),
                'is_edited'      => true,
            ]);
        }
    }

    /**
     * 14-12 SAF: bitácora de trazabilidad de la digitación (tipo "proceso-ocr-digitacion").
     *
     * Registra UNA bitácora por guardado, asociada al RUT del titular (o, si no hay, al primer RUT
     * válido del documento). El texto lleva la tabla de todos los campos (los editados en verde),
     * con los valores escapados. Nómina y empresa: las del proceso OCR (proceso_seleccionados,
     * proceso 50); si no hay, la empresa del usuario y la nómina 1.
     * Nunca lanza excepciones: un error queda en el log.
     */
    private function registrarBitacora(FormDocument $document, int $cambios, $review): void
    {
        try {
            [$cobroId, $empresaId] = CotizacionConfiguracion::nominasAsociadas()[0]
                ?? [1, (int) (auth()->user()->empresa_id ?? 1)];

            $bitacoraTipo = BitacoraTipo::where('clasificacion', 'proceso-ocr-digitacion')
                ->where('cobro_id', $cobroId)
                ->first();
            if (! $bitacoraTipo) {
                Log::warning('[FormReader] Bitácora: no existe el tipo "proceso-ocr-digitacion" para la nómina', ['cobro_id' => $cobroId, 'document' => $document->id]);

                return;
            }

            $campos = FormField::where('form_document_id', $document->id)
                ->orderBy('page_number')->orderBy('position')->get();
            $cantidadCampos = $campos->count();
            $cantidadCamposActualizados = $campos->where('is_edited', true)->count();

            [$rut, $dv] = $this->rutBitacora($campos) ?? [null, null];

            $tablaHtml = "<div class='table-responsive tabla-scroll table-hover mb-0'>"
                ."<table id='tablaContenido' class='table table-striped'>"
                .'<thead><tr><th>Key</th><th>Original</th><th>Actualizado</th><th>Página</th></tr></thead><tbody>';
            foreach ($campos as $campo) {
                $tablaHtml .= ($campo->is_edited ? "<tr class='table-success'>" : '<tr>')
                    .'<td>'.e($campo->key).'</td>'
                    .'<td>'.e((string) $campo->original_value).'</td>'
                    .'<td>'.e((string) $campo->value).'</td>'
                    .'<td>'.e((string) $campo->page_number).'</td>'
                    .'</tr>';
            }
            $tablaHtml .= '</tbody></table></div>';

            $accion = $review !== null
                ? "Revisión {$review->numero} de {$review->de} cerrada"
                : "Cambios guardados ({$cambios})";

            Bitacora::createBitacora([
                'bitacora_tipo_id' => $bitacoraTipo->id,
                'categoria'        => $bitacoraTipo->descripcion,
                'fecha'            => now(),
                'glosa'            => "Documento: {$document->original_name} Id: {$document->id}"
                    .($rut !== null ? " Rut: {$rut}-{$dv}" : '')." · {$accion}",
                'parametro1'       => 'Total Campos: '.$cantidadCampos,
                'parametro2'       => 'Total Actualizados: '.$cantidadCamposActualizados,
                'parametro3'       => 'Documento Id: '.$document->id,
                'parametro4'       => 'Documento: '.$document->original_name,
                'rut'              => $rut,
                'texto'            => $tablaHtml,
                'clasificacion'    => 'proceso',
                'modulo'           => 'deuda',
                'modulo_id'        => $document->id,
                'modulo_type'      => FormDocument::class,
                'empresa_id'       => $empresaId,
                'cobro_id'         => $cobroId,
            ]);
        } catch (Throwable $e) {
            Log::error('[FormReader] Bitácora: no se pudo registrar', [
                'document' => $document->id, 'error' => $e->getMessage(), 'linea' => $e->getLine(), 'archivo' => $e->getFile(),
            ]);
        }
    }

    /**
     * RUT para la bitácora: el del titular ("Asegurable Titular › Rut") o el primer RUT válido.
     * Sólo RUT con guion y dígito verificador correcto; se ignora el índice ("61.981.240-9/01").
     *
     * @return array{0: int, 1: string}|null
     */
    private function rutBitacora($campos): ?array
    {
        $candidatos = $campos->filter(fn (FormField $f) => stripos((string) $f->key, 'rut') !== false && trim((string) $f->value) !== '');
        // Titular primero.
        $ordenados = $candidatos->sortBy(fn (FormField $f) => stripos((string) $f->key, 'titular') !== false ? 0 : 1);

        foreach ($ordenados as $campo) {
            $texto = trim(explode('/', (string) $campo->value)[0]);
            if (! str_contains($texto, '-') || ! Rut::isValid($texto)) {
                continue;
            }
            $limpio = Rut::normalize($texto);

            return [(int) substr($limpio, 0, -1), substr($limpio, -1)];
        }

        return null;
    }

    /**
     * Reabre un formulario finalizado cuyo envío a la API Emisión Póliza falló o no se hizo, para
     * corregir los errores. Anula la última revisión cerrada y registra en la bitácora un registro
     * por cada RUT del formulario. Requiere el permiso nominas.digitacion.reabrir.formulario.
     */
    public function reabrirParaCorregir(): void
    {
        try {
            $user = auth()->user();
            if (! $user || ! $user->can('nominas.digitacion.reabrir.formulario')) {
                $this->dispatch('fr-toast', type: 'warning', message: 'No tiene permiso para reabrir formularios.');

                return;
            }

            $document = $this->documento();
            $registros = app(ReaperturaCorreccion::class)->reabrir($document, (int) $user->id, (string) $user->name);

            session()->flash('fr-reabierto', "Formulario reabierto para corregir errores. Se registraron {$registros} entrada(s) en la bitácora.");
            // Se recarga la página para que el formulario quede editable con el nuevo estado.
            $this->redirect(url()->previous() ?: route('form-reader.show', $document));
        } catch (FormReaderException $e) {
            $this->dispatch('fr-toast', type: 'warning', message: $e->getMessage());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reabriendo el formulario para corregir', ['document' => $this->documentId, 'error' => $e->getMessage(), 'linea' => $e->getLine(), 'archivo' => $e->getFile()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo reabrir el formulario.');
        }
    }

    /**
     * Reenvía la cotización a la API Emisión Póliza (botón de la cabecera). Sólo para documentos finalizados cuyo
     * último envío no fue exitoso. Usa el mismo IdentificadorExterno: para la API es un reintento.
     */
    public function reenviarCotizacion(): void
    {
        try {
            $document = $this->documento();
            if (! $document->estaBloqueado()) {
                $this->dispatch('fr-toast', type: 'warning', message: 'La cotización se envía al cerrar la última revisión del documento.');

                return;
            }
            $ultimo = FormCotizacionEnvio::ultimoDe($document->id);
            if ($ultimo?->exitoso()) {
                $this->dispatch('fr-toast', type: 'info', message: 'La cotización ya fue enviada a la API Emisión Póliza.');

                return;
            }

            $this->enviarCotizacion($document, auth()->id(), FormCotizacionEnvio::ORIGEN_MANUAL);
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reenviando la cotización', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo reenviar la cotización.');
        }
    }

    /** Envía la cotización e informa el resultado con un aviso en pantalla. */
    protected function enviarCotizacion(FormDocument $document, ?int $userId, string $origen): void
    {
        try {
            $resultado = app(EmisionPolizaApi::class)->despachar($document, $userId, $origen);
        } catch (Throwable $e) {
            Log::error('[FormReader] Error enviando la cotización a la API Emisión Póliza', ['document' => $document->id, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'La revisión quedó cerrada, pero no se pudo enviar la cotización a la API Emisión Póliza.');

            return;
        }

        $tipo = match ($resultado['estado']) {
            FormCotizacionEnvio::ENVIADO   => 'success',
            'en_cola', 'deshabilitado'     => 'info',
            FormCotizacionEnvio::RECHAZADO => 'danger',
            default                        => 'warning',
        };
        // Al cerrar la revisión con el envío deshabilitado no se muestra aviso (es una decisión de configuración).
        if ($resultado['estado'] !== 'deshabilitado' || $origen !== FormCotizacionEnvio::ORIGEN_REVISION) {
            $this->dispatch('fr-toast', type: $tipo, message: $resultado['mensaje']);
        }
    }

    /** Cambia la cantidad de revisiones que necesita este documento (1..n). */
    public function cambiarRevisionesRequeridas(int $cantidad): void
    {
        if ($this->avisarSiBloqueado()) {
            return;
        }
        try {
            app(FormReviewWorkflow::class)->cambiarRequeridas($this->documento(), $cantidad);
            $this->dispatch('fr-toast', type: 'info', message: "El documento requerirá {$cantidad} revisión(es).");
        } catch (FormReaderException $e) {
            $this->dispatch('fr-toast', type: 'warning', message: $e->getMessage());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error cambiando revisiones requeridas', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo cambiar la cantidad de revisiones.');
        }
    }

    /**
     * true (y avisa) si el documento ya terminó su flujo de revisiones o si otro usuario lo tiene
     * tomado para editar. Con $reserva = true además toma o renueva la reserva de este usuario.
     */
    private function avisarSiBloqueado(bool $reserva = true): bool
    {
        $doc = FormDocument::select('id', 'status')->find($this->documentId);
        if ($doc?->estaBloqueado()) {
            $this->dispatch('fr-toast', type: 'warning', message: 'El documento completó sus revisiones: sólo se puede visualizar.');

            return true;
        }

        return $reserva && ! $this->asegurarReserva();
    }

    /** Vuelve a leer el documento con Claude (reemplaza los campos actuales). */
    public function reprocesar(): void
    {
        if ($this->avisarSiBloqueado()) {
            return;
        }
        try {
            app(FormIngestService::class)->reprocess($this->documento());
            $this->campos = [];
            $this->dispatch('fr-toast', type: 'info', message: 'Documento enviado nuevamente a lectura.');
        } catch (FormReaderException $e) {
            $this->dispatch('fr-toast', type: 'warning', message: $e->getMessage());
        } catch (Throwable $e) {
            Log::error('[FormReader] Error reprocesando', ['document' => $this->documentId, 'error' => $e->getMessage()]);
            $this->dispatch('fr-toast', type: 'danger', message: 'No se pudo reenviar el documento.');
        }
    }

    public function render()
    {
        return $this->renderVista('livewire.form-reader.form-document-show', 'Detalle de lectura');
    }

    /**
     * Arma los datos comunes y renderiza la vista indicada. Lo reutiliza el modo
     * "dos pantallas" (FormDocumentEditor), que sólo cambia la vista.
     */
    protected function renderVista(string $vista, string $titulo)
    {
        $document = $this->documento();

        $paginas = $document->pages->map(fn ($p) => [
            'numero' => $p->page_number,
            'url'    => route('form-reader.page-image', [$document, $p->page_number]),
            'ancho'  => $p->width,
            'alto'   => $p->height,
        ])->values();

        $conteo = collect($this->campos)->countBy('level');
        $bloqueado = $document->estaBloqueado();

        // Reserva de edición: si no es de este usuario, el formulario se muestra sólo para lectura.
        // Usuarios sin la atribución de editar (proceso_users) quedan siempre en sólo lectura.
        $reserva = $bloqueado ? null : app(ReservaFormulario::class)->estadoPara($document->id, (int) auth()->id());
        $soloLectura = $reserva !== null && $reserva['estado'] !== ReservaFormulario::PROPIA;

        return view($vista, [
            'document'   => $document,
            'paginas'    => $paginas,
            'conteo'     => $conteo,
            'umbrales'   => config('form_reader.confidence'),
            'bloqueado'  => $bloqueado,
            'reserva'    => $reserva,
            'soloLectura' => $soloLectura,
            'revision'   => $this->datosRevision($document),
            'envioCotizacion' => $this->ultimoEnvioCotizacion($document),
            'envioHabilitado' => $bloqueado && $this->envioHabilitado(),
            'validacionJson' => $this->validacionJson($document),
            ...$this->ayudasRevision(),
            ...(($bloqueado || $soloLectura) ? ['opcionesCatalogo' => [], 'catalogoGrande' => []] : $this->opcionesCatalogo()),
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title($titulo.' · '.$document->original_name);
    }

    /**
     * Ayudas de la pantalla de revisión calculadas con los campos en pantalla (sin guardar):
     *  - duplicados:     [índice => {texto, distintos}] campos con el mismo nombre (punto 3.3);
     *  - previsionSalud: previsión del titular y tramo Fonasa (punto 1.2);
     *  - viaCobro:       índice del campo RUT de la empresa y su resumen en el catálogo (punto 3.1).
     * Un error en cualquiera de ellas no impide mostrar el documento.
     */
    private function ayudasRevision(): array
    {
        $ayudas = ['duplicados' => [], 'previsionSalud' => null, 'viaCobro' => null];

        try {
            $ayudas['duplicados'] = CamposDuplicados::porCampo($this->campos);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudieron revisar los campos duplicados', ['document' => $this->documentId, 'error' => $e->getMessage()]);
        }

        try {
            $ayudas['previsionSalud'] = app(PrevisionSalud::class)->estado($this->campos);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo revisar la previsión', ['document' => $this->documentId, 'error' => $e->getMessage()]);
        }

        try {
            $indiceEmpresa = app(IndiceEmpresa::class);
            $i = $indiceEmpresa->indiceCampoRut($this->campos);
            if ($i !== null && ValidadorRut::error((string) $this->campos[$i]['value']) === null) {
                $ayudas['viaCobro'] = ['indice' => $i, 'resumen' => $indiceEmpresa->resumen((string) $this->campos[$i]['value'])];
            }
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo revisar el RUT de la empresa en el catálogo', ['document' => $this->documentId, 'error' => $e->getMessage()]);
        }

        return $ayudas;
    }

    /**
     * Errores del JSON Cotización con los datos guardados: bloqueantes (impiden el envío a la API)
     * y avisos. null si el documento aún no tiene datos o no se pudo armar.
     *
     * @return array{bloqueantes: array<int, string>, avisos: array<int, string>}|null
     */
    private function validacionJson(FormDocument $document): ?array
    {
        if (! $document->status->hasData()) {
            return null;
        }
        try {
            // Validación en vivo (punto 3.5): se arma con lo que está en pantalla, sin guardar.
            // Los campos se actualizan al salir de cada uno (wire:model.blur), así el panel y las
            // marcas de cada campo reflejan la corrección apenas se escribe.
            $builder = app(CotizacionJsonBuilder::class);
            $armado = $builder->armar($document, CotizacionJsonBuilder::camposDePantalla($this->campos));

            return [
                'bloqueantes' => $armado['bloqueantes'],
                'avisos'      => $armado['avisos'],
                // Página del formulario de cada error y aviso, para orientar al revisor.
                'paginasBloqueantes' => $builder->paginasDeMensajes($armado['bloqueantes']),
                'paginasAvisos'      => $builder->paginasDeMensajes($armado['avisos']),
                'porCampo'    => MensajesPorCampo::relacionar($this->campos, $armado['bloqueantes'], $armado['avisos']),
                'sinGuardar'  => $this->hayCambiosSinGuardar(),
            ];
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo validar el JSON de cotización', ['document' => $document->id, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /** true si algún campo en pantalla difiere de lo guardado (o hay campos nuevos o eliminados). */
    private function hayCambiosSinGuardar(): bool
    {
        if ($this->eliminados !== []) {
            return true;
        }
        foreach ($this->campos as $c) {
            if (self::campoCambiado($c)) {
                return true;
            }
        }

        return false;
    }

    /** true si el campo en pantalla no es igual a lo guardado (campo nuevo, nombre o valor distinto). */
    public static function campoCambiado(array $c): bool
    {
        if (empty($c['id']) || ! array_key_exists('guardado', $c)) {
            return trim((string) ($c['value'] ?? '')) !== '';   // campo nuevo: cuenta si ya tiene valor
        }
        $valor = (string) ($c['value'] ?? '');
        $guardado = (string) ($c['guardado'] ?? '');
        if (ValidadorFecha::esCampoFecha($c['key'] ?? null) && ValidadorFecha::mismaFecha($valor, $guardado)) {
            return (string) ($c['key'] ?? '') !== (string) ($c['guardado_key'] ?? $c['key'] ?? '');
        }

        return $valor !== $guardado || (string) ($c['key'] ?? '') !== (string) ($c['guardado_key'] ?? $c['key'] ?? '');
    }

    /** Último envío de la cotización a la API Emisión Póliza (null si nunca se envió o falta la migración). */
    private function ultimoEnvioCotizacion(FormDocument $document): ?FormCotizacionEnvio
    {
        try {
            return FormCotizacionEnvio::ultimoDe($document->id);
        } catch (Throwable) {
            return null;
        }
    }

    /** true si está activo el envío de la cotización a la API Emisión Póliza (api.habilitado). */
    private function envioHabilitado(): bool
    {
        try {
            return app(EmisionPolizaApi::class)->habilitada();
        } catch (Throwable) {
            return false;
        }
    }

    /** Estado del flujo de revisiones para la vista. */
    private function datosRevision(FormDocument $document): array
    {
        $flujo = app(FormReviewWorkflow::class);

        return [
            'requeridas' => $document->revisionesRequeridas(),
            'cerradas'   => (int) $document->revisiones_cerradas,
            'en_curso'   => $document->revisionEnCurso(),
            'maximo'     => max(1, (int) config('form_reader.revisiones.maximo', 6)),
            'historial'  => $document->reviews()->with('user:id,name')->get(),
            'motivo'     => $flujo->motivoNoPuedeRevisar($document, auth()->id()),
        ];
    }

    /**
     * Opciones del select de catálogo de cada campo.
     *  - catálogos chicos: todas las opciones;
     *  - catálogos grandes (más de form_reader.catalogo_select_max): las que coinciden con
     *    lo escrito en el buscador del campo (mín. 2 letras) más la opción ya elegida.
     */
    private function opcionesCatalogo(): array
    {
        $repo = app(CatalogoRepositorio::class);
        $max = (int) config('form_reader.catalogo_select_max', 400);
        $opciones = [];
        $grande = [];
        $completos = [];

        $indiceEmpresa = null;

        foreach ($this->campos as $i => $campo) {
            $codigo = $campo['catalogo_codigo'] ?? null;

            // "Indice Empresa": sólo las filas de via_cobro del RUT de la empresa que está en pantalla.
            if (IndiceEmpresa::esCampo((string) ($campo['key'] ?? ''))) {
                try {
                    $indiceEmpresa ??= app(IndiceEmpresa::class);
                    $lista = $indiceEmpresa->opciones($indiceEmpresa->rutDeCampos($this->campos));
                    $actual = (string) ($campo['catalogo_id'] ?? '');
                    if ($actual !== '' && ! isset($lista[$actual]) && ($fila = $indiceEmpresa->filaPorId($actual))) {
                        $lista = [$actual => 'Índice '.(int) $fila['valor_2'].' · '.trim((string) $fila['valor_4']).' (otro RUT)'] + $lista;
                    }
                    $opciones[$i] = $lista;
                } catch (Throwable $e) {
                    Log::warning('[FormReader] No se pudieron cargar los índices de la empresa', ['error' => $e->getMessage()]);
                    $opciones[$i] = [];
                }
                continue;
            }

            if (! $codigo) {
                continue;
            }

            try {
                if (count($repo->filas($codigo)) <= $max) {
                    $opciones[$i] = $completos[$codigo] ??= $repo->opciones($codigo);
                    continue;
                }

                $grande[$i] = true;
                $filtro = trim((string) ($this->filtroCatalogo[$i] ?? ''));
                $lista = mb_strlen($filtro) >= 2 ? $repo->opciones($codigo, $filtro, 50) : [];

                $actual = (string) ($campo['catalogo_id'] ?? '');
                if ($actual !== '' && ! isset($lista[$actual]) && ($fila = $repo->porId($codigo, $actual))) {
                    $lista = [$actual => $repo->etiqueta($codigo, $fila)] + $lista;
                }
                $opciones[$i] = $lista;
            } catch (Throwable $e) {
                Log::warning('[FormReader] No se pudieron cargar las opciones del catálogo', ['catalogo' => $codigo, 'error' => $e->getMessage()]);
                $opciones[$i] = [];
            }
        }

        return ['opcionesCatalogo' => $opciones, 'catalogoGrande' => $grande];
    }
}