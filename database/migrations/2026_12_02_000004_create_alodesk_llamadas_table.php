<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `alodesk_llamadas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('alodesk_llamadas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('type', 5)->nullable();
            $table->string('kind', 20)->nullable();
            $table->string('uniqueid', 25)->nullable();
            $table->timestamp('timestamp')->nullable();
            $table->timestamp('calldate')->nullable();
            $table->string('queue', 25)->nullable();
            $table->string('cs_agent', 60)->nullable();
            $table->string('pending', 25)->nullable();
            $table->string('descr', 70)->nullable();
            $table->bigInteger('callerId')->nullable();
            $table->string('callerName', 25)->nullable();
            $table->string('organizacion', 25)->nullable();
            $table->string('count', 25)->nullable();
            $table->string('status', 25)->nullable();
            $table->string('originalPosition', 25)->nullable();
            $table->integer('position')->nullable();
            $table->string('clasification', 25)->nullable();
            $table->string('holdtime', 25)->nullable();
            $table->integer('callduration')->nullable();
            $table->string('record', 25)->nullable();
            $table->string('recordingfile', 150)->nullable();
            $table->string('agent', 60)->nullable();
            $table->string('id_usuario', 25)->nullable();
            $table->string('id_leads', 25)->nullable();
            $table->string('leadStatus', 25)->nullable();
            $table->string('leadOwner', 25)->nullable();
            $table->string('leadId', 25)->nullable();
            $table->string('hasData', 25)->nullable();
            $table->string('estado', 25)->nullable();
            $table->enum('auditada', ['0', '1'])->nullable()->default('0');
            $table->timestamp('auditada_fecha')->nullable();
            $table->bigInteger('cliente_id')->nullable();
            $table->bigInteger('deuda_id')->nullable();
            $table->bigInteger('subnomina_id')->nullable();
            $table->bigInteger('cobro_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alodesk_llamadas');
    }
};
