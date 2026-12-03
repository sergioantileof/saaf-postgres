<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `comunicaciones_ciclos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('comunicaciones_ciclos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('comunicacion_id', false, true)->nullable();
            $table->enum('metodo', ['email', 'sms', 'whatsapp', 'llamado']);
            $table->enum('accion', ['manual', 'automático']);
            $table->integer('secuencia')->default(1);
            $table->enum('evento', ['inicio', 'no leído', 'leído', 'rebotes'])->default('inicio');
            $table->string('estados', 250)->nullable();
            $table->enum('espera_tipo', ['dias', 'horas', 'no definido'])->default('no definido');
            $table->integer('espera_tiempo')->nullable()->default(0);
            $table->bigInteger('template_id', false, true)->nullable();
            $table->string('asunto', 150);
            $table->string('envio_titulo', 100);
            $table->string('envio_nombre', 150);
            $table->string('respuesta_titulo', 100);
            $table->string('respuesta_nombre', 150);
            $table->string('proveedor', 25);
            $table->enum('variables', ['0', '1'])->default('0');
            $table->enum('variables_origen', ['envio-original', 'base-debitos', 'base-personas'])->nullable();
            $table->text('variables_matriz')->nullable();
            $table->bigInteger('estado_id', false, true)->nullable();
            $table->text('archivos_adjuntos')->nullable();
            $table->enum('archivos_dinamicos', ['0', '1'])->default('0');
            $table->bigInteger('empresa_id', false, true);
            $table->index(['comunicacion_id'], 'comunicaciones_ciclos_comunicaciones_id_foreign');
            $table->index(['template_id'], 'comunicaciones_ciclos_template_id_foreign');
            $table->index(['estado_id'], 'comunicaciones_ciclos_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_comunicaciones_ciclos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comunicaciones_ciclos');
    }
};
