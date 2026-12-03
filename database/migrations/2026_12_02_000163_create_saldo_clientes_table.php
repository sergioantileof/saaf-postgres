<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `saldo_clientes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('saldo_clientes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->bigInteger('rut', false, true);
            $table->char('dv', 1);
            $table->string('tipo_cliente', 6)->nullable();
            $table->string('contrato', 20)->nullable();
            $table->string('numero_contrato_relacion', 20)->nullable();
            $table->string('producto', 12)->nullable();
            $table->string('rut_titular', 10)->nullable();
            $table->string('nombres_titular', 30)->nullable();
            $table->string('apellidos_titular', 30)->nullable();
            $table->string('email_titular', 55)->nullable();
            $table->date('fecha_apertura')->nullable();
            $table->date('fecha_cambio_estado')->nullable();
            $table->time('hora_ultimo_cambio_estado')->nullable();
            $table->integer('disponible_total_pesos')->nullable()->default(0);
            $table->string('tarifa_contrato', 23)->nullable();
            $table->integer('numero_compras_ciclo')->nullable()->default(0);
            $table->integer('monto_compras_ciclo_pesos')->nullable()->default(0);
            $table->integer('numero_abonos_ciclo')->nullable()->default(0);
            $table->integer('monto_total_abonos_ciclo')->nullable()->default(0);
            $table->integer('numero_giros_ciclo')->nullable()->default(0);
            $table->integer('monto_giros_ciclo_pesos')->nullable()->default(0);
            $table->integer('numero_transacciones_internacionales_ciclo')->nullable()->default(0);
            $table->bigInteger('monto_transacciones_internacionales_ciclo')->nullable()->default(0);
            $table->integer('numero_compras_anio')->nullable()->default(0);
            $table->integer('monto_total_compra_anio')->nullable()->default(0);
            $table->integer('numero_giros_anio')->nullable()->default(0);
            $table->integer('monto_total_giro_anio')->nullable()->default(0);
            $table->integer('numero_transacciones_internacionales_anio')->nullable()->default(0);
            $table->bigInteger('monto_transacciones_internacionales_anio')->nullable()->default(0);
            $table->date('fecha_ultimo_abono')->nullable();
            $table->integer('cantidad_tarjetas_cuenta')->nullable()->default(0);
            $table->integer('estado_contrato_cuenta')->nullable()->default(0);
            $table->string('sucursal_despacho', 7)->nullable();
            $table->integer('saldo_cuenta')->nullable()->default(0);
            $table->string('direccion_particular', 60)->nullable();
            $table->string('comuna_particular', 22)->nullable();
            $table->string('ciudad_particular', 15)->nullable();
            $table->char('region_particupar', 2)->nullable();
            $table->string('telefono_particupar', 15)->nullable();
            $table->date('periodo');
            $table->string('archivo', 150);
            $table->timestamps();
            $table->index(['rut'], 'indice_saldo_clientes_rut');
            $table->index(['contrato'], 'indice_saldo_clientes_contrato');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_clientes');
    }
};
