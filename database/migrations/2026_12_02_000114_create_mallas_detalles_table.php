<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `mallas_detalles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('mallas_detalles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }

            $table->id();
            $table->integer('secuencia');
            $table->char('periodicidad', 1);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('malla_proceso_id', false, true);
            $table->bigInteger('malla_encabezado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'mallas_detalles_estado_id_foreign');
            $table->index(['malla_proceso_id'], 'mallas_detalles_malla_proceso_id_foreign');
            $table->index(['malla_encabezado_id'], 'mallas_detalles_malla_encabezado_id_foreign');
            $table->index(['empresa_id'], 'idx_mallas_detalles_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mallas_detalles');
    }
};
