<?php

namespace App\Support\FormReader;

use InvalidArgumentException;

/**
 * Generador de códigos de barras Code 128 en SVG, sin librerías externas.
 *
 * - Sólo dígitos y largo par: usa el subconjunto C (dos dígitos por símbolo, más compacto).
 * - Cualquier otro texto ASCII imprimible: usa el subconjunto B.
 * El SVG resultante se puede incrustar en DomPDF como imagen (data URI).
 */
class CodigoBarras128
{
    /** Anchos barra/espacio de cada símbolo (0..106; el 106 es STOP). */
    private const PATRONES = [
        '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
        '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
        '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
        '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
        '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
        '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
        '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
        '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
        '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
        '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
        '114131', '311141', '411131', '211412', '211214', '211232', '2331112',
    ];

    private const START_B = 104;
    private const START_C = 105;
    private const STOP = 106;

    /** Módulos de zona silenciosa a cada lado (mínimo del estándar: 10). */
    private const ZONA_SILENCIOSA = 10;

    /**
     * Valores Code 128 (inicio, datos, dígito verificador y STOP) del texto.
     *
     * @return int[]
     */
    public static function codificar(string $texto): array
    {
        if ($texto === '') {
            throw new InvalidArgumentException('El texto del código de barras está vacío.');
        }

        if (preg_match('/^\d+$/', $texto) && strlen($texto) % 2 === 0) {
            $valores = [self::START_C];
            foreach (str_split($texto, 2) as $par) {
                $valores[] = (int) $par;
            }
        } else {
            if (! preg_match('/^[\x20-\x7E]+$/', $texto)) {
                throw new InvalidArgumentException('El código de barras sólo admite caracteres ASCII imprimibles.');
            }
            $valores = [self::START_B];
            foreach (str_split($texto) as $caracter) {
                $valores[] = ord($caracter) - 32;
            }
        }

        // Dígito verificador: inicio + suma(posición × valor), módulo 103.
        $suma = $valores[0];
        for ($i = 1, $n = count($valores); $i < $n; $i++) {
            $suma += $i * $valores[$i];
        }
        $valores[] = $suma % 103;
        $valores[] = self::STOP;

        return $valores;
    }

    /**
     * SVG del código de barras.
     *
     * @param  float  $modulo  Ancho de la barra más delgada (unidades del SVG).
     * @param  float  $alto    Alto de las barras.
     */
    public static function svg(string $texto, float $modulo = 2.0, float $alto = 60.0): string
    {
        $x = self::ZONA_SILENCIOSA * $modulo;
        $barras = '';

        foreach (self::codificar($texto) as $valor) {
            // Los anchos se alternan: barra, espacio, barra, ... (el patrón siempre empieza con barra).
            foreach (str_split(self::PATRONES[$valor]) as $i => $ancho) {
                $w = (int) $ancho * $modulo;
                if ($i % 2 === 0) {
                    $barras .= sprintf('<rect x="%s" y="0" width="%s" height="%s"/>', self::num($x), self::num($w), self::num($alto));
                }
                $x += $w;
            }
        }

        $total = $x + self::ZONA_SILENCIOSA * $modulo;

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 %1$s %2$s">'
            .'<rect x="0" y="0" width="%1$s" height="%2$s" fill="#ffffff"/><g fill="#000000">%3$s</g></svg>',
            self::num($total), self::num($alto), $barras
        );
    }

    /** SVG como data URI, listo para <img src="..."> en DomPDF. */
    public static function dataUri(string $texto, float $modulo = 2.0, float $alto = 60.0): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode(self::svg($texto, $modulo, $alto));
    }

    private static function num(float $n): string
    {
        return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    }
}
