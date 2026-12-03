<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cartolas_sucursales` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cartolas_sucursales', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cartola_id', false, true);
            $table->bigInteger('sucursal_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cartola_id'], 'cartolas_sucursales_cartola_id_foreign');
            $table->index(['sucursal_id'], 'cartolas_sucursales_sucursal_id_foreign');
            $table->index(['estado_id'], 'cartolas_sucursales_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_cartolas_sucursales_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cartolas_sucursales');
    }
};
