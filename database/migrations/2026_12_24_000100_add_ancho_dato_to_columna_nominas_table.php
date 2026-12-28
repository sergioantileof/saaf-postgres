<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega a columna_nominas el campo ancho_dato: cantidad de caracteres que se reciben o
 * exportan para la columna en los procesos que usan esta tabla (definición de los campos
 * de las tablas deudas y rendiciones).
 *
 * - Entero, admite NULL y no tiene valor por defecto: las filas existentes quedan en NULL.
 * - after() sólo aplica en MySQL; en PostgreSQL la columna se agrega al final.
 * - Se puede ejecutar de nuevo sin error si la columna ya existe.
 */
return new class extends Migration
{
    public function up(): void
    {
        try {
            if (Schema::hasColumn('columna_nominas', 'ancho_dato')) {
                return;
            }

            Schema::table('columna_nominas', function (Blueprint $table) {
                $table->integer('ancho_dato')
                    ->nullable()
                    ->after('ancho')
                    ->comment('Cantidad de caracteres que se reciben o exportan para la columna (deudas / rendiciones)');
            });
        } catch (Throwable $e) {
            Log::error('Migración ancho_dato (columna_nominas): '.$e->getMessage());

            throw $e; // la migración debe fallar para que quede pendiente y se pueda revisar
        }
    }

    public function down(): void
    {
        try {
            if (Schema::hasColumn('columna_nominas', 'ancho_dato')) {
                Schema::table('columna_nominas', function (Blueprint $table) {
                    $table->dropColumn('ancho_dato');
                });
            }
        } catch (Throwable $e) {
            Log::error('Rollback ancho_dato (columna_nominas): '.$e->getMessage());

            throw $e;
        }
    }
};
