<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `rendicion_recaudadores` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('rendicion_recaudadores', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('recaudador_id', false, true);
            $table->bigInteger('disco_id', false, true);
            $table->enum('formato', ['excel', 'txt', 'csv']);
            $table->enum('delimitador', ['punto coma', 'coma', 'ancho fijo', 'sin delimitador']);
            $table->integer('fila_inicio')->default(0);
            $table->enum('union', ['rut', 'cuenta']);
            $table->string('titulo', 100)->nullable();
            $table->string('archivo', 150)->nullable();
            $table->enum('validacion', ['archivo', 'inicio'])->nullable()->default('archivo');
            $table->string('observacion', 255)->nullable();
            $table->string('key_agenda_proceso', 40)->nullable();
            $table->enum('genera_rendicion', ['manual', 'automática'])->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['recaudador_id'], 'rendicion_recaudadores_recaudador_id_foreign');
            $table->index(['disco_id'], 'rendicion_recaudadores_disco_id_foreign');
            $table->index(['estado_id'], 'rendicion_recaudadores_estado_id_foreign');
            $table->index(['user_id'], 'rendicion_recaudadores_user_id_foreign');
            $table->index(['cobro_id'], 'rendicion_recaudadores_cobro_id_foreign');
            $table->index(['empresa_id'], 'idx_rendicion_recaudadores_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendicion_recaudadores');
    }
};
