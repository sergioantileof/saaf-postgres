<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cliente_parametros` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cliente_parametros', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cliente_id', false, true)->comment('puede ser persona natural o jurídica');
            $table->bigInteger('rut', false, true)->nullable();
            $table->string('codigo', 25)->comment('código específico para diferenciar el envío, por ejemplo póliza o contrato');
            $table->integer('dia_aviso')->nullable();
            $table->enum('metodo_envio', ['email', 'sms', 'descarga', 'web empresa', 'rpa'])->nullable();
            $table->boolean('generar_comprobante')->default(1)->comment('1 = generar ; 0 = no generar , genera documento PDF como respaldo');
            $table->boolean('generar_nomina_asegurado')->default(1)->comment('1 = generar ; 0 = no generar');
            $table->boolean('generar_comprobante_pago')->default(1)->comment('1 = generar ; 0 = no generar , genera documento PDF como respaldo de pago cuando se genera comprobante de caja');
            $table->string('formato_planilla', 15)->default('excel');
            $table->integer('fila_inicio')->default(1);
            $table->string('columna_inicio', 3)->default('A');
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true)->comment('asociar a un proceso de nómina');
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cliente_id'], 'cliente_parametros_cliente_id_foreign');
            $table->index(['estado_id'], 'cliente_parametros_estado_id_foreign');
            $table->index(['cobro_id'], 'cliente_parametros_cobro_id_foreign');
            $table->index(['user_id'], 'cliente_parametros_user_id_foreign');
            $table->index(['empresa_id'], 'idx_cliente_parametros_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_parametros');
    }
};
