<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `recaudadores` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('recaudadores', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->integer('rut');
            $table->string('dv', 1);
            $table->string('razon_social', 150);
            $table->enum('tamano', ['pequeña', 'mediana', 'grande'])->nullable();
            $table->string('region', 80)->nullable();
            $table->string('ciudad', 80)->nullable();
            $table->string('comuna', 80)->nullable();
            $table->string('calle', 250)->nullable();
            $table->string('numero', 20)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->string('codigo', 25)->nullable();
            $table->string('codigo_agrupador', 25)->nullable();
            $table->string('categoria', 25)->nullable();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'recaudadores_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_recaudadores_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recaudadores');
    }
};
