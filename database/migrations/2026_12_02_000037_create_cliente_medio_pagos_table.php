<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cliente_medio_pagos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cliente_medio_pagos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cliente_id', false, true);
            $table->bigInteger('medio_pago_id', false, true);
            $table->string('identificador', 100)->nullable();
            $table->integer('dia_cobro')->nullable()->comment('del 1 al 28');
            $table->enum('moneda', ['CLP', 'USD', 'EUR', 'UF'])->default('CLP');
            $table->double('monto');
            $table->enum('secuencia', ['1', '2', '3', '4', '5', '6'])->nullable()->comment('orden de prioridad para el cobro');
            $table->string('comentario', 255)->nullable()->comment('comentario libre por el usuario');
            $table->bigInteger('folio')->nullable();
            $table->bigInteger('pagable_id', false, true);
            $table->string('pagable_type', 100);
            $table->text('link')->nullable();
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cliente_id'], 'cliente_medio_pagos_cliente_id_foreign');
            $table->index(['medio_pago_id'], 'cliente_medio_pagos_medio_pago_id_foreign');
            $table->index(['user_id'], 'cliente_medio_pagos_user_id_foreign');
            $table->index(['estado_id'], 'cliente_medio_pagos_estado_id_foreign');
            $table->index(['pagable_id'], 'cliente_medio_pagos_pagable_id_foreign');
            $table->index(['empresa_id'], 'idx_cliente_medio_pagos_empresa_id');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `cliente_medio_pagos` MODIFY `monto` double(20,4) NOT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_medio_pagos');
    }
};
