<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `envio_emails` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('envio_emails', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('categoria', 50);
            $table->string('canal', 20)->default('email');
            $table->date('periodo');
            $table->string('email', 80);
            $table->string('asunto', 200);
            $table->timestamp('fecha');
            $table->text('cuerpo');
            $table->string('parametro1', 60)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('parametro2', 60)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('parametro3', 60)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('parametro4', 60)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('emails', 250);
            $table->bigInteger('rut', false, true)->nullable();
            $table->string('mensaje_id', 100)->nullable();
            $table->string('tipo_envio', 15)->default('masivo');
            $table->string('evento', 25)->nullable()->default('enviado');
            $table->timestamp('evento_fecha')->nullable();
            $table->string('evento_2', 25)->nullable()->default('no leído');
            $table->timestamp('evento_2_fecha')->nullable();
            $table->enum('proveedor', ['brevo', 'sentraland', 'meta', 'fidelizador'])->nullable()->default('brevo');
            $table->string('modulo', 20);
            $table->string('modulo_id', 255);
            $table->string('modulo_type', 255);
            $table->bigInteger('comunicacion_id')->nullable();
            $table->bigInteger('comunicacion_ciclo_id')->nullable();
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true)->nullable();
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('deuda_id', false, true)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->index(['user_id'], 'envio_emails_user_id_foreign');
            $table->index(['cobro_id'], 'envio_emails_cobro_id_foreign');
            $table->index(['empresa_id'], 'envio_emails_empresa_id_foreign');
            $table->index(['deuda_id'], 'envio_emails_deuda_id_foreign');
            $table->index(['estado_id'], 'envio_emails_estado_id_foreign');
            $table->index(['comunicacion_id'], 'envio_emails_comunicacion_id_foreign');
            $table->index(['comunicacion_ciclo_id'], 'envio_emails_comunicacion_ciclo_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('envio_emails');
    }
};
