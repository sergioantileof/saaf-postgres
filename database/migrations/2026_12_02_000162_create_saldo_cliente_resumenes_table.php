<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `saldo_cliente_resumenes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('saldo_cliente_resumenes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('disponible_total_pesos')->nullable()->default(0);
            $table->bigInteger('numero_compras_ciclo')->nullable()->default(0);
            $table->bigInteger('monto_compras_ciclo_pesos')->nullable()->default(0);
            $table->bigInteger('numero_abonos_ciclo')->nullable()->default(0);
            $table->bigInteger('monto_total_abonos_ciclo')->nullable()->default(0);
            $table->bigInteger('numero_giros_ciclo')->nullable()->default(0);
            $table->bigInteger('monto_giros_ciclo_pesos')->nullable()->default(0);
            $table->bigInteger('numero_transacciones_internacionales_ciclo')->nullable()->default(0);
            $table->bigInteger('monto_transacciones_internacionales_ciclo')->nullable()->default(0);
            $table->bigInteger('numero_compras_anio')->nullable()->default(0);
            $table->bigInteger('monto_total_compra_anio')->nullable()->default(0);
            $table->bigInteger('numero_giros_anio')->nullable()->default(0);
            $table->bigInteger('monto_total_giro_anio')->nullable()->default(0);
            $table->bigInteger('numero_transacciones_internacionales_anio')->nullable()->default(0);
            $table->bigInteger('monto_transacciones_internacionales_anio')->nullable()->default(0);
            $table->bigInteger('cantidad_tarjetas_cuenta')->nullable()->default(0);
            $table->date('periodo')->nullable();
            $table->string('archivo', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_cliente_resumenes');
    }
};
