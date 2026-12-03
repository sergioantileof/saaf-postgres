<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `requerimiento_subcategorias` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('requerimiento_subcategorias', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 255)->nullable();
            $table->enum('sla_tipo', ['días', 'horas'])->default('días');
            $table->integer('sla_valor')->default(5);
            $table->string('boton', 25)->nullable()->default('success');
            $table->text('palabras_claves')->nullable();
            $table->enum('exportable', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('requerimiento_categoria_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'requerimiento_subcategorias_estado_id_foreign');
            $table->index(['requerimiento_categoria_id'], 'requerimiento_subcategorias_requerimiento_categoria_id_foreign');
            $table->index(['empresa_id'], 'idx_requerimiento_subcategorias_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requerimiento_subcategorias');
    }
};
