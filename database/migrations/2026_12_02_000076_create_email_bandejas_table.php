<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `email_bandejas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('email_bandejas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 50)->nullable();
            $table->string('servidor', 255)->nullable();
            $table->integer('puerto')->nullable()->default(993);
            $table->string('encriptacion', 10)->nullable()->default('ssl');
            $table->string('protocolo', 6)->nullable()->default('imap');
            $table->string('bandeja', 255)->nullable();
            $table->string('usuario', 255)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('smtp', 15)->nullable();
            $table->enum('sla_tipo', ['días', 'horas'])->default('días');
            $table->boolean('visible')->default(0);
            $table->integer('sla_valor')->default(5);
            $table->string('label_parametro_1', 25)->nullable();
            $table->string('label_parametro_2', 25)->nullable();
            $table->string('label_parametro_3', 25)->nullable();
            $table->string('label_parametro_4', 25)->nullable();
            $table->string('label_parametro_5', 25)->nullable();
            $table->string('label_parametro_6', 25)->nullable();
            $table->string('label_parametro_7', 25)->nullable();
            $table->string('label_parametro_8', 25)->nullable();
            $table->enum('tipo', ['email', 'whatsapp'])->nullable()->default('email');
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->index(['estado_id'], 'email_bandejas_estado_id_foreign');
            $table->index(['empresa_id'], 'email_bandejas_empresa_id_foreign');
            $table->index(['cobro_id'], 'email_bandejas_cobro_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_bandejas');
    }
};
