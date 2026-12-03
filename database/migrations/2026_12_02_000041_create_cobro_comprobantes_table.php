<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cobro_comprobantes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cobro_comprobantes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('nombre', 20)->nullable();
            $table->string('titulo', 40)->nullable();
            $table->string('subtitulo', 40)->nullable();
            $table->string('titulo_rut', 25)->nullable();
            $table->string('titulo_cliente', 25)->nullable();
            $table->string('titulo_contrato', 25)->nullable();
            $table->string('logo', 100)->nullable();
            $table->string('convenio', 40)->nullable();
            $table->string('titulo_zona_detalle', 40)->nullable();
            $table->string('titulo_zona_pago', 40)->nullable();
            $table->string('titulo_zona_uf_dia', 40)->nullable();
            $table->string('titulo_zona_uf_pesos', 40)->nullable();
            $table->string('titulo_zona_uf_total', 40)->nullable();
            $table->string('titulo_zona_total', 40)->nullable();
            $table->longText('texto')->nullable();
            $table->enum('categoria', ['cobro', 'pago']);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['user_id'], 'cobro_comprobantes_user_id_foreign');
            $table->index(['cobro_id'], 'cobro_comprobantes_cobro_id_foreign');
            $table->index(['estado_id'], 'cobro_comprobantes_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_cobro_comprobantes_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cobro_comprobantes');
    }
};
