<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `rendiciones` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('rendiciones', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('key', 255);
            $table->string('key_cuadratura', 255)->nullable();
            $table->char('codigo_banco', 10)->nullable();
            $table->string('cta_cte', 30)->nullable();
            $table->string('cta_cte_cartola', 30)->nullable();
            $table->date('fecha')->nullable();
            $table->date('fecha_cartola')->nullable();
            $table->date('fecha_rendicion')->nullable();
            $table->string('nro_deposito', 80)->nullable();
            $table->bigInteger('monto');
            $table->bigInteger('monto_rendicion')->nullable();
            $table->string('tipo_deposito', 50)->nullable();
            $table->string('tipo_registro', 5)->nullable();
            $table->string('codigo_personal', 40)->nullable();
            $table->string('observacion', 100)->nullable();
            $table->string('proceso_carga', 20)->nullable();
            $table->string('sucursal', 50)->nullable();
            $table->string('codigo_entrega', 30)->nullable();
            $table->integer('codigo_recaudador')->nullable();
            $table->string('id_cliente', 15)->nullable();
            $table->string('respuesta_1', 100)->nullable();
            $table->string('respuesta_2', 100)->nullable();
            $table->enum('clasificacion', ['físico', 'digital', 'mixto'])->nullable();
            $table->string('categoria', 30)->default('sin definir');
            $table->integer('creditos')->nullable()->default(0);
            $table->bigInteger('credito_id', false, true)->nullable();
            $table->string('nombre', 100)->nullable();
            $table->integer('rut')->nullable();
            $table->char('dv', 1)->nullable();
            $table->string('nombre_2', 100)->nullable();
            $table->integer('rut_2')->nullable();
            $table->char('dv_2', 1)->nullable();
            $table->string('contrato', 30)->nullable();
            $table->string('archivo', 100)->nullable();
            $table->string('comentario', 250)->nullable();
            $table->string('proceso', 40)->nullable();
            $table->string('imagen', 250)->nullable();
            $table->date('fecha_carga')->nullable();
            $table->timestamp('fecha_conciliacion')->nullable();
            $table->integer('sla')->nullable();
            $table->enum('dividida', ['0', '1'])->nullable()->default('0');
            $table->char('codigo_banco_destino', 10)->nullable();
            $table->string('codigo_autorizacion', 30)->nullable();
            $table->string('estado', 30)->nullable();
            $table->timestamp('fecha_expira')->nullable();
            $table->timestamp('fecha_validada')->nullable();
            $table->time('pago_hora')->nullable();
            $table->date('pago_fecha')->nullable();
            $table->string('recaudador_codigo', 30)->nullable();
            $table->string('recaudador_orden_id', 100)->nullable();
            $table->string('transaccion_codigo', 90)->nullable();
            $table->string('transaccion_codigo_2', 60)->nullable();
            $table->bigInteger('transaccion_id')->nullable();
            $table->string('uuid', 100)->nullable();
            $table->bigInteger('rendicion_recaudador_id', false, true)->nullable();
            $table->bigInteger('rendicion_encabezado_id', false, true);
            $table->bigInteger('encabezado_id', false, true)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'rendiciones_estado_id_foreign');
            $table->index(['user_id'], 'rendiciones_user_id_foreign');
            $table->index(['encabezado_id'], 'rendiciones_encabezado_id_foreign');
            $table->index(['rendicion_encabezado_id'], 'rendiciones_rendicion_enccabezado_id_foreign');
            $table->index(['rendicion_recaudador_id'], 'rendiciones_rendicion_recaudador_id_foreign');
            $table->index(['empresa_id'], 'idx_rendiciones_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendiciones');
    }
};
