<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `brevos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('brevos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('id_webhook', false, true)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('mensaje_id', 60)->nullable();
            $table->timestamp('date')->nullable();
            $table->string('tag', 250)->nullable();
            $table->string('evento', 40)->nullable();
            $table->string('asunto', 150)->nullable();
            $table->string('ip_envio', 100)->nullable();
            $table->bigInteger('ts', false, true)->nullable();
            $table->bigInteger('ts_epoch', false, true)->nullable();
            $table->bigInteger('ts_event', false, true)->nullable();
            $table->string('link', 100)->nullable();
            $table->text('mirror_link')->nullable();
            $table->string('reason', 40)->nullable();
            $table->string('email_envio', 100)->nullable();
            $table->text('navegador')->nullable();
            $table->string('dispositivo', 150)->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['empresa_id'], 'idx_brevos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brevos');
    }
};
