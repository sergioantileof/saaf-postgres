<?php

namespace App\Support\FormReader;

use App\Services\FormReader\Catalogos\FormCatalogResolver;

/**
 * Validación de integridad de los RUT en los campos transcritos.
 *
 * Un campo es de RUT si la última parte de su nombre contiene la palabra "Rut"
 * ("1. Asegurable Titular › Rut", "6. Beneficiarios › Rut (fila 1)", "Rut Empresa").
 *
 * Reglas (sólo si el campo tiene valor):
 *   - Formato: cuerpo de 7 u 8 dígitos (con o sin puntos), guion y dígito verificador (0-9 o K).
 *     Se acepta un índice de empresa al final ("61.981.240-9/01").
 *   - El dígito verificador debe ser el que corresponde al cuerpo (módulo 11).
 *   - Sin dígito verificador ("16518004") es un error: se informa cuál corresponde.
 *
 *   ValidadorRut::error('15.546.582-4')  → null (correcto)
 *   ValidadorRut::error('15.546.582-6')  → "Dígito verificador incorrecto: para 15.546.582 corresponde 4."
 */
final class ValidadorRut
{
    /** RUT mínimo y máximo aceptados (cuerpo, sin DV). */
    private const MINIMO = 1000000;

    private const MAXIMO = 99999999;

    /** true si el nombre del campo corresponde a un RUT. */
    public static function esCampoRut(?string $key): bool
    {
        $titulo = FormCatalogResolver::ultimaParte($key);

        return (bool) preg_match('/(?<![\p{L}])r\.?\s?u\.?\s?t\.?(?![\p{L}])/iu', $titulo);
    }

    /** Mensaje de error del campo, o null si no es un campo de RUT, está vacío o es correcto. */
    public static function errorCampo(?string $key, ?string $valor): ?string
    {
        return self::esCampoRut($key) ? self::error($valor) : null;
    }

    /** Mensaje de error del valor, o null si es un RUT correcto (o está vacío). */
    public static function error(?string $valor): ?string
    {
        $texto = trim((string) $valor);
        if ($texto === '') {
            return null;
        }

        // Índice de empresa al final: "61.981.240-9/01" → "61.981.240-9".
        $texto = trim(preg_replace('/\s*[\/\\\\|]\s*\d{1,4}\s*$/u', '', $texto) ?? $texto);

        // Sólo se permiten dígitos, puntos, espacios, guion y K.
        if (! preg_match('/^[0-9.\s]+(?:\s*-\s*[0-9kK])?$/u', $texto) && ! preg_match('/^[0-9.\s]+[kK]$/u', $texto)) {
            return 'RUT con formato inválido: use 12.345.678-9.';
        }

        $tieneGuion = str_contains($texto, '-');
        $limpio = Rut::normalize($texto);

        // Sin guion: o es sólo el cuerpo (falta el DV) o trae el DV pegado.
        if (! $tieneGuion && ! Rut::isValid($limpio)) {
            $cuerpo = preg_replace('/\D/', '', $limpio) ?? '';
            if (self::cuerpoValido($cuerpo)) {
                return 'Falta el dígito verificador: '.Rut::format($cuerpo.Rut::verifier($cuerpo)).'.';
            }
        }

        $cuerpo = substr($limpio, 0, -1);
        $dv = substr($limpio, -1);
        if (! ctype_digit($cuerpo) || ! self::cuerpoValido($cuerpo)) {
            return 'RUT con formato inválido: el número debe tener 7 u 8 dígitos.';
        }

        $correcto = Rut::verifier($cuerpo);
        if ($dv !== $correcto) {
            return 'Dígito verificador incorrecto: para '.number_format((int) $cuerpo, 0, ',', '.').' corresponde '.$correcto.'.';
        }

        return null;
    }

    /**
     * Errores de RUT de una lista de campos ([['key' => ..., 'value' => ...], ...]).
     *
     * @return array<int|string, string>  [índice del campo => mensaje]
     */
    public static function errores(array $campos): array
    {
        $errores = [];
        foreach ($campos as $i => $campo) {
            if ($mensaje = self::errorCampo($campo['key'] ?? null, isset($campo['value']) ? (string) $campo['value'] : null)) {
                $errores[$i] = $mensaje;
            }
        }

        return $errores;
    }

    private static function cuerpoValido(string $cuerpo): bool
    {
        return ctype_digit($cuerpo) && (int) $cuerpo >= self::MINIMO && (int) $cuerpo <= self::MAXIMO;
    }
}
