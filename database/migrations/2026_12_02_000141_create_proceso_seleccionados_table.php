<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `proceso_seleccionados` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('proceso_seleccionados', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('modulo', 20);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('proceso_id', false, true);
            $table->integer('indice');
            $table->string('titulo', 80);
            $table->bigInteger('procesable_id', false, true);
            $table->string('procesable_type', 30);
            $table->bigInteger('estado_id', false, true)->default(1)->comment('1=activo ; 2=anulado');
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cobro_id'], 'proceso_seleccionados_cobro_id_foreign');
            $table->index(['proceso_id'], 'proceso_seleccionados_proceso_id_foreign');
            $table->index(['estado_id'], 'proceso_seleccionados_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_proceso_seleccionados_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proceso_seleccionados');
    }
};
