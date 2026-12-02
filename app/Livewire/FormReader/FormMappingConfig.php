<?php

namespace App\Livewire\FormReader;

use App\Models\DeudaCampo;
use App\Models\FormDocument;
use App\Models\FormFieldMapping;
use App\Models\FormMappingProfile;
use App\Services\FormReader\Mapping\FieldRules;
use App\Services\FormReader\Mapping\FormDataValidator;
use App\Services\FormReader\Mapping\MappingSuggester;
use App\Support\FormReader\Texto;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;
use Livewire\Attributes\Locked;

/**
 * Configuración de la relación entre las claves de los formularios transcritos y los
 * campos de la tabla Deuda, con reglas de validación por relación.
 *
 * - Plantillas: una por tipo de formulario (patrón en el título) y una predeterminada.
 * - Relaciones: clave del formulario -> campo de Deuda (una clave puede ir a varios campos,
 *   por ejemplo RUT -> rut y dv).
 * - Reglas: tipo, largo, rango, RUT válido, formatos de fecha, valores permitidos, regex...
 * - Sugerencias automáticas y prueba contra un documento real.
 *
 * Sin Alpine ni estilos en línea: compatible con la CSP de la plataforma.
 */
class FormMappingConfig extends Component
{
    #[Url(as: 'plantilla')]
    public ?int $perfilId = null;

    /* Datos de la plantilla seleccionada */
    public string $nombrePerfil = '';
    public string $descripcion = '';
    public string $patronTitulo = '';
    public bool $predeterminada = false;
    public bool $activo = true;

    /* Nueva relación */
    public string $nuevaClave = '';
    public ?int $nuevoCampoId = null;
    public string $nuevoExtraer = 'completo';
    public bool $nuevoObligatorio = false;

    /* Edición de reglas */
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public ?int $editandoId = null;
    public string $editClave = '';
    public ?int $editCampoId = null;
    public string $editExtraer = 'completo';
    public bool $editObligatorio = false;
    public array $reglas = [];
    /** Valor de ejemplo para probar las reglas mientras se editan (sin guardar). */
    public string $valorPrueba = '';

    /* Sugerencias automáticas */
    public array $sugerencias = [];
    public array $sugerenciasMarcadas = [];

    /* Prueba con un documento */
    public string $buscarDocumento = '';
    public ?array $prueba = null;

    /* Catálogo */
    public bool $verCatalogo = false;
    public string $filtroCatalogo = '';

    public ?array $aviso = null;

    public function mount(): void
    {
        $perfil = $this->perfilId
            ? FormMappingProfile::find($this->perfilId)
            : FormMappingProfile::orderByDesc('es_predeterminada')->orderBy('id')->first();

        $perfil ? $this->cargarPerfil($perfil) : $this->perfilId = null;
    }

    /* ================================================================ */
    /* Plantillas                                                       */
    /* ================================================================ */

    public function seleccionarPerfil(int $id): void
    {
        if ($perfil = FormMappingProfile::find($id)) {
            $this->cargarPerfil($perfil);
        }
    }

    public function crearPerfil(): void
    {
        try {
            $esPrimera = ! FormMappingProfile::exists();
            $perfil = FormMappingProfile::create([
                'nombre'            => 'Nueva plantilla '.(FormMappingProfile::count() + 1),
                'es_predeterminada' => $esPrimera,
                'activo'            => true,
                'updated_by'        => auth()->id(),
            ]);
            $this->cargarPerfil($perfil);
            $this->avisar('success', 'Plantilla creada. Complete su nombre y agregue relaciones.');
        } catch (Throwable $e) {
            $this->error('crear la plantilla', $e);
        }
    }

    public function guardarPerfil(): void
    {
        $this->validate([
            'nombrePerfil' => 'required|string|max:120',
            'descripcion'  => 'nullable|string|max:500',
            'patronTitulo' => 'nullable|string|max:255',
        ], [
            'nombrePerfil.required' => 'Ingrese un nombre para la plantilla.',
        ]);

        try {
            DB::transaction(function () {
                $perfil = FormMappingProfile::findOrFail($this->perfilId);

                if ($this->predeterminada) {
                    FormMappingProfile::where('id', '!=', $perfil->id)->update(['es_predeterminada' => false]);
                }

                $perfil->update([
                    'nombre'            => trim($this->nombrePerfil),
                    'descripcion'       => trim($this->descripcion) ?: null,
                    'patron_titulo'     => trim($this->patronTitulo) ?: null,
                    'es_predeterminada' => $this->predeterminada,
                    'activo'            => $this->activo,
                    'updated_by'        => auth()->id(),
                ]);
            });
            $this->avisar('success', 'Plantilla guardada.');
        } catch (Throwable $e) {
            $this->error('guardar la plantilla', $e);
        }
    }

    public function duplicarPerfil(): void
    {
        try {
            $nuevo = DB::transaction(function () {
                $origen = FormMappingProfile::with('mappings')->findOrFail($this->perfilId);
                $copia = $origen->replicate(['es_predeterminada']);
                $copia->nombre = mb_substr($origen->nombre.' (copia)', 0, 120);
                $copia->es_predeterminada = false;
                $copia->save();

                foreach ($origen->mappings as $m) {
                    $copia->mappings()->create($m->only(['deuda_campo_id', 'form_key', 'extraer', 'obligatorio', 'reglas', 'orden']));
                }

                return $copia;
            });
            $this->cargarPerfil($nuevo);
            $this->avisar('success', 'Plantilla duplicada con todas sus relaciones.');
        } catch (Throwable $e) {
            $this->error('duplicar la plantilla', $e);
        }
    }

    public function eliminarPerfil(): void
    {
        try {
            FormMappingProfile::whereKey($this->perfilId)->delete();
            $this->reset(['perfilId', 'editandoId', 'sugerencias', 'prueba']);
            $this->mount();
            $this->avisar('success', 'Plantilla eliminada.');
        } catch (Throwable $e) {
            $this->error('eliminar la plantilla', $e);
        }
    }

    private function cargarPerfil(FormMappingProfile $perfil): void
    {
        $this->perfilId = $perfil->id;
        $this->nombrePerfil = $perfil->nombre;
        $this->descripcion = (string) $perfil->descripcion;
        $this->patronTitulo = (string) $perfil->patron_titulo;
        $this->predeterminada = $perfil->es_predeterminada;
        $this->activo = $perfil->activo;
        $this->reset(['editandoId', 'sugerencias', 'sugerenciasMarcadas', 'prueba']);
        $this->resetValidation();
    }

    /* ================================================================ */
    /* Relaciones                                                       */
    /* ================================================================ */

    public function agregarRelacion(): void
    {
        $this->validate([
            'nuevaClave'   => 'required|string|max:500',
            'nuevoCampoId' => 'required|integer|exists:deuda_campos,id',
            'nuevoExtraer' => 'required|in:'.implode(',', array_keys(FormFieldMapping::EXTRAER)),
        ], [
            'nuevaClave.required'   => 'Ingrese la clave del formulario.',
            'nuevoCampoId.required' => 'Seleccione el campo de la tabla Deuda.',
        ]);

        if (! $this->perfilId) {
            $this->avisar('warning', 'Primero cree o seleccione una plantilla.');

            return;
        }

        try {
            $campo = DeudaCampo::mapeables()->findOrFail($this->nuevoCampoId);
            $creada = $this->crearRelacion($this->nuevaClave, $campo, $this->nuevoExtraer, $this->nuevoObligatorio);

            if (! $creada) {
                $this->addError('nuevaClave', 'Esa clave ya está relacionada con ese campo en esta plantilla.');

                return;
            }

            $this->reset(['nuevaClave', 'nuevoCampoId', 'nuevoExtraer', 'nuevoObligatorio']);
            $this->avisar('success', "Relación agregada: «{$creada->form_key}» → {$campo->nombre_campo}. Se aplicaron reglas sugeridas según el tipo del campo.");
        } catch (Throwable $e) {
            $this->error('agregar la relación', $e);
        }
    }

    /** Crea la relación con las reglas sugeridas; devuelve null si ya existía. */
    private function crearRelacion(string $clave, DeudaCampo $campo, string $extraer, bool $obligatorio): ?FormFieldMapping
    {
        $norm = Texto::normalizar($clave);
        $existe = FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)
            ->where('form_key_normalizada', $norm)
            ->where('deuda_campo_id', $campo->id)
            ->exists();

        if ($existe || $norm === '') {
            return null;
        }

        return FormFieldMapping::create([
            'form_mapping_profile_id' => $this->perfilId,
            'deuda_campo_id'          => $campo->id,
            'form_key'                => $clave,
            'extraer'                 => $extraer,
            'obligatorio'             => $obligatorio,
            'reglas'                  => app(FieldRules::class)->defaultsFor($campo, $extraer),
            'orden'                   => (int) FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)->max('orden') + 1,
        ]);
    }

    public function eliminarRelacion(int $id): void
    {
        try {
            FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)->whereKey($id)->delete();
            if ($this->editandoId === $id) {
                $this->editandoId = null;
            }
            $this->avisar('success', 'Relación eliminada.');
        } catch (Throwable $e) {
            $this->error('eliminar la relación', $e);
        }
    }

    /* ================================================================ */
    /* Reglas                                                           */
    /* ================================================================ */

    public function editarReglas(int $id): void
    {
        $m = FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)->find($id);
        if (! $m) {
            return;
        }

        $this->editandoId = $m->id;
        $this->editClave = $m->form_key;
        $this->editCampoId = $m->deuda_campo_id;
        $this->editExtraer = $m->extraer;
        $this->editObligatorio = $m->obligatorio;
        $this->reglas = $this->reglasParaFormulario($m->reglas ?? []);
        $this->valorPrueba = '';
        $this->resetValidation();
    }

    /** Vuelve a las reglas sugeridas según el tipo y largo del campo de Deuda. */
    public function restablecerReglas(): void
    {
        if ($campo = DeudaCampo::find($this->editCampoId)) {
            $this->reglas = $this->reglasParaFormulario(app(FieldRules::class)->defaultsFor($campo, $this->editExtraer));
            $this->resetValidation();
        }
    }

    public function guardarReglas(): void
    {
        $this->validate([
            'editClave'   => 'required|string|max:500',
            'editCampoId' => 'required|integer|exists:deuda_campos,id',
            'editExtraer' => 'required|in:'.implode(',', array_keys(FormFieldMapping::EXTRAER)),
        ], ['editClave.required' => 'Ingrese la clave del formulario.']);

        [$reglas, $errores] = app(FieldRules::class)->sanitizar($this->reglas);
        foreach ($errores as $campo => $mensaje) {
            $this->addError("reglas.{$campo}", $mensaje);
        }
        if ($errores) {
            return;
        }

        try {
            $m = FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)->findOrFail($this->editandoId);

            $duplicada = FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)
                ->where('form_key_normalizada', Texto::normalizar($this->editClave))
                ->where('deuda_campo_id', $this->editCampoId)
                ->whereKeyNot($m->id)
                ->exists();
            if ($duplicada) {
                $this->addError('editClave', 'Esa clave ya está relacionada con ese campo en esta plantilla.');

                return;
            }

            $m->update([
                'form_key'       => $this->editClave,
                'deuda_campo_id' => $this->editCampoId,
                'extraer'        => $this->editExtraer,
                'obligatorio'    => $this->editObligatorio,
                'reglas'         => $reglas,
            ]);

            $this->editandoId = null;
            $this->avisar('success', 'Reglas guardadas.');
        } catch (Throwable $e) {
            $this->error('guardar las reglas', $e);
        }
    }

    public function alternarCatalogo(): void
    {
        $this->verCatalogo = ! $this->verCatalogo;
    }

    public function cancelarEdicion(): void
    {
        $this->editandoId = null;
        $this->resetValidation();
    }

    /** Las listas se editan como texto (una por línea) en el formulario. */
    private function reglasParaFormulario(array $r): array
    {
        $r = array_merge(app(FieldRules::class)->vacias(), $r);
        $r['valores'] = implode("\n", (array) $r['valores']);
        $r['formatos_fecha'] = implode("\n", (array) $r['formatos_fecha']);

        return $r;
    }

    /* ================================================================ */
    /* Sugerencias automáticas                                          */
    /* ================================================================ */

    public function generarSugerencias(): void
    {
        if (! $this->perfilId) {
            return;
        }

        try {
            $suggester = app(MappingSuggester::class);
            $claves = array_column($suggester->clavesFrecuentes(), 'clave');
            $yaMapeadas = FormFieldMapping::where('form_mapping_profile_id', $this->perfilId)
                ->pluck('form_key_normalizada')->flip()->map(fn () => true)->all();

            $this->sugerencias = $suggester->sugerir($claves, DeudaCampo::mapeables()->orderBy('orden')->get(), $yaMapeadas);
            $this->sugerenciasMarcadas = array_map('strval', array_keys($this->sugerencias));

            $this->avisar(
                $this->sugerencias ? 'info' : 'warning',
                $this->sugerencias
                    ? count($this->sugerencias).' relación(es) sugerida(s) a partir de '.count($claves).' claves de documentos ya leídos. Revise y aplique las que correspondan.'
                    : 'No se encontraron sugerencias (o todas las claves frecuentes ya están relacionadas).'
            );
        } catch (Throwable $e) {
            $this->error('generar sugerencias', $e);
        }
    }

    public function aplicarSugerencias(): void
    {
        $creadas = 0;

        try {
            DB::transaction(function () use (&$creadas) {
                foreach ($this->sugerenciasMarcadas as $i) {
                    $s = $this->sugerencias[(int) $i] ?? null;
                    $campo = $s ? DeudaCampo::mapeables()->find($s['campo_id']) : null;
                    if ($campo && $this->crearRelacion($s['clave'], $campo, $s['extraer'], false)) {
                        $creadas++;
                    }
                }
            });
            $this->reset(['sugerencias', 'sugerenciasMarcadas']);
            $this->avisar('success', "Se agregaron {$creadas} relación(es) con reglas sugeridas. Revise las reglas de cada una.");
        } catch (Throwable $e) {
            $this->error('aplicar las sugerencias', $e);
        }
    }

    public function descartarSugerencias(): void
    {
        $this->reset(['sugerencias', 'sugerenciasMarcadas']);
    }

    /* ================================================================ */
    /* Prueba con un documento                                          */
    /* ================================================================ */

    public function probar(int $documentId): void
    {
        try {
            $doc = FormDocument::findOrFail($documentId);
            $perfil = FormMappingProfile::findOrFail($this->perfilId);
            $r = app(FormDataValidator::class)->validarDocumento($doc, $perfil);

            unset($r['perfil']); // no se guarda el modelo en el estado del componente
            $r['documento'] = ['id' => $doc->id, 'uuid' => $doc->uuid, 'nombre' => $doc->original_name, 'titulo' => $doc->form_title];
            $this->prueba = $r;
        } catch (Throwable $e) {
            $this->error('probar la validación', $e);
        }
    }

    public function cerrarPrueba(): void
    {
        $this->prueba = null;
    }

    /* ================================================================ */

    public function cerrarAviso(): void
    {
        $this->aviso = null;
    }

    private function avisar(string $tipo, string $texto): void
    {
        $this->aviso = ['tipo' => $tipo, 'texto' => $texto];
    }

    private function error(string $accion, Throwable $e): void
    {
        Log::error("[FormReader] Error al {$accion} (mapeo Deuda)", ['error' => $e->getMessage()]);
        $this->avisar('danger', "No se pudo {$accion}. Intente nuevamente.");
    }

    /** Columnas reales de la tabla Deuda (para advertir campos del catálogo que no existen). */
    private function columnasDeuda(): ?array
    {
        $tabla = (string) config('form_reader.mapping.deuda_table', 'deuda');

        return Cache::remember("form-reader:columnas:{$tabla}", 600, function () use ($tabla) {
            try {
                return Schema::hasTable($tabla) ? Schema::getColumnListing($tabla) : null;
            } catch (Throwable) {
                return null;
            }
        });
    }

    public function render()
    {
        $rules = app(FieldRules::class);
        $perfiles = FormMappingProfile::withCount('mappings')->orderByDesc('es_predeterminada')->orderBy('nombre')->get();

        $relaciones = $this->perfilId
            ? FormFieldMapping::with('campo')->where('form_mapping_profile_id', $this->perfilId)->orderBy('orden')->orderBy('id')->get()
            : collect();

        $catalogo = DeudaCampo::orderBy('orden')->get();
        $columnas = $this->columnasDeuda();
        $usados = $relaciones->pluck('deuda_campo_id')->countBy();

        $filtro = Texto::normalizar($this->filtroCatalogo);
        $catalogoVisible = $filtro === ''
            ? $catalogo
            : $catalogo->filter(fn ($c) => str_contains(Texto::normalizar($c->titulo.' '.$c->nombre_campo.' '.$c->tipo), $filtro));

        // Documentos recientes con datos, para la prueba.
        $documentos = FormDocument::query()
            ->whereIn('status', ['transcrito', 'requiere_revision', 'en_revision', 'revisado'])
            ->when(trim($this->buscarDocumento) !== '', function ($q) {
                $t = trim($this->buscarDocumento);
                $q->where(fn ($w) => $w->whereLike('original_name', '%'.$t.'%', caseSensitive: false)
                    ->orWhereLike('form_title', '%'.$t.'%', caseSensitive: false)
                    ->orWhere('uuid', $t)
                    ->when(ctype_digit($t), fn ($x) => $x->orWhere('id', (int) $t)));
            })
            ->latest('id')->limit(8)->get(['id', 'uuid', 'original_name', 'form_title', 'status', 'created_at']);

        // Prueba en vivo de las reglas que se están editando (todavía sin guardar).
        $resultadoValorPrueba = null;
        if ($this->editandoId && $this->valorPrueba !== '') {
            [$reglasPrueba] = $rules->sanitizar($this->reglas);
            $resultadoValorPrueba = app(FormDataValidator::class)
                ->validarValor($this->valorPrueba, $reglasPrueba, $this->editObligatorio, $this->editExtraer);
        }

        return view('livewire.form-reader.form-mapping-config', [
            'resultadoValorPrueba' => $resultadoValorPrueba,
            'perfiles'        => $perfiles,
            'relaciones'      => $relaciones,
            'camposMapeables' => $catalogo->filter(fn ($c) => $c->activo && ! $c->es_calculado)->groupBy('tipo'),
            'catalogo'        => $catalogoVisible,
            'totalCatalogo'   => $catalogo->count(),
            'columnas'        => $columnas,
            'tablaDeuda'      => config('form_reader.mapping.deuda_table', 'deuda'),
            'usados'          => $usados,
            'clavesFrecuentes'=> app(MappingSuggester::class)->clavesFrecuentes(),
            'documentos'      => $documentos,
            'rules'           => $rules,
            'tiposRegla'      => FieldRules::TIPOS,
            'opcionesExtraer' => FormFieldMapping::EXTRAER,
            'campoEditado'    => $this->editCampoId ? $catalogo->firstWhere('id', $this->editCampoId) : null,
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Relación de campos con la tabla Deuda');
    }
}
