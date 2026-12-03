<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `columna_informe_filtros` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('columna_informe_filtros', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('columna_informe_id', false, true)->nullable();
            $table->bigInteger('rendicion_recaudador_id', false, true)->nullable();
            $table->bigInteger('columna_id', false, true);
            $table->string('titulo', 30);
            $table->enum('operador', ['=', '>=', '<=', '>', '<', 'in', 'like'])->default('=');
            $table->string('valor', 35)->nullable();
            $table->enum('tipo', ['date', 'text', 'number', 'time', 'email', 'select', 'select-multiple'])->default('text');
            $table->enum('requerido', ['0', '1'])->default('1');
            $table->enum('accion', ['suma', 'contar', 'promedio'])->nullable();
            $table->string('tipo_filtro', 15)->nullable()->default('informe');
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['columna_id'], 'columna_informe_filtros_columna_id_foreign');
            $table->index(['columna_informe_id'], 'columna_informe_filtros_columna_informe_id_foreign');
            $table->index(['estado_id'], 'columna_informe_filtros_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_columna_informe_filtros_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('columna_informe_filtros');
    }
};
