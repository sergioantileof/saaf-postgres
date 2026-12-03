<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `bitacora_procesos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('bitacora_procesos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('categoria', 50)->comment('carga debito, carga crédito, generar archivo debito');
            $col = $table->timestamp('fecha')->useCurrent();
            if ($mysql) {
                $col->useCurrentOnUpdate();
            }
            $table->string('glosa', 150)->comment('Se define un inicio genérico con parámetros');
            $table->string('parametro1', 100)->nullable();
            $table->string('parametro2', 60)->nullable();
            $table->string('parametro3', 60)->nullable();
            $table->string('parametro4', 60)->nullable();
            $table->text('texto');
            $table->string('modulo', 40);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'bitacora_procesos_user_id_foreign');
            $table->index(['empresa_id'], 'bitacora_procesos_empresa_id_foreign');
            $table->index(['cobro_id'], 'bitacora_procesos_cobro_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_procesos');
    }
};
