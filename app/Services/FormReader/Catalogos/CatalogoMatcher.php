<?php

namespace App\Services\FormReader\Catalogos;

use App\Support\FormReader\Rut;
use App\Support\FormReader\Texto;

/**
 * Busca el valor transcrito de un campo en su catálogo y devuelve el ID asociado.
 *
 * Orden de búsqueda (gana el primer nivel con una sola coincidencia):
 *   0. homologación: el valor es uno de los nombres del formulario registrados en la fila del
 *                   catálogo (columna indicada en 'homologacion'; varios separados por "|").
 *                   Ej.: plan "PLAN MUJER A" → fila PF_MUJER (valor_2 = "PLAN MUJER A"). puntaje 1.00
 *   1. exacto     : el valor normalizado (sin tildes, mayúsculas ni puntuación) es igual al key
 *                   o a otra columna de búsqueda (código, RUT, ID).               puntaje 1.00
 *   2. palabras   : todas las palabras de uno están en el otro ("Prevision de salud - FONASA" / "FONASA"). 0.92
 *   3. prefijo    : uno empieza con el otro ("Masc" / "Masculino").                0.88
 *   4. similitud  : parecido de texto (errores de OCR: "Estacion Centrl"), también
 *                   contra los nombres homologados ("PLAN MUJR A").                 0.82 a 0.99
 * Si en un nivel hay más de una coincidencia distinta, no se elige ninguna (ambiguo).
 */
class CatalogoMatcher
{
    public function __construct(private readonly CatalogoRepositorio $repo)
    {
    }

    /**
     * @return array{id: string, glosa: string, fila: array, metodo: string, puntaje: float}|null
     */
    public function buscar(string $catalogo, ?string $valor): ?array
    {
        $def = $this->repo->definicion($catalogo);
        $valor = trim((string) $valor);
        if (! $def || $valor === '' || in_array($valor, ['[Firma]', '—', '-'], true)) {
            return null;
        }

        $filas = $this->repo->filas($catalogo);
        if ($filas === []) {
            return null;
        }

        // RUT: se compara sólo por dígitos, con y sin dígito verificador.
        if (($def['tipo_key'] ?? 'texto') === 'rut') {
            if ($r = $this->buscarRut($filas, $valor)) {
                return $r;
            }
        }

        $buscado = $this->normalizar($valor, $def['reemplazos'] ?? []);
        if ($buscado === '') {
            return null;
        }

        // 0) homologación: nombres del formulario registrados en el catálogo.
        $reemplazos = $def['reemplazos'] ?? [];
        $colHomologacion = $def['homologacion'] ?? null;
        if ($colHomologacion) {
            $hits = [];
            foreach ($filas as $f) {
                foreach ($this->homologados($f, $colHomologacion, $reemplazos) as $nombre) {
                    if ($nombre === $buscado) {
                        $hits[$f['valor_1']] = $f;
                        break;
                    }
                }
            }
            if ($r = $this->unico($hits, 'homologacion', 1.0)) {
                return $r;
            }
        }

        $columnas = array_values(array_unique(array_merge($def['buscar_en'] ?? ['key'], ['valor_1'])));
        // La columna de homologación se compara arriba (con reemplazos y varios nombres).
        $columnas = array_values(array_diff($columnas, $colHomologacion ? [$colHomologacion] : []));

        // 1) exacto
        $hits = [];
        foreach ($filas as $f) {
            foreach ($columnas as $col) {
                if ($f[$col] !== null && $this->normalizar((string) $f[$col]) === $buscado) {
                    $hits[$f['valor_1']] = $f;
                    break;
                }
            }
        }
        if ($r = $this->unico($hits, 'exacto', 1.0)) {
            return $r;
        }
        if (count($hits) > 1) {
            return null; // ambiguo
        }

        $palabrasBuscado = $this->palabras($buscado);

        // 2) palabras contenidas  3) prefijo
        $porPalabras = [];
        $porPrefijo = [];
        foreach ($filas as $f) {
            $k = $this->normalizar((string) $f['key']);
            if ($k === '') {
                continue;
            }
            $pk = $this->palabras($k);
            if ($pk && $palabrasBuscado && (array_diff($pk, $palabrasBuscado) === [] || array_diff($palabrasBuscado, $pk) === [])) {
                $porPalabras[$f['valor_1']] = $f;
            }
            if (mb_strlen($buscado) >= 3 && (str_starts_with($k, $buscado) || str_starts_with($buscado, $k))) {
                $porPrefijo[$f['valor_1']] = $f;
            }
        }
        if ($r = $this->unico($porPalabras, 'palabras', 0.92)) {
            return $r;
        }
        if ($r = $this->unico($porPrefijo, 'prefijo', 0.88)) {
            return $r;
        }

        // 4) similitud (errores de lectura)
        if (($def['difuso'] ?? true) && mb_strlen($buscado) >= 4) {
            $minimo = (float) config('form_reader_catalogos.similitud_minima', 0.82);
            $mejor = null;
            $segundo = 0.0;
            foreach ($filas as $f) {
                $p = $this->similitud($buscado, $this->normalizar((string) $f['key']));
                foreach ($colHomologacion ? $this->homologados($f, $colHomologacion, $reemplazos) : [] as $nombre) {
                    $p = max($p, $this->similitud($buscado, $nombre));
                }
                if (! $mejor || $p > $mejor[1]) {
                    $segundo = $mejor[1] ?? 0.0;
                    $mejor = [$f, $p];
                } elseif ($p > $segundo) {
                    $segundo = $p;
                }
            }
            // Debe superar el mínimo y diferenciarse del segundo mejor.
            if ($mejor && $mejor[1] >= $minimo && $mejor[1] - $segundo >= 0.04) {
                return $this->resultado($mejor[0], 'similitud', round($mejor[1], 3));
            }
        }

        return null;
    }

    /* ---------------------------------------------------------------- */

    /**
     * Todas las filas de un catálogo con clave RUT que corresponden al RUT indicado
     * (con o sin dígito verificador), ordenadas por valor_2 (en via_cobro, el índice).
     * Un mismo RUT puede tener varias filas: una por índice.
     *
     * @return array<int, array>
     */
    public function filasPorRut(string $catalogo, ?string $rut): array
    {
        $digitos = Rut::normalize($rut);
        if (strlen($digitos) < 7) {
            return [];
        }
        $candidatos = array_unique([$digitos, substr($digitos, 0, -1)]);

        $hits = array_values(array_filter(
            $this->repo->filas($catalogo),
            fn ($f) => in_array(Rut::normalize((string) $f['key']), $candidatos, true)
        ));
        usort($hits, fn ($a, $b) => (int) $a['valor_2'] <=> (int) $b['valor_2']);

        return $hits;
    }

    private function buscarRut(array $filas, string $valor): ?array
    {
        $digitos = Rut::normalize($valor);
        if (strlen($digitos) < 7) {
            return null;
        }
        $candidatos = array_unique([$digitos, substr($digitos, 0, -1)]); // con y sin DV
        

        $hits = [];
        foreach ($filas as $f) {
            $k = Rut::normalize((string) $f['key']);
            if (in_array($k, $candidatos, true)) {
                $hits[] = $f;
            }
        }
        if ($hits === []) {
            return null;
        }

        // Un mismo RUT puede tener varias filas (por ejemplo, vía de cobro con distinto índice):
        // se usa la primera (menor índice) e informa la cantidad.
        $r = $this->resultado($hits[0], 'exacto', 1.0);
        $r['alternativas'] = count($hits);

        return $r;
    }

    private function unico(array $hits, string $metodo, float $puntaje): ?array
    {
        return count($hits) === 1 ? $this->resultado(reset($hits), $metodo, $puntaje) : null;
    }

    private function resultado(array $fila, string $metodo, float $puntaje): array
    {
        return [
            'id'      => (string) $fila['valor_1'],
            'glosa'   => (string) $fila['key'],
            'fila'    => $fila,
            'metodo'  => $metodo,
            'puntaje' => $puntaje,
        ];
    }

    /**
     * Nombres homologados de una fila (columna de homologación, separados por "|"), normalizados
     * con los mismos reemplazos que el valor buscado.
     *
     * @return array<int, string>
     */
    private function homologados(array $fila, string $columna, array $reemplazos): array
    {
        $texto = trim((string) ($fila[$columna] ?? ''));
        if ($texto === '') {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($n) => $this->normalizar(trim($n), $reemplazos),
            explode('|', $texto)
        ), fn ($n) => $n !== ''));
    }

    /** Minúsculas, sin tildes ni puntuación; "_" como espacio; reemplazos de palabras completas. */
    public function normalizar(string $texto, array $reemplazos = []): string
    {
        $t = Texto::normalizar(str_replace('_', ' ', $texto));
        foreach ($reemplazos as $de => $a) {
            $de = Texto::normalizar((string) $de);
            if ($de !== '') {
                $t = trim(preg_replace('/\b'.preg_quote($de, '/').'\b/u', Texto::normalizar((string) $a), $t) ?? $t);
            }
        }

        return trim(preg_replace('/\s+/', ' ', $t) ?? $t);
    }

    private function palabras(string $normalizado): array
    {
        $vacias = ['de', 'del', 'la', 'el', 'los', 'las', 'y', 'por', 'con', 'a', 'en'];

        return array_values(array_diff(array_filter(explode(' ', $normalizado), fn ($p) => $p !== ''), $vacias));
    }

    /** Similitud 0-1 basada en la distancia de edición (Levenshtein). */
    private function similitud(string $a, string $b): float
    {
        if ($a === '' || $b === '') {
            return 0.0;
        }
        $max = max(strlen($a), strlen($b));
        if ($max > 255) {
            return 0.0;
        }

        return 1 - levenshtein($a, $b) / $max;
    }
}
