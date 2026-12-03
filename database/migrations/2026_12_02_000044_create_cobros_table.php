<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cobros` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cobros', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('uuid', 100)->nullable();
            $table->string('titulo', 255);
            $table->date('desde');
            $table->date('hasta');
            $table->enum('importar', ['upload', 'api', 'robot', 'sftp', 'arch-api', 's3'])->default('upload');
            $table->enum('importar_formato', ['excel', 'csv', 'txt'])->default('excel');
            $table->enum('importar_delimitador', ['punto coma', 'coma', 'ancho fijo'])->nullable();
            $table->string('disco_archivo', 150)->nullable();
            $table->string('disco_ruta', 150)->nullable();
            $table->string('disco_key', 150)->nullable();
            $table->string('disco_clave', 150)->nullable();
            $table->string('disco_nombre', 50)->nullable();
            $table->string('disco_region', 40)->nullable();
            $table->string('disco_url', 150)->nullable();
            $table->enum('categoria', ['pac', 'pat', 'empresa', 'colectivo', 'individual', 'masivo', 'suscripcion', 'generico', 'recaudación', 'cobranza', 'mandatos', 'campaña', 'sponsor', 'suscripcion-cliente'])->default('generico');
            $table->enum('respuesta', ['upload', 'api', 'robot', 'sftp', 'arch-api', 's3'])->default('upload');
            $table->enum('respuesta_formato', ['excel', 'csv', 'txt'])->default('excel');
            $table->enum('respuesta_delimitador', ['punto coma', 'coma', 'ancho fijo'])->nullable();
            $table->integer('reintento')->default(0);
            $table->enum('agrupa', ['si', 'no'])->default('no');
            $table->string('agrupa_por', 100)->nullable();
            $table->string('panel', 30)->nullable()->comment('colectivo, cobranza, pac, etc');
            $table->boolean('email_empresa')->nullable()->default(0);
            $table->boolean('email_cliente')->nullable()->default(0);
            $table->enum('email_cliente_tipo', ['template único', 'template dinámico'])->nullable();
            $table->boolean('email_intermediario')->nullable()->default(0);
            $table->boolean('actualiza_cartera')->nullable()->default(0);
            $table->integer('plazo_sla')->nullable()->default(5);
            $table->integer('plazo_vencimiento')->nullable()->default(0);
            $table->string('tipo_documento', 35)->nullable()->comment('factura, boleta, nota de cobro, movil, papel, planilla');
            $table->enum('recauda', ['1', '0'])->nullable()->default('0')->comment('0 = no ; 1 = si');
            $table->enum('imagenes', ['1', '0'])->nullable()->default('0');
            $table->string('imagenes_ruta', 80)->nullable();
            $table->enum('driver_email', ['brevo', 'aws'])->nullable()->default('brevo');
            $table->enum('driver_sms', ['brevo', 'sentraland'])->nullable()->default('sentraland');
            $table->bigInteger('estado_id')->nullable()->default(1);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->bigInteger('user_id', false, true);
            $table->index(['empresa_id'], 'cobros_empresa_id_foreign');
            $table->index(['user_id'], 'idx_cobro_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cobros');
    }
};
