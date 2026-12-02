<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

/**
 * Validación de nombres de columna que se insertan en SQL dinámico.
 *
 * Los valores con bindings (?) los escapa la base de datos, pero un NOMBRE de columna
 * no se puede enviar como binding: si llega desde la URL, un formulario o una tabla
 * de configuración y se concatena en DB::raw(), permite inyección SQL.
 * Esta clase acepta sólo identificadores simples que existen en la tabla indicada
 * (o que están en una lista explícita) y lanza InvalidArgumentException si no.
 */
class SqlSeguro
{
    /** @var array<string, array<int, string>> columnas por tabla (caché por solicitud) */
    private static array $columnas = [];

    /**
     * Devuelve $columna si es un identificador válido que existe en $tabla.
     */
    public static function columna(string $tabla, ?string $columna): string
    {
        $columna = trim((string) $columna);

        if (! self::esIdentificador($columna)) {
            throw new InvalidArgumentException("Nombre de columna no válido para {$tabla}.");
        }

        self::$columnas[$tabla] ??= array_map('strtolower', Schema::getColumnListing($tabla));

        if (! in_array(strtolower($columna), self::$columnas[$tabla], true)) {
            throw new InvalidArgumentException("La columna '{$columna}' no existe en {$tabla}.");
        }

        return $columna;
    }

    /**
     * Igual que columna() pero permite null/vacío (devuelve null).
     */
    public static function columnaOpcional(string $tabla, ?string $columna): ?string
    {
        return ($columna === null || trim($columna) === '') ? null : self::columna($tabla, $columna);
    }

    /**
     * Devuelve $valor sólo si está en la lista permitida.
     *
     * @param array<int, string> $permitidas
     */
    public static function permitida(?string $valor, array $permitidas): string
    {
        if ($valor === null || ! in_array($valor, $permitidas, true)) {
            throw new InvalidArgumentException('Valor no permitido: se esperaba uno de '.implode(', ', $permitidas).'.');
        }

        return $valor;
    }

    public static function esIdentificador(string $nombre): bool
    {
        return (bool) preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/', $nombre);
    }
}
