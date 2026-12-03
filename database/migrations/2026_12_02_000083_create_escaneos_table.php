<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `escaneos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('escaneos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('clasificacion', 20)->comment('depósito, transferencia, carnet, mandatos');
            $table->bigInteger('fila', false, true);
            $table->string('tipo', 10)->comment('LINE, WORD');
            $table->string('texto', 255);
            $table->string('ruta', 255);
            $table->string('archivo', 255);
            $table->string('extension', 255);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->index(['estado_id'], 'escaneos_estado_id_foreign');
            $table->index(['empresa_id'], 'escaneos_empresa_id_foreign');
            $table->index(['cobro_id'], 'escaneos_cobro_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escaneos');
    }
};
