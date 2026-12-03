<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `auxiliares` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('auxiliares', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->enum('grupo', ['entrada', 'salida', 'respuesta', 'reporte', 'grafico', 'todo'])->nullable();
            $table->string('titulo', 60)->nullable();
            $table->string('key', 60)->nullable();
            $table->string('valor_1', 60)->nullable();
            $table->string('valor_2', 60)->nullable();
            $table->string('valor_3', 60)->nullable();
            $table->string('valor_4', 60)->nullable();
            $table->bigInteger('auxiliaresable_id', false, true)->nullable();
            $table->string('auxiliaresable_type', 150)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'auxiliares_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_auxiliares_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auxiliares');
    }
};
