<?php

namespace App\Support\FormReader;

use App\Services\FormReader\Catalogos\FormCatalogResolver;
use Carbon\CarbonImmutable;
use Throwable;

/**
 * Fechas de los campos transcritos: formato único dd/mm/aaaa en pantalla y validación.
 *
 * Un campo es de fecha si la última parte de su nombre contiene "Fecha" o "Nacimiento"
 * ("1. Asegurable Titular › Fecha de Nacimiento", "6. Beneficiarios › Fecha de Nac (fila 1)").
 *
 * Formatos que se reconocen (el OCR los entrega de varias formas):
 *   "2000-03-02 00:00:00", "2000-03-02", "02/03/2000", "2-3-2000", "29.07.2026.", "5 de marzo de 1980".
 *
 * Reglas (sólo si el campo tiene valor):
 *   - Debe ser una fecha real (no 31/02).
 *   - El año debe venir con 4 dígitos: "02/03/00" es ambiguo y se pide corregir.
 *
 * El JSON Cotización sigue enviando las fechas en ISO 8601 (guía de integración); el formato
 * dd/mm/aaaa es sólo para la pantalla y para lo que se guarda al corregir.
 *
 *   ValidadorFecha::formatear('2000-03-02 00:00:00') → '02/03/2000'
 *   ValidadorFecha::error('02/03/00')                → 'Año con 2 dígitos: escriba la fecha como dd/mm/aaaa (ej. 02/03/2000).'
 */
final class ValidadorFecha
{
    /** Formato de pantalla. */
    public const FORMATO = 'd/m/Y';

    private const MESES = ['enero' => 1, 'febrero' => 2, 'marzo' => 3, 'abril' => 4, 'mayo' => 5, 'junio' => 6, 'julio' => 7,
        'agosto' => 8, 'septiembre' => 9, 'setiembre' => 9, 'octubre' => 10, 'noviembre' => 11, 'diciembre' => 12];

    /** true si el nombre del campo corresponde a una fecha. */
    public static function esCampoFecha(?string $key): bool
    {
        $titulo = Texto::normalizar(FormCatalogResolver::ultimaParte($key));

        return $titulo !== '' && (bool) preg_match('/\b(fecha|nacimiento|fec nac|f nac)\b/', $titulo);
    }

    /** true si es una fecha de nacimiento (titular, dependientes, beneficiarios): obligatoria para el JSON. */
    public static function esFechaNacimiento(?string $key): bool
    {
        $titulo = Texto::normalizar(FormCatalogResolver::ultimaParte($key));

        return (bool) preg_match('/\b(nacimiento|nac)\b/', $titulo);
    }

    /**
     * Separa la fecha escrita en [día, mes, año, dígitos del año]. null si no es una fecha
     * con un formato reconocible (no valida que exista).
     *
     * @return array{0:int, 1:int, 2:int, 3:int}|null
     */
    public static function partes(?string $valor): ?array
    {
        $v = Texto::normalizar($valor);
        if ($v === '') {
            return null;
        }
        // Hora en 00:00 que agregan algunos campos ("2000-03-02 00:00:00").
        $v = preg_replace('/ 0{1,2} 0{1,2}(?: 0{1,2})?$/', '', $v) ?? $v;

        if (preg_match('/^(\d{4}) (\d{1,2}) (\d{1,2})$/', $v, $m)) {
            return [(int) $m[3], (int) $m[2], (int) $m[1], 4];
        }
        if (preg_match('/^(\d{1,2}) (\d{1,2}) (\d{2}|\d{4})$/', $v, $m)) {
            return [(int) $m[1], (int) $m[2], (int) $m[3], strlen($m[3])];
        }
        if (preg_match('/^(\d{1,2}) (?:de )?([a-z]+) (?:de |del )?(\d{2}|\d{4})$/', $v, $m) && isset(self::MESES[$m[2]])) {
            return [(int) $m[1], self::MESES[$m[2]], (int) $m[3], strlen($m[3])];
        }
        // Fecha pegada: "02032000" (ddmmaaaa).
        if (preg_match('/^(\d{2})(\d{2})(\d{4})$/', $v, $m)) {
            return [(int) $m[1], (int) $m[2], (int) $m[3], 4];
        }

        return null;
    }

    /** Fecha con año de 4 dígitos y válida → Carbon; null en cualquier otro caso. */
    public static function aFecha(?string $valor): ?CarbonImmutable
    {
        $p = self::partes($valor);
        if ($p === null || $p[3] !== 4 || ! checkdate($p[1], $p[0], $p[2])) {
            return null;
        }
        try {
            return CarbonImmutable::create($p[2], $p[1], $p[0], 0, 0, 0);
        } catch (Throwable) {
            return null;
        }
    }

    /** Valor en dd/mm/aaaa si es una fecha válida con año de 4 dígitos; si no, el valor sin cambios. */
    public static function formatear(?string $valor): string
    {
        $fecha = self::aFecha($valor);

        return $fecha ? $fecha->format(self::FORMATO) : trim((string) $valor);
    }

    /** true si los dos valores son la misma fecha (aunque estén escritos distinto). */
    public static function mismaFecha(?string $a, ?string $b): bool
    {
        $fa = self::aFecha($a);
        $fb = self::aFecha($b);

        return $fa !== null && $fb !== null && $fa->equalTo($fb);
    }

    /** Mensaje de error del valor, o null si es una fecha correcta (o está vacío). */
    public static function error(?string $valor): ?string
    {
        $texto = trim((string) $valor);
        if ($texto === '' || $texto === '[Firma]') {
            return null;
        }
        $p = self::partes($texto);
        if ($p === null) {
            return 'Fecha con formato no reconocido: use dd/mm/aaaa (ej. 02/03/2000).';
        }
        if ($p[3] !== 4) {
            $dm = sprintf('%02d/%02d/', $p[0], $p[1]);

            return 'Año con 2 dígitos: escriba el año completo (dd/mm/aaaa), por ejemplo '.$dm.'19'.sprintf('%02d', $p[2]).' o '.$dm.'20'.sprintf('%02d', $p[2]).'.';
        }
        if (! checkdate($p[1], $p[0], $p[2])) {
            return 'La fecha '.sprintf('%02d/%02d/%04d', $p[0], $p[1], $p[2]).' no existe.';
        }
        if ($p[2] < 1900) {
            return 'Año fuera de rango: revise la fecha.';
        }

        return null;
    }

    public static function errorCampo(?string $key, ?string $valor): ?string
    {
        return self::esCampoFecha($key) ? self::error($valor) : null;
    }

    /**
     * Errores de fecha de una lista de campos ([['key' => ..., 'value' => ...], ...]).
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
}
