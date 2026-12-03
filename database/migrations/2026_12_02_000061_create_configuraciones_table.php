<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `configuraciones` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('configuraciones', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('grupo', 100);
            $table->string('subgrupo', 30);
            $table->enum('tipo_dato', ['text', 'number', 'array', 'date', 'boolean', 'textArray', 'keyArray']);
            $table->string('titulo', 60);
            $table->string('atributo', 30);
            $table->string('valor', 255)->nullable();
            $table->string('valor_posible', 255)->nullable();
            $table->bigInteger('proceso_id', false, true)->nullable();
            $table->bigInteger('cobro_id', false, true)->nullable();
            $table->bigInteger('nomina_id', false, true)->nullable();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['proceso_id'], 'configuraciones_proceso_id_foreign');
            $table->index(['cobro_id'], 'configuraciones_cobro_id_foreign');
            $table->index(['empresa_id'], 'idx_configuraciones_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
