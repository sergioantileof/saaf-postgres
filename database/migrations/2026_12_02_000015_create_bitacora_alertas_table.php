<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `bitacora_alertas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('bitacora_alertas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('accion', 50)->nullable()->comment('llamar, enviar email');
            $table->timestamp('fecha')->nullable();
            $table->bigInteger('rut')->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('parametro1', 60)->nullable();
            $table->string('parametro2', 60)->nullable();
            $table->text('texto')->nullable();
            $table->bigInteger('deuda_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['deuda_id'], 'bitacora_alertas_deuda_id_foreign');
            $table->index(['user_id'], 'bitacora_alertas_user_id_foreign');
            $table->index(['estado_id'], 'bitacora_alertas_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_bitacora_alertas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_alertas');
    }
};
