<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Fragmentos de SQL compatibles con MySQL 8 y PostgreSQL.
 *
 * La plataforma corre sobre MySQL (producción) y PostgreSQL. Funciones como
 * DATE_FORMAT/DATEDIFF/IF() sólo existen en MySQL y TO_CHAR/"::numeric" sólo en
 * PostgreSQL. Esta clase devuelve la expresión correcta según el motor ACTIVO.
 *
 * Importante: el motor se obtiene de la conexión (DB::getDriverName()), no de
 * env('DB_CONNECTION'): con "php artisan config:cache" env() devuelve null fuera
 * de los archivos de config y el código tomaba siempre la rama equivocada.
 *
 * Las expresiones que reciben estos métodos ($expr) deben ser nombres de columna o
 * expresiones escritas en el código, NUNCA texto ingresado por el usuario.
 */
class SqlCompat
{
    private static ?string $driver = null;

    /** Motor de la conexión por defecto: 'mysql', 'pgsql', 'sqlite', ... */
    public static function driver(): string
    {
        if (self::$driver === null) {
            try {
                self::$driver = DB::connection()->getDriverName();
            } catch (\Throwable $e) {
                // Sin conexión disponible (p. ej. al compilar vistas): usar la configuración.
                Log::warning('SqlCompat: no se pudo leer el motor de BD: '.$e->getMessage());
                self::$driver = (string) config('database.connections.'.config('database.default').'.driver', 'mysql');
            }
        }

        return self::$driver;
    }

    public static function esMysql(): bool
    {
        return in_array(self::driver(), ['mysql', 'mariadb'], true);
    }

    public static function esPostgres(): bool
    {
        return self::driver() === 'pgsql';
    }

    /** Parte fecha de un datetime. DATE(x) funciona en ambos motores. */
    public static function fecha(string $expr): string
    {
        return "DATE({$expr})";
    }

    /** Fecha actual del servidor de BD. */
    public static function hoy(): string
    {
        return 'CURRENT_DATE';
    }

    /** Días entre dos fechas (hasta - desde), entero. */
    public static function diasEntre(string $hasta, string $desde): string
    {
        return self::esPostgres()
            ? "(DATE({$hasta}) - DATE({$desde}))"
            : "DATEDIFF({$hasta}, {$desde})";
    }

    /** Años completos entre dos fechas (como TIMESTAMPDIFF(YEAR, desde, hasta)). */
    public static function aniosEntre(string $desde, string $hasta): string
    {
        return self::esPostgres()
            ? "CAST(DATE_PART('year', AGE({$hasta}, {$desde})) AS INTEGER)"
            : "TIMESTAMPDIFF(YEAR, {$desde}, {$hasta})";
    }

    /**
     * Fecha como texto. El formato se escribe al estilo PostgreSQL
     * (YYYY, MM, DD, HH24, MI, SS) y se traduce para MySQL.
     */
    public static function formatoFecha(string $expr, string $formato): string
    {
        if (self::esPostgres()) {
            return "TO_CHAR({$expr}, '".str_replace("'", "''", $formato)."')";
        }

        $mysql = strtr($formato, [
            'YYYY' => '%Y', 'HH24' => '%H', 'HH12' => '%h', 'MM' => '%m', 'DD' => '%d',
            'MI' => '%i', 'SS' => '%s', 'YY' => '%y',
        ]);

        return "DATE_FORMAT({$expr}, '".str_replace("'", "''", $mysql)."')";
    }

    /** Conversión a número decimal (reemplaza "x::numeric" y "CAST(x AS NUMERIC)"). */
    public static function decimal(string $expr, int $escala = 4, int $precision = 30): string
    {
        return "CAST({$expr} AS DECIMAL({$precision},{$escala}))";
    }

    /** Conversión a texto (reemplaza "x::text"). */
    public static function texto(string $expr): string
    {
        return self::esPostgres() ? "CAST({$expr} AS TEXT)" : "CAST({$expr} AS CHAR)";
    }

    /** Número entero con separador de miles "." (formato chileno), como texto. */
    public static function numeroMiles(string $expr): string
    {
        return self::esPostgres()
            ? "REPLACE(TO_CHAR({$expr}, 'FM999,999,999,999'), ',', '.')"
            : "FORMAT({$expr}, 0, 'es_CL')";
    }

    /** Condicional portable: reemplaza IF(cond, a, b) de MySQL. */
    public static function si(string $condicion, string $siVerdadero, string $siFalso): string
    {
        return "(CASE WHEN {$condicion} THEN {$siVerdadero} ELSE {$siFalso} END)";
    }

    /** Columnas de una tabla: reemplaza "SHOW COLUMNS FROM tabla". */
    public static function columnas(string $tabla): array
    {
        return Schema::getColumnListing($tabla);
    }
}
