<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `grafico_columnas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('grafico_columnas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('modulo', 20);
            $table->bigInteger('grafico_id', false, true)->nullable();
            $table->bigInteger('columna_id', false, true)->nullable();
            $table->string('titulo', 45);
            $table->integer('indice')->nullable();
            $table->enum('categoria', ['atributo', 'SUM([atributo])', 'COUNT([atributo])', 'AVG([atributo])']);
            $table->bigInteger('estado_id', false, true)->default(1)->comment('1=activo ; 2=inactivo');
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['grafico_id'], 'grafico_columnas_grafico_id_foreign');
            $table->index(['columna_id'], 'grafico_columnas_columna_id_foreign');
            $table->index(['empresa_id'], 'idx_grafico_columnas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grafico_columnas');
    }
};
