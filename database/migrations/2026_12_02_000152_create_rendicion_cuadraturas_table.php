<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `rendicion_cuadraturas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('rendicion_cuadraturas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }

            $table->id();
            $table->bigInteger('deuda_id', false, true);
            $table->bigInteger('rendicion_id', false, true);
            $table->bigInteger('rendicion_encabezado_id', false, true);
            $table->bigInteger('rendicion_recaudador_id', false, true);
            $table->date('periodo')->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['deuda_id'], 'rendicion_cuadraturas_deuda_id_foreign');
            $table->index(['rendicion_id'], 'rendicion_cuadraturas_rendicion_id_foreign');
            $table->index(['rendicion_encabezado_id'], 'rendicion_cuadraturas_rendicion_encabezado_id_foreign');
            $table->index(['rendicion_recaudador_id'], 'rendicion_cuadraturas_rendicion_recaudador_id_foreign');
            $table->index(['empresa_id'], 'idx_rendicion_cuadraturas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendicion_cuadraturas');
    }
};
