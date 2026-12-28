<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Reintentos y trazabilidad de los envíos a la API Emisión Póliza (puntos 4.1 y 4.2).
 *
 *   intento              número de intento dentro de la secuencia de reintentos automáticos (1 = el primero)
 *   max_intentos         intentos totales permitidos en esa secuencia (1 + api.reintentos)
 *   proximo_reintento_at cuándo se hará el siguiente reintento automático (null = ninguno programado)
 *   tipo_error           timeout | dns | conexion | ssl | validacion (4xx) | servidor (5xx) | configuracion | datos | interno
 *   detalle_errores      lista JSON de los errores que informó la API en el cuerpo de la respuesta
 *
 * Compatible con MySQL y PostgreSQL. Idempotente: sólo agrega las columnas que faltan.
 */
return new class extends Migration
{
    private const TABLA = 'form_cotizacion_envios';

    public function up(): void
    {
        if (! Schema::hasTable(self::TABLA)) {
            Log::warning('Migración trazabilidad envíos: no existe la tabla '.self::TABLA.'; ejecute primero su migración de creación.');

            return;
        }

        Schema::table(self::TABLA, function (Blueprint $table) {
            if (! Schema::hasColumn(self::TABLA, 'intento')) {
                $table->unsignedSmallInteger('intento')->default(1)->after('estado');
            }
            if (! Schema::hasColumn(self::TABLA, 'max_intentos')) {
                $table->unsignedSmallInteger('max_intentos')->nullable()->after('intento');
            }
            if (! Schema::hasColumn(self::TABLA, 'proximo_reintento_at')) {
                $table->timestamp('proximo_reintento_at')->nullable()->after('max_intentos');
            }
            if (! Schema::hasColumn(self::TABLA, 'tipo_error')) {
                $table->string('tipo_error', 20)->nullable()->after('http_status');
            }
            if (! Schema::hasColumn(self::TABLA, 'detalle_errores')) {
                $table->text('detalle_errores')->nullable()->after('mensaje');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable(self::TABLA)) {
            return;
        }

        Schema::table(self::TABLA, function (Blueprint $table) {
            foreach (['intento', 'max_intentos', 'proximo_reintento_at', 'tipo_error', 'detalle_errores'] as $columna) {
                if (Schema::hasColumn(self::TABLA, $columna)) {
                    $table->dropColumn($columna);
                }
            }
        });
    }
};
