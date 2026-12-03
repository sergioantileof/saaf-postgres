<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `emails` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('emails', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('origen', 15)->default('email');
            $table->string('email', 255)->nullable();
            $table->bigInteger('email_bandeja_id', false, true);
            $table->string('mensaje_id', 255)->nullable();
            $table->string('asunto', 255)->nullable();
            $table->longText('cuerpo')->nullable();
            $table->timestamp('fecha')->nullable();
            $table->bigInteger('uid')->nullable();
            $table->bigInteger('msgn')->nullable();
            $table->bigInteger('size')->nullable();
            $table->boolean('leido')->nullable();
            $table->boolean('respondido')->nullable();
            $table->timestamp('respondido_fecha')->nullable();
            $table->string('respondido_mensaje_id', 255)->nullable();
            $table->longText('respondido_cuerpo')->nullable();
            $table->text('adjuntos')->nullable();
            $table->double('sla')->nullable();
            $table->string('sla_estado', 20)->nullable();
            $table->string('parametro_1', 60)->nullable();
            $table->string('parametro_2', 60)->nullable();
            $table->string('parametro_3', 60)->nullable();
            $table->string('parametro_4', 60)->nullable();
            $table->string('parametro_5', 60)->nullable();
            $table->string('parametro_6', 60)->nullable();
            $table->string('parametro_7', 60)->nullable();
            $table->string('parametro_8', 60)->nullable();
            $table->enum('tipo', ['email', 'sms', 'observación', 'requerimiento', 'whatsapp'])->nullable()->default('email');
            $table->enum('pdf_email', ['1', '2'])->default('1');
            $table->integer('solicitudes')->nullable()->default(1);
            $table->enum('links', ['1', '0'])->nullable()->default('0');
            $table->bigInteger('requerimiento_subcategoria_id', false, true)->default(1);
            $table->bigInteger('estado_id', false, true)->default(4);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->index(['email_bandeja_id'], 'emails_email_bandeja_id_foreign');
            $table->index(['empresa_id'], 'emails_empresa_id_foreign');
            $table->index(['cobro_id'], 'emails_cobro_id_foreign');
            $table->index(['estado_id'], 'emails_estado_id_foreign');
            $table->index(['requerimiento_subcategoria_id'], 'emails_requerimiento_subcategoria_id_foreign');
            $table->index(['user_id'], 'emails_user_id_foreign');
            $table->index(['email_bandeja_id', 'mensaje_id'], 'idx_emails_bandeja_mensaje');
            $table->index(['mensaje_id', 'respondido_fecha'], 'idx_emails_mensaje_respondido_fecha');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `emails` MODIFY `sla` double(10,3) DEFAULT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
