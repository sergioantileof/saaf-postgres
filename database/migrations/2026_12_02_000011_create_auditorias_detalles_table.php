<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `auditorias_detalles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('auditorias_detalles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('clave', 50);
            $table->string('valor', 50);
            $table->string('observacion', 150)->nullable();
            $table->string('sentido', 5)->comment('in ; out');
            $table->bigInteger('auditoria_concepto_id', false, true);
            $table->bigInteger('auditoria_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['auditoria_concepto_id'], 'auditorias_detalles_auditoria_concepto_id_foreign');
            $table->index(['auditoria_id'], 'auditorias_detalles_auditoria_id_foreign');
            $table->index(['estado_id'], 'auditorias_detalles_estado_id_foreign');
            $table->index(['cobro_id'], 'auditorias_detalles_cobro_id_foreign');
            $table->index(['user_id'], 'auditorias_detalles_user_id_foreign');
            $table->index(['empresa_id'], 'idx_auditorias_detalles_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias_detalles');
    }
};
