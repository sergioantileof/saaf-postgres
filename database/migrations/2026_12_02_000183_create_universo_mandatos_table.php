<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `universo_mandatos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('universo_mandatos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->enum('categoria', ['transbank', 'bancario']);
            $table->char('banco_concentrador', 3);
            $table->char('banco_debitador', 3)->nullable();
            $table->char('tipo', 3);
            $table->integer('convenio');
            $table->string('identificador', 50);
            $table->string('cuenta', 80)->nullable();
            $table->date('fecha_expira')->nullable();
            $table->char('codigo_comision', 2)->nullable();
            $table->integer('tipo_accion')->nullable();
            $table->char('estado', 3);
            $table->timestamp('fecha_activacion')->nullable();
            $table->string('estado_proceso', 15)->nullable();
            $table->string('novedades', 80)->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['identificador'], 'universo_mandatos_identificador_foreign');
            $table->index(['categoria', 'convenio', 'identificador'], 'universo_mandatos_categoria_convenio_identificador_foreign');
            $table->index(['empresa_id'], 'idx_universo_mandatos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('universo_mandatos');
    }
};
