<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `comprobante_encabezados` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('comprobante_encabezados', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->tinyInteger('activo', false, true)->default(1);
            $table->date('fecha');
            $table->bigInteger('total_comprobante')->nullable();
            $table->bigInteger('total_debito')->nullable();
            $table->bigInteger('total_credito')->nullable();
            $table->bigInteger('total_diferencia')->nullable();
            $table->bigInteger('rut_pagador');
            $table->string('dv_pagador', 1)->nullable();
            $table->string('nombre_pagador', 250)->nullable();
            $table->string('medio_pago', 30)->default('genérico');
            $table->string('clasificacion', 20)->default('manual');
            $table->bigInteger('caja_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->index(['caja_id'], 'comprobante_encabezados_caja_id_foreign');
            $table->index(['user_id'], 'comprobante_encabezados_user_id_foreign');
            $table->index(['empresa_id'], 'comprobante_encabezados_empresa_id_foreign');
            $table->index(['estado_id'], 'comprobante_encabezados_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobante_encabezados');
    }
};
