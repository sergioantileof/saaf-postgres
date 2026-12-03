<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `debitos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('debitos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->date('periodo')->comment('fecha que siempre inicia con 01');
            $table->date('vencimiento')->nullable();
            $table->string('contrato', 25)->comment('agregar poliza, identificador, contrato, código banco debitador, etc');
            $table->integer('rut')->nullable();
            $table->string('razon_social', 250);
            $table->string('tipo_documento', 50)->comment('factura, boleta, nota de crédito, nota de cobro, planilla');
            $table->bigInteger('folio_documento')->comment('puede ser número factura, boleta, nota de crédito, o concatenar valores númericos');
            $table->double('total')->nullable();
            $table->double('abono')->nullable();
            $table->string('categoria', 25)->nullable()->comment('colectivo, pac, pat, empleador, cobranza');
            $table->integer('sla')->nullable();
            $table->string('sla_estado', 10)->nullable();
            $table->text('observacion')->nullable();
            $table->string('estado', 25)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('subnomina_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->enum('procesado', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('cliente_id', false, true);
            $table->index(['user_id'], 'debitos_user_id_foreign');
            $table->index(['subnomina_id'], 'debitos_subnomina_id_foreign');
            $table->index(['cobro_id'], 'debitos_cobro_id_foreign');
            $table->index(['empresa_id'], 'debitos_empresa_id_foreign');
            $table->index(['estado_id'], 'debitos_estado_id_foreign');
            $table->index(['cliente_id'], 'debitos_cliente_id_foreign');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `debitos` MODIFY `total` double(10,0) DEFAULT NULL');
            DB::statement('ALTER TABLE `debitos` MODIFY `abono` double(10,0) DEFAULT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('debitos');
    }
};
