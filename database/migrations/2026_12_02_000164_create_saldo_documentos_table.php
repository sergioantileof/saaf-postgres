<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `saldo_documentos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('saldo_documentos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->bigInteger('rut', false, true);
            $table->char('dv', 1);
            $table->string('contrato', 20)->nullable();
            $table->string('nro_documento', 20)->nullable();
            $table->date('fecha_apertura')->nullable();
            $table->char('condicion_tarjeta', 1)->nullable();
            $table->date('fecha_activacion')->nullable();
            $table->char('estado_tarjeta', 3)->nullable();
            $table->date('fecha_cambio_estado')->nullable();
            $table->time('hora_cambio_estado')->nullable();
            $table->string('subproducto', 12)->nullable();
            $table->string('nombres_tarjeta_habiente', 30)->nullable();
            $table->string('apellidos_tarjeta_habiente', 30)->nullable();
            $table->char('fecha_expiracion', 4)->nullable();
            $table->char('codigo_pin_ofset', 5)->nullable();
            $table->char('marca_chip_emv', 1)->nullable();
            $table->integer('limite_uso_mensual')->nullable()->default(0);
            $table->integer('disponible_pesos')->nullable()->default(0);
            $table->char('id_tipo_plastico', 2)->nullable();
            $table->string('ultimo_evento_produccion', 12)->nullable();
            $table->timestamps();
            $table->index(['rut'], 'indice_saldo_documentos_rut');
            $table->index(['contrato'], 'indice_saldo_documentos_contrato');
            $table->index(['nro_documento'], 'saldo_documentos_indice_nro_documento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_documentos');
    }
};
