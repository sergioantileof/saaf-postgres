<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `graficos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('graficos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 60);
            $table->enum('tipo', ['line', 'pie', 'bar']);
            $table->string('colores', 100)->nullable();
            $table->integer('alto');
            $table->integer('espacio');
            $table->string('tituloX', 30)->nullable();
            $table->string('tituloY', 30)->nullable();
            $table->integer('limite_registros')->nullable()->default(30);
            $table->bigInteger('columnable_id', false, true);
            $table->string('columnable_type', 40);
            $table->bigInteger('estado_id', false, true)->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'graficos_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_graficos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('graficos');
    }
};
