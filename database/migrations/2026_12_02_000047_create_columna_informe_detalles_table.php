<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `columna_informe_detalles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('columna_informe_detalles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('columna_id', false, true);
            $table->bigInteger('columnainforme_id', false, true);
            $table->string('tipo', 20);
            $table->string('titulo', 30);
            $table->boolean('accion')->default(0);
            $table->enum('accion_nombre', ['suma', 'contar', 'promedio'])->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cobro_id'], 'columna_informe_detalles_cobro_id_foreign');
            $table->index(['columna_id'], 'columna_informe_detalles_columna_id_foreign');
            $table->index(['columnainforme_id'], 'columna_informe_detalles_columnainforme_id_foreign');
            $table->index(['empresa_id'], 'idx_columna_informe_detalles_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('columna_informe_detalles');
    }
};
