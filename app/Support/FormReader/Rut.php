<?php

namespace App\Support\FormReader;

/**
 * Utilidades para RUT chileno.
 *
 *  normalize("15.482.317-k") => "15482317K"
 *  isValid("15.482.317-K")   => valida el dígito verificador (módulo 11)
 *  format("15482317K")       => "15.482.317-K"
 */
final class Rut
{
    /** Deja sólo dígitos y K (mayúscula). */
    public static function normalize(?string $rut): string
    {
        return strtoupper(preg_replace('/[^0-9kK]/', '', (string) $rut) ?? '');
    }

    /** true si el RUT trae dígito verificador y éste es correcto. */
    public static function isValid(?string $rut): bool
    {
        $rut = self::normalize($rut);
        if (strlen($rut) < 2 || ! ctype_digit(substr($rut, 0, -1))) {
            return false;
        }

        return self::verifier(substr($rut, 0, -1)) === substr($rut, -1);
    }

    /** Calcula el dígito verificador de un número de RUT. */
    public static function verifier(string $number): string
    {
        $sum = 0;
        $factor = 2;
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $sum += (int) $number[$i] * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }
        $dv = 11 - ($sum % 11);

        return match ($dv) {
            11      => '0',
            10      => 'K',
            default => (string) $dv,
        };
    }

    public static function format(?string $rut): string
    {
        $rut = self::normalize($rut);
        if (strlen($rut) < 2) {
            return $rut;
        }

        return number_format((int) substr($rut, 0, -1), 0, ',', '.').'-'.substr($rut, -1);
    }
}
