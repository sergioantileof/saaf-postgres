<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `polizas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('polizas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('codigo', 25);
            $table->integer('contratante_rut');
            $table->string('contratante_dv', 1);
            $table->string('contratante_nombre', 150);
            $table->string('contratante_apellido', 80)->nullable();
            $table->string('contratante_holding', 150)->nullable();
            $table->integer('intermediario_rut')->nullable();
            $table->string('intermediario_dv', 1)->nullable();
            $table->string('intermediario_nombre', 150)->nullable();
            $table->string('tipo', 1)->nullable();
            $table->string('poliza_origen', 25)->nullable();
            $table->string('segmento_1', 25)->nullable();
            $table->string('segmento_2', 25)->nullable();
            $table->string('tipo_cobro', 25)->default('no definido')->comment('anticipado, vencido');
            $table->string('tipo_facturacion', 25)->default('no definido')->comment('automatico, precobranza, autocobranza, contrapago');
            $table->string('periodicidad', 25)->nullable();
            $table->string('orden_compra', 25)->nullable();
            $table->integer('dia_frontera')->nullable();
            $table->string('medio_pago', 50)->nullable();
            $table->string('forma_pago', 50)->nullable();
            $table->string('vigente', 10)->nullable();
            $table->string('grupo_principal', 50)->nullable();
            $table->integer('edad_ingreso')->nullable();
            $table->integer('edad_permanencia')->nullable();
            $table->integer('edad_permanencia_dias')->nullable();
            $table->string('estado', 50)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'polizas_estado_id_foreign');
            $table->index(['cobro_id'], 'polizas_cobro_id_foreign');
            $table->index(['codigo'], 'indice_polizas_codigo');
            $table->index(['contratante_rut'], 'indice_polizas_rut');
            $table->index(['empresa_id'], 'idx_polizas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polizas');
    }
};
