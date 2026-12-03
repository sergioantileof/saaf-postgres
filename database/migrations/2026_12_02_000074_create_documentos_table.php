<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `documentos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('documentos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 100);
            $table->string('extension', 5);
            $table->string('ruta', 200);
            $table->string('storage', 15)->default('servidor');
            $table->bigInteger('tamano', false, true);
            $table->bigInteger('cantidad', false, true);
            $table->string('parametro1', 20)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('parametro2', 20)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('parametro3', 20)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->string('parametro4', 20)->nullable()->comment('dato que puede ir en el correo para identificar el envío');
            $table->bigInteger('rut', false, true)->nullable();
            $table->enum('modulo', ['deuda', 'cartola', 'comprobante']);
            $table->string('modulo_id', 255);
            $table->string('modulo_type', 255);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('deuda_id', false, true)->nullable();
            $table->tinyInteger('enviado', false, true)->nullable()->default(0);
            $table->timestamps();
            $table->index(['user_id'], 'documentos_user_id_foreign');
            $table->index(['cobro_id'], 'documentos_cobro_id_foreign');
            $table->index(['empresa_id'], 'documentos_empresa_id_foreign');
            $table->index(['deuda_id'], 'documentos_deuda_id_foreign');
            $table->index(['titulo'], 'idx_titulo_documentos_titulo');
            $table->index(['titulo', 'parametro1', 'parametro2', 'parametro3'], 'idx_titulo_documentos_titulo_parametro1_parametro2_parametro3');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
