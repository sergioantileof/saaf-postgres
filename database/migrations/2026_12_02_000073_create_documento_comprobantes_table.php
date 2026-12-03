<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `documento_comprobantes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('documento_comprobantes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('rut', false, true)->nullable();
            $table->string('codigo', 25);
            $table->string('cliente', 200);
            $table->string('holding', 200)->nullable();
            $table->string('intermediario', 200)->nullable();
            $table->date('vencimiento')->nullable();
            $table->date('tasa_cambio_fecha')->nullable();
            $table->double('tasa_cambio_pesos')->nullable();
            $table->string('codigo_convenio', 100)->nullable();
            $table->string('codigo_documento', 100)->nullable();
            $table->double('afecto')->nullable();
            $table->double('exento')->nullable();
            $table->double('iva')->nullable();
            $table->double('neto')->nullable();
            $table->double('bruto');
            $table->double('ufs')->nullable();
            $table->string('pago_banco', 30)->nullable();
            $table->date('pago_fecha')->nullable();
            $table->double('pago_monto')->nullable();
            $table->date('pago_emision')->nullable();
            $table->enum('modulo', ['deuda', 'cartola']);
            $table->string('modulo_id', 255);
            $table->string('modulo_type', 255);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['user_id'], 'documento_comprobantes_user_id_foreign');
            $table->index(['cobro_id'], 'documento_comprobantes_cobro_id_foreign');
            $table->index(['estado_id'], 'documento_comprobantes_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_documento_comprobantes_empresa_id');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `tasa_cambio_pesos` double(12,0) DEFAULT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `afecto` double(12,0) DEFAULT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `exento` double(12,0) DEFAULT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `iva` double(12,0) DEFAULT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `neto` double(12,0) DEFAULT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `bruto` double(12,0) NOT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `ufs` double(12,4) DEFAULT NULL');
            DB::statement('ALTER TABLE `documento_comprobantes` MODIFY `pago_monto` double(12,0) DEFAULT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('documento_comprobantes');
    }
};
