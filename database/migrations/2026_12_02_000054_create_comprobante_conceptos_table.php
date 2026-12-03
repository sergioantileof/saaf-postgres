<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `comprobante_conceptos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('comprobante_conceptos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('codigo', 15);
            $table->string('titulo', 60);
            $table->string('cuenta_contable', 30);
            $table->string('cuenta_origen', 15);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'comprobante_conceptos_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_comprobante_conceptos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobante_conceptos');
    }
};
