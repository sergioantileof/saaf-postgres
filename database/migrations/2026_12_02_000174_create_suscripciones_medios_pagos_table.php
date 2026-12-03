<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `suscripciones_medios_pagos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('suscripciones_medios_pagos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->integer('periodicidad', false, true)->comment('1 = mensual ; 3 = trimestral; 6 = semestral ; 12 = anual');
            $table->enum('moneda', ['uf', 'clp', 'usd'])->nullable()->default('clp');
            $table->double('monto');
            $table->integer('dia_cobro')->nullable()->default(1);
            $table->date('fecha_inicio')->nullable();
            $table->bigInteger('producto_plan_id', false, true);
            $table->bigInteger('medio_pago_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->index(['producto_plan_id'], 'suscripciones_medios_pagos_producto_plan_id_foreign');
            $table->index(['medio_pago_id'], 'suscripciones_medios_pagos_medio_pago_id_foreign');
            $table->index(['user_id'], 'suscripciones_medios_pagos_user_id_foreign');
            $table->index(['empresa_id'], 'suscripciones_medios_pagos_empresa_id_foreign');
            $table->index(['estado_id'], 'suscripciones_medios_pagos_estado_id_foreign');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `suscripciones_medios_pagos` MODIFY `monto` double(20,2) NOT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones_medios_pagos');
    }
};
