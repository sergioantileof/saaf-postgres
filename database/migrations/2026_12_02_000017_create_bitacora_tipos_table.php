<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `bitacora_tipos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('bitacora_tipos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('clasificacion', 40);
            $table->string('descripcion', 150);
            $table->string('modulo', 50);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'bitacora_tipos_estado_id_foreign');
            $table->index(['cobro_id'], 'bitacora_tipos_cobro_id_foreign');
            $table->index(['empresa_id'], 'bitacora_tipos_empresa_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_tipos');
    }
};
