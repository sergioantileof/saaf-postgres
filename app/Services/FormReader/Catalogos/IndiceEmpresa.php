<?php

namespace App\Services\FormReader\Catalogos;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Services\FormReader\FormFieldMatcher;
use App\Services\FormReader\Cotizacion\CotizacionConfiguracion;
use App\Support\FormReader\Rut;
use App\Support\FormReader\Texto;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Campo adicional "Indice Empresa" de cada formulario.
 *
 * Índice de la empresa (empleador) en el catálogo via_cobro de auxiliares
 * (key = RUT, valor_1 = ID vía cobro, valor_2 = índice, valor_3 = DV, valor_4 = nombre fantasía).
 *
 *  - El RUT de la empresa sale del campo del dato "rut_empleador" (por ejemplo
 *    "8. Identificación del lugar de cierre, empresa › Rut" = "61.981.240-9/01"):
 *    sólo el número, sin DV ni índice → 61981240.
 *  - Valor inicial del campo:
 *      sin RUT de empresa                                → "1";
 *      índice escrito ("/01" o campo "Índice")           → ese índice;
 *      el RUT tiene una sola fila en el catálogo         → su índice;
 *      el RUT tiene varias filas y no se indicó índice   → vacío, para que el revisor elija.
 *  - En el editor el campo muestra un select con las filas de via_cobro de ese RUT; la
 *    opción elegida guarda el ID vía cobro (catalogo_id) y el índice como valor.
 *  - El JSON Cotización usa este campo para ViaCobro.Indice (vacío = 1).
 */
class IndiceEmpresa
{
    /** Título (key) del campo. */
    public const KEY = 'Indice Empresa';

    public const CATALOGO = 'via_cobro';

    /** Índice que se usa cuando no hay RUT de empresa o el campo queda vacío. */
    public const POR_DEFECTO = '1';

    public function __construct(
        private readonly CatalogoMatcher $matcher,
        private readonly CatalogoRepositorio $repo,
        private readonly CotizacionConfiguracion $configuracion,
    ) {
    }

    public static function esCampo(?string $key): bool
    {
        return Texto::normalizar($key) === Texto::normalizar(self::KEY);
    }

    /**
     * Crea el campo en el documento si no existe. No modifica uno existente (puede haber
     * sido corregido por un revisor). Devuelve el campo, o null si no se pudo crear.
     */
    public function asegurar(FormDocument $document): ?FormField
    {
        try {
            $campos = FormField::where('form_document_id', $document->id)
                ->orderBy('page_number')->orderBy('position')
                ->get(['id', 'page_number', 'position', 'key', 'value']);

            $existente = $campos->first(fn ($c) => self::esCampo($c->key));
            if ($existente) {
                return $existente;
            }

            $campoRut = $this->campoRut($campos->map(fn ($c) => ['key' => $c->key, 'value' => $c->value, 'page' => $c->page_number, 'position' => $c->position])->all());
            $rut = self::rutSinDv($campoRut['value'] ?? null);
            $indiceEscrito = $this->indiceEscrito($campoRut['value'] ?? null, $campos->all());

            $valor = $this->valorInicial($rut, $indiceEscrito);
            $columnas = $this->columnas($rut, $valor);
            $pendiente = $rut !== null && $valor === '';

            // Insert directo: el evento "saving" del modelo buscaría en el catálogo sin conocer el RUT.
            $id = FormField::query()->insertGetId([
                'form_document_id' => $document->id,
                'page_number'      => $campoRut['page'] ?? max(1, (int) $campos->max('page_number')),
                'position'         => $campoRut['position'] ?? ((int) $campos->max('position') + 1),
                'key'              => self::KEY,
                'value'            => $valor,
                'original_key'     => self::KEY,
                'original_value'   => $valor,
                // Sin índice elegido: confianza 0 para que el campo quede marcado y el revisor lo complete.
                'confidence'       => $pendiente ? 0.0 : 1.0,
                'legible'          => true,
                'notes'            => $pendiente
                    ? 'Campo agregado: elija el índice de la empresa (RUT '.$rut.') en la lista.'
                    : 'Campo agregado: índice de la empresa en el catálogo via_cobro.',
                'is_edited'        => false,
                'is_manual'        => false,
                'created_at'       => now(),
                'updated_at'       => now(),
            ] + $columnas + app(FormFieldMatcher::class)->searchColumns(self::KEY, $valor));

            return FormField::find($id);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo agregar el campo Indice Empresa', ['document' => $document->id, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Columnas catalogo_* del campo para un RUT y un índice.
     * Con coincidencia: catalogo_id = ID vía cobro de la fila (RUT, índice).
     */
    public function columnas(?int $rut, ?string $indice): array
    {
        $vacio = ['catalogo' => self::CATALOGO] + FormCatalogResolver::VACIO;
        $indice = trim((string) $indice);

        if ($rut === null || $indice === '' || ! ctype_digit($indice)) {
            return $vacio;
        }

        foreach ($this->filas($rut) as $f) {
            if ((int) $f['valor_2'] === (int) $indice) {
                return [
                    'catalogo'        => self::CATALOGO,
                    'catalogo_id'     => (string) $f['valor_1'],
                    'catalogo_glosa'  => mb_substr($this->repo->etiqueta(self::CATALOGO, $f), 0, 60),
                    'catalogo_metodo' => 'exacto',
                    'catalogo_score'  => 1.0,
                ];
            }
        }

        return ['catalogo' => self::CATALOGO] + FormCatalogResolver::VACIO + ['catalogo_metodo' => 'sin_coincidencia'];
    }

    /** Columnas del campo calculadas con los demás campos guardados del mismo documento. */
    public function columnasDelDocumento(int $documentId, ?string $indice): array
    {
        return $this->columnas($this->rutDelDocumento($documentId), $indice);
    }

    /**
     * Opciones del select: [ID vía cobro => "Índice N · nombre fantasía · RUT-DV"].
     *
     * @return array<string, string>
     */
    public function opciones(?int $rut): array
    {
        $opciones = [];
        foreach ($this->filas($rut) as $f) {
            $opciones[(string) $f['valor_1']] = 'Índice '.(int) $f['valor_2'].' · '.trim((string) $f['valor_4']).' · '.$f['key'].'-'.$f['valor_3'];
        }

        return $opciones;
    }

    /** Fila de via_cobro elegida (por ID vía cobro). */
    public function filaPorId(?string $id): ?array
    {
        return ($id === null || $id === '') ? null : $this->repo->porId(self::CATALOGO, $id);
    }

    /** Filas de via_cobro del RUT (una por índice), ordenadas por índice. */
    public function filas(?int $rut): array
    {
        if ($rut === null) {
            return [];
        }

        try {
            return $this->matcher->filasPorRut(self::CATALOGO, (string) $rut);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo leer el catálogo via_cobro', ['rut' => $rut, 'error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * RUT de la empresa a partir de una lista de campos [key, value, page?, position?]
     * (sirve con los campos guardados o con los que se están editando en pantalla).
     */
    public function rutDeCampos(array $campos): ?int
    {
        return self::rutSinDv($this->campoRut($campos)['value'] ?? null);
    }

    public function rutDelDocumento(int $documentId): ?int
    {
        $campos = FormField::where('form_document_id', $documentId)
            ->orderBy('page_number')->orderBy('position')
            ->get(['key', 'value'])
            ->map(fn ($c) => ['key' => $c->key, 'value' => $c->value])
            ->all();

        return $this->rutDeCampos($campos);
    }

    /**
     * Sólo el número del RUT: "61.981.240-9/01" → 61981240; "61981240-9" → 61981240;
     * "61.981.240" → 61981240. Sin guion se asume DV final sólo si es válido.
     */
    public static function rutSinDv(?string $valor): ?int
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }
        // Se quita el índice ("/01", "\01", "|01").
        $sinIndice = preg_replace('/\s*[\/\\\\|]\s*\d{1,4}\s*$/u', '', $valor) ?? $valor;

        if (str_contains($sinIndice, '-')) {
            $cuerpo = preg_replace('/\D/', '', strstr($sinIndice, '-', true)) ?? '';
        } else {
            $n = Rut::normalize($sinIndice);
            $cuerpo = (strlen($n) >= 8 && Rut::isValid($n)) ? substr($n, 0, -1) : preg_replace('/\D/', '', $n);
        }

        return (strlen((string) $cuerpo) >= 6 && ctype_digit((string) $cuerpo)) ? (int) $cuerpo : null;
    }

    // ------------------------------------------------------------------ internos

    private function valorInicial(?int $rut, ?string $indiceEscrito): string
    {
        if ($rut === null) {
            return self::POR_DEFECTO;
        }
        if ($indiceEscrito !== null) {
            return $indiceEscrito;
        }
        $filas = $this->filas($rut);

        return count($filas) === 1 ? (string) (int) $filas[0]['valor_2'] : '';
    }

    /** Índice escrito: "/01" en el campo RUT o un campo "… empresa › Índice". */
    private function indiceEscrito(?string $valorRut, array $campos): ?string
    {
        if ($valorRut !== null && preg_match('/[\/\\\\|]\s*(\d{1,4})\s*$/u', $valorRut, $m)) {
            return (string) (int) $m[1];
        }

        $patrones = (array) ($this->datos()['indice_empleador']['patrones'] ?? []);
        foreach ($patrones as $patron) {
            foreach ($campos as $c) {
                $valor = trim((string) $c->value);
                if ($valor === '' || self::esCampo($c->key)) {
                    continue;
                }
                if (FormCatalogResolver::calza(Texto::normalizar($c->key), (string) $patron) && preg_match('/\d+/', $valor, $d)) {
                    return (string) (int) $d[0];
                }
            }
        }

        return null;
    }

    /** Primer campo con valor que calza con los patrones del dato "rut_empleador". */
    private function campoRut(array $campos): ?array
    {
        $i = $this->indiceCampoRut($campos);

        return $i === null ? null : $campos[$i];
    }

    /**
     * Posición (índice del arreglo) del campo con el RUT de la empresa, o null. Sirve para la
     * pantalla: validar ese campo contra el catálogo al salir de él (puntos 3.1 y 3.2).
     */
    public function indiceCampoRut(array $campos): int|string|null
    {
        $def = $this->datos()['rut_empleador'] ?? [];
        $patrones = (array) ($def['patrones'] ?? []);
        $excluir = (array) ($def['excluir'] ?? []);

        foreach ($patrones as $patron) {
            foreach ($campos as $i => $c) {
                $valor = trim((string) ($c['value'] ?? ''));
                if ($valor === '') {
                    continue;
                }
                $titulo = Texto::normalizar((string) $c['key']);
                if (! FormCatalogResolver::calza($titulo, (string) $patron)) {
                    continue;
                }
                foreach ($excluir as $x) {
                    if (FormCatalogResolver::calza($titulo, (string) $x)) {
                        continue 2;
                    }
                }

                return $i;
            }
        }

        return null;
    }

    /**
     * Resumen del RUT de la empresa contra el catálogo via_cobro, para la pantalla.
     *
     * @return array{rut: ?int, existe: bool, nombre: ?string, indices: array<int, int>, indice_escrito: ?string}
     */
    public function resumen(?string $valorRut): array
    {
        $rut = self::rutSinDv($valorRut);
        $filas = $this->filas($rut);
        $escrito = ($valorRut !== null && preg_match('/[\/\\\\|]\s*(\d{1,4})\s*$/u', $valorRut, $m)) ? (string) (int) $m[1] : null;

        return [
            'rut'            => $rut,
            'existe'         => $filas !== [],
            'nombre'         => $filas !== [] ? (trim((string) ($filas[0]['valor_4'] ?? '')) ?: null) : null,
            'indices'        => array_map(fn ($f) => (int) $f['valor_2'], $filas),
            'indice_escrito' => $escrito,
        ];
    }

    /**
     * Selección del campo "Indice Empresa" que corresponde al RUT en pantalla (punto 3.2):
     *  - índice escrito en el RUT ("/02") que existe en el catálogo → esa fila;
     *  - una sola fila para el RUT                                    → esa fila;
     *  - varias filas o RUT fuera del catálogo                        → sin selección.
     *
     * @return array{catalogo_id: string, value: string}|null  null = no hay una fila única.
     */
    public function seleccionPara(?string $valorRut): ?array
    {
        $rut = self::rutSinDv($valorRut);
        $filas = $this->filas($rut);
        if ($filas === []) {
            return null;
        }
        $escrito = $this->resumen($valorRut)['indice_escrito'];
        foreach ($filas as $f) {
            if ($escrito !== null && (int) $f['valor_2'] === (int) $escrito) {
                return ['catalogo_id' => (string) $f['valor_1'], 'value' => (string) (int) $f['valor_2']];
            }
        }

        return count($filas) === 1
            ? ['catalogo_id' => (string) $filas[0]['valor_1'], 'value' => (string) (int) $filas[0]['valor_2']]
            : null;
    }

    /** true si la fila elegida (ID vía cobro) es del RUT indicado. */
    public function filaEsDelRut(?string $catalogoId, ?int $rut): bool
    {
        $fila = $this->filaPorId($catalogoId);

        return $fila !== null && $rut !== null && (int) Rut::normalize((string) $fila['key']) === $rut;
    }

    private function datos(): array
    {
        return (array) ($this->configuracion->cargar()['datos'] ?? []);
    }
}
