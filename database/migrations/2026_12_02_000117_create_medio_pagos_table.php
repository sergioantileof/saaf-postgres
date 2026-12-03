<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `medio_pagos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('medio_pagos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 100);
            $table->enum('tipo_proceso', ['a', 'm', 'd'])->comment('a = automático ; m = manual ; d = demanda');
            $table->string('imagen', 50)->nullable();
            $table->integer('cobros', false, true)->default(1)->comment('Se define un número, por defecto el 1 como cobro único, 2 o más para reintentos');
            $table->enum('flujo_pago', ['0', '1'])->nullable()->default('0');
            $table->enum('flujo_inscripcion', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('estado_id', false, true);
            $table->index(['estado_id'], 'medio_pagos_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medio_pagos');
    }
};
