<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `columna_informe_hojas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('columna_informe_hojas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('columna_informe_id', false, true);
            $table->integer('posicion', false, true)->default(1);
            $table->string('titulo', 30);
            $table->integer('fila_inicio')->default(1);
            $table->string('relleno_celda', 250)->nullable();
            $table->string('logo', 255)->nullable();
            $table->enum('union', ['0', '1'])->nullable()->default('0');
            $table->string('union_variables', 200)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['columna_informe_id'], 'columna_informe_hojas_columna_informe_id_foreign');
            $table->index(['estado_id'], 'columna_informe_hojas_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_columna_informe_hojas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('columna_informe_hojas');
    }
};
