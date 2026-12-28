<?php

namespace App\Support\FormReader;

use App\Services\FormReader\Catalogos\IndiceEmpresa;

/**
 * Campos con el mismo nombre en un documento (por ejemplo, el OCR leyó dos veces
 * "1. Asegurable Titular › Rut", o el revisor agregó a mano un campo que ya existía).
 *
 * Se comparan los nombres normalizados (sin tildes, mayúsculas ni puntuación). Las filas de
 * beneficiarios y dependientes no se confunden porque su nombre incluye "(fila N)" o el número.
 *
 *  - Mismo nombre y mismo valor     → aviso (sobra uno: se puede eliminar).
 *  - Mismo nombre y valores distintos → el JSON podría tomar cualquiera de los dos: se informa
 *    como error bloqueante (configurable) para que el revisor elimine el que no corresponde.
 *
 * Funciona con los campos en pantalla (arrays key/value/page) o con los guardados.
 */
final class CamposDuplicados
{
    /**
     * Grupos de campos repetidos.
     *
     * @param  array<int|string, array{key?: ?string, value?: ?string, page?: ?int}>  $campos
     * @return array<int, array{key: string, indices: array<int, int|string>, paginas: array<int, int>, valores: array<int, string>, distintos: bool}>
     */
    public static function grupos(array $campos): array
    {
        $porNombre = [];
        foreach ($campos as $i => $c) {
            $key = trim((string) ($c['key'] ?? ''));
            $norm = Texto::normalizar($key);
            if ($norm === '' || IndiceEmpresa::esCampo($key)) {
                continue;
            }
            $porNombre[$norm][] = $i;
        }

        $grupos = [];
        foreach ($porNombre as $indices) {
            if (count($indices) < 2) {
                continue;
            }
            $valores = [];
            $paginas = [];
            foreach ($indices as $i) {
                $paginas[] = (int) ($campos[$i]['page'] ?? 0);
                $v = trim((string) ($campos[$i]['value'] ?? ''));
                if ($v !== '' && $v !== '[Firma]') {
                    $valores[] = $v;
                }
            }

            $grupos[] = [
                'key'       => trim((string) $campos[$indices[0]]['key']),
                'indices'   => $indices,
                'paginas'   => array_values(array_unique($paginas)),
                'valores'   => $valores,
                'distintos' => self::sonDistintos($valores),
            ];
        }

        return $grupos;
    }

    /**
     * Para la pantalla: [índice del campo => texto del aviso].
     *
     * @return array<int|string, array{texto: string, distintos: bool}>
     */
    public static function porCampo(array $campos): array
    {
        $marcas = [];
        foreach (self::grupos($campos) as $g) {
            foreach ($g['indices'] as $i) {
                $otras = [];
                foreach ($g['indices'] as $j) {
                    if ($j !== $i) {
                        $otras[] = 'pág. '.(int) ($campos[$j]['page'] ?? 0);
                    }
                }
                $marcas[$i] = [
                    'texto'     => 'Campo duplicado (también en '.implode(', ', array_unique($otras)).')'
                        .($g['distintos'] ? ' con otro valor: elimine el que no corresponde.' : ' con el mismo valor: puede eliminar uno.'),
                    'distintos' => $g['distintos'],
                ];
            }
        }

        return $marcas;
    }

    /** true si hay al menos dos valores con contenido diferente (las fechas se comparan como fecha). */
    private static function sonDistintos(array $valores): bool
    {
        $unicos = [];
        foreach ($valores as $v) {
            $clave = ($f = ValidadorFecha::aFecha($v)) ? 'fecha:'.$f->format('Y-m-d') : Texto::normalizar($v);
            $unicos[$clave] = true;
        }

        return count($unicos) > 1;
    }
}
