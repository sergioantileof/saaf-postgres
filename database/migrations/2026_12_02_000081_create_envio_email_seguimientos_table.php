<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `envio_email_seguimientos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('envio_email_seguimientos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('envio_email_id', false, true);
            $table->string('email', 80);
            $table->string('mensaje_id', 60)->nullable()->default('');
            $table->string('evento', 25)->nullable();
            $table->bigInteger('ide', false, true)->nullable();
            $table->timestamp('fecha')->nullable();
            $table->bigInteger('ts', false, true)->nullable();
            $table->bigInteger('ts_evento', false, true)->nullable();
            $table->bigInteger('ts_epoch', false, true)->nullable();
            $table->string('asunto', 150);
            $table->string('tag', 150)->nullable();
            $table->string('tags', 150)->nullable();
            $table->string('link', 500)->nullable();
            $table->string('ip_envio', 25)->nullable();
            $table->string('ip', 25)->nullable();
            $table->string('navegador', 250)->nullable();
            $table->string('dispositivo', 250)->nullable();
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('subnomina_id', false, true)->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['envio_email_id'], 'envio_email_seguimientos_envio_email_id_foreign');
            $table->index(['cobro_id'], 'envio_email_seguimientos_cobro_id_foreign');
            $table->index(['subnomina_id'], 'envio_email_seguimientos_subnomina_id_foreign');
            $table->index(['empresa_id'], 'idx_envio_email_seguimientos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('envio_email_seguimientos');
    }
};
