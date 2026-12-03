<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `comprobante_detalles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('comprobante_detalles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('debito_id', false, true)->nullable()->comment('tabla cobros corresponde a débitos');
            $table->bigInteger('credito_id', false, true)->nullable();
            $table->bigInteger('rendicion_id', false, true)->nullable();
            $table->date('fecha');
            $table->bigInteger('total_debito')->nullable()->default(0);
            $table->bigInteger('total_credito')->nullable()->default(0);
            $table->bigInteger('total_diferencia')->nullable()->default(0);
            $table->string('documento', 30)->default('genérico');
            $table->string('tipo_documento', 30)->default('genérico');
            $table->bigInteger('encabezado_id', false, true);
            $table->bigInteger('caja_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('concepto_id', false, true)->nullable();
            $table->index(['credito_id'], 'comprobante_detalles_credito_id_foreign');
            $table->index(['caja_id'], 'comprobante_detalles_caja_id_foreign');
            $table->index(['user_id'], 'comprobante_detalles_user_id_foreign');
            $table->index(['empresa_id'], 'comprobante_detalles_empresa_id_foreign');
            $table->index(['estado_id'], 'comprobante_detalles_estado_id_foreign');
            $table->index(['debito_id'], 'comprobante_detalles_deuda_id_foreign');
            $table->index(['rendicion_id'], 'comprobante_detalles_rendicion_id_foreign');
            $table->index(['concepto_id'], 'comprobante_detalles_concepto_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobante_detalles');
    }
};
