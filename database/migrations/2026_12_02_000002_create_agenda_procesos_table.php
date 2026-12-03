<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `agenda_procesos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('agenda_procesos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('proceso', 45);
            $table->enum('accion', ['ejecutar', 'validar'])->default('ejecutar');
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('subnomina_id', false, true)->nullable();
            $table->date('fecha')->nullable();
            $table->time('hora')->nullable();
            $table->string('archivo', 200)->nullable();
            $table->date('periodo');
            $table->date('fecha_entrega')->nullable();
            $table->string('parametro1', 50)->nullable();
            $table->string('parametro2', 50)->nullable();
            $table->string('parametro3', 50)->nullable();
            $table->bigInteger('user_asigna_id', false, true)->nullable();
            $table->text('observacion')->nullable();
            $table->text('matriz')->nullable();
            $table->string('salida', 15)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->index(['empresa_id'], 'agenda_procesos_empresa_id_foreign');
            $table->index(['cobro_id'], 'agenda_procesos_cobro_id_foreign');
            $table->index(['estado_id'], 'agenda_procesos_estado_id_foreign');
            $table->index(['user_id'], 'importar_procesos_user_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_procesos');
    }
};
