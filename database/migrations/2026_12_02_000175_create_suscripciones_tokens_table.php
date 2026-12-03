<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `suscripciones_tokens` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('suscripciones_tokens', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->integer('codigo_respuesta');
            $table->string('user_tbk', 100);
            $table->integer('codigo_autorizacion');
            $table->string('tarjeta_numero', 20)->nullable()->comment('últimos 4 dígitos');
            $table->string('tarjeta_tipo', 20)->nullable();
            $table->string('token', 255)->nullable()->comment('token de algún medio de pago');
            $table->bigInteger('suscripcion_medio_pago_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->index(['suscripcion_medio_pago_id'], 'suscripciones_tokens_suscripcion_medio_pago_id_foreign');
            $table->index(['empresa_id'], 'suscripciones_tokens_empresa_id_foreign');
            $table->index(['user_id'], 'suscripciones_tokens_user_id_foreign');
            $table->index(['estado_id'], 'suscripciones_tokens_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones_tokens');
    }
};
