<?php

namespace App\Services\FormReader;

use App\Support\FormReader\Rut;
use Illuminate\Contracts\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Str;

/**
 * Reglas para encontrar el RUT y la póliza dentro de los campos transcritos.
 *
 * Compatible con MySQL 8 y Postgres: NO usa funciones propias de un motor
 * (ILIKE, regexp_replace, índices por expresión). En su lugar, cada campo guarda
 * dos columnas calculadas en PHP al momento de grabarse:
 *
 *  - key_type     : 'rut' | 'poliza' | null  (según el título del campo)
 *  - search_value : valor normalizado, sin puntos, guiones ni espacios, en mayúsculas
 *                   ("15.482.317-k" => "15482317K", "POL-2026-00871" => "POL202600871")
 *
 * Con un índice (key_type, search_value) la búsqueda es:
 *  - RUT    : key_type = 'rut'    AND search_value LIKE '15482317%'   (usa el índice en ambos motores)
 *  - Póliza : key_type = 'poliza' AND search_value LIKE '%00871%'     (filtra por key_type con el índice)
 *
 * Si cambia los patrones de config('form_reader.search.*_keys'), recalcule las columnas con:
 *     php artisan form-reader:reindex-search
 */
class FormFieldMatcher
{
    /** Largo de la columna search_value (191 = seguro para índices utf8mb4 en MySQL). */
    public const SEARCH_VALUE_LENGTH = 191;

    public const TYPE_RUT = 'rut';
    public const TYPE_POLIZA = 'poliza';

    /** Valores por defecto si config/form_reader.php no tiene la sección "search". */
    public const DEFAULTS = [
        'rut_keys'          => ['%rut%', '%r.u.t%', '%r. u. t%'],
        'poliza_keys'       => ['%poliza%', '%póliza%', '%pól.%', '%pol.%'],
        'match_any_key'     => false,
        'min_rut_length'    => 6,
        'min_poliza_length' => 3,
        'statuses'          => ['transcrito', 'requiere_revision', 'en_revision', 'revisado'],
    ];

    /**
     * Configuración de búsqueda con valores por defecto.
     * Evita errores si la sección "search" no existe (archivo de config antiguo o en caché).
     */
    public static function config(?string $key = null): mixed
    {
        $cfg = array_merge(self::DEFAULTS, (array) config('form_reader.search', []));

        return $key === null ? $cfg : ($cfg[$key] ?? null);
    }

    /* ---------------------------------------------------------------- */
    /* Normalización                                                     */
    /* ---------------------------------------------------------------- */

    public function normalizeRut(?string $rut): string
    {
        return Rut::normalize($rut);
    }

    /**
     * Letras y números en mayúsculas, sin tildes ("Póliza N° 12-A" => "POLIZAN12A").
     * Se usa para pólizas y para el valor normalizado de cualquier otro campo.
     */
    public function normalizePoliza(?string $poliza): string
    {
        return strtoupper(preg_replace('/[^0-9A-Za-z]/', '', Str::ascii((string) $poliza)) ?? '');
    }

    /**
     * Tipo de campo según su título: 'rut', 'poliza' o null.
     * Si un título calza con ambos (raro), se prioriza RUT.
     */
    public function keyType(string $key): ?string
    {
        return match (true) {
            $this->keyMatchesPatterns($key, $this->rutKeys())    => self::TYPE_RUT,
            $this->keyMatchesPatterns($key, $this->polizaKeys()) => self::TYPE_POLIZA,
            default                                              => null,
        };
    }

    /**
     * Columnas de búsqueda que se guardan junto a cada campo (form_fields.key_type / search_value).
     *
     * @return array{key_type: ?string, search_value: ?string}
     */
    public function searchColumns(string $key, ?string $value): array
    {
        $type = $this->keyType($key);

        // El RUT se normaliza a dígitos + K; el resto a letras y números.
        $normalized = $type === self::TYPE_RUT ? Rut::normalize($value) : $this->normalizePoliza($value);

        return [
            'key_type'     => $type,
            'search_value' => $normalized === '' ? null : substr($normalized, 0, self::SEARCH_VALUE_LENGTH),
        ];
    }

    /* ---------------------------------------------------------------- */
    /* Condiciones SQL (sobre una consulta de form_fields)               */
    /* Sólo usan WHERE = / IN / LIKE: funcionan igual en MySQL y Postgres. */
    /* ---------------------------------------------------------------- */

    /**
     * Campo de RUT cuyo valor comienza con el RUT buscado.
     * Comparar por prefijo permite buscar con o sin dígito verificador.
     */
    public function whereRut(QueryBuilder $fields, string $rutNormalized): void
    {
        if (! self::config('match_any_key')) {
            $fields->where('key_type', self::TYPE_RUT);
        }
        $fields->where('search_value', 'like', $this->escapeLike($rutNormalized).'%');
    }

    /** Campo de póliza cuyo valor contiene el número buscado. */
    public function wherePoliza(QueryBuilder $fields, string $polizaNormalized): void
    {
        if (! self::config('match_any_key')) {
            $fields->where('key_type', self::TYPE_POLIZA);
        }
        $fields->where('search_value', 'like', '%'.$this->escapeLike($polizaNormalized).'%');
    }

    /** Campos de RUT o póliza (para mostrarlos en los resultados). */
    public function whereRutOrPolizaKey(QueryBuilder $fields): void
    {
        $fields->whereIn('key_type', [self::TYPE_RUT, self::TYPE_POLIZA]);
    }

    /* ---------------------------------------------------------------- */
    /* Comparación en PHP (para resaltar coincidencias en pantalla)      */
    /* ---------------------------------------------------------------- */

    public function isRutKey(string $key): bool
    {
        return self::config('match_any_key') || $this->keyMatchesPatterns($key, $this->rutKeys());
    }

    public function isPolizaKey(string $key): bool
    {
        return self::config('match_any_key') || $this->keyMatchesPatterns($key, $this->polizaKeys());
    }

    /** ¿El campo coincide con alguno de los criterios buscados? */
    public function fieldMatches(string $key, ?string $value, string $rutNormalized, string $polizaNormalized): bool
    {
        if ($rutNormalized !== '' && $this->isRutKey($key)
            && str_starts_with(Rut::normalize($value), $rutNormalized)) {
            return true;
        }

        return $polizaNormalized !== '' && $this->isPolizaKey($key)
            && str_contains($this->normalizePoliza($value), $polizaNormalized);
    }

    /* ---------------------------------------------------------------- */

    private function rutKeys(): array
    {
        return (array) self::config('rut_keys');
    }

    private function polizaKeys(): array
    {
        return (array) self::config('poliza_keys');
    }

    /**
     * Compara el título del campo con patrones estilo LIKE (% = cualquier texto),
     * sin distinguir mayúsculas/minúsculas. Se hace en PHP para no depender del motor.
     */
    private function keyMatchesPatterns(string $key, array $patterns): bool
    {
        $key = mb_strtolower(trim($key));

        foreach ($patterns as $pattern) {
            $regex = '/^'.str_replace('%', '.*', preg_quote(mb_strtolower($pattern), '/')).'$/us';
            if (preg_match($regex, $key)) {
                return true;
            }
        }

        return false;
    }

    /** Escapa comodines de LIKE (el carácter de escape por defecto es "\" en MySQL y Postgres). */
    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $value);
    }
}
