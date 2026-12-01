<?php

namespace App\Support\FormReader;

use Illuminate\Support\Str;

/**
 * Utilidades de texto para comparar claves de formulario.
 */
final class Texto
{
    /**
     * "N° de Póliza:" => "n de poliza"
     * Minúsculas, sin tildes, sin puntuación, espacios simples.
     */
    public static function normalizar(?string $texto): string
    {
        $texto = Str::lower(Str::ascii((string) $texto));
        $texto = preg_replace('/[^a-z0-9]+/', ' ', $texto) ?? '';

        return trim($texto);
    }

    /** Palabras significativas (sin artículos/preposiciones) para comparar similitud. */
    public static function palabras(?string $texto): array
    {
        $vacias = ['de', 'del', 'la', 'el', 'los', 'las', 'n', 'no', 'nro', 'num', 'numero', 'y', 'a', 'en', 'por', 'para'];

        return array_values(array_diff(array_filter(explode(' ', self::normalizar($texto))), $vacias));
    }
}
