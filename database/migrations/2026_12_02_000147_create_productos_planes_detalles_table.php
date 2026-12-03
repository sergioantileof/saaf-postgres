<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `productos_planes_detalles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('productos_planes_detalles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('producto_plan_id', false, true);
            $table->bigInteger('producto_detalle_id', false, true);
            $table->string('valor', 25)->nullable();
            $table->enum('mostrar', ['0', '1'])->nullable()->default('0');
            $table->enum('configurable', ['0', '1'])->nullable()->default('0');
            $table->text('descripcion');
            $table->timestamps();
            $table->index(['producto_plan_id'], 'productos_planes_detalles_producto_plan_id_foreign');
            $table->index(['producto_detalle_id'], 'productos_planes_detalles_producto_detalle_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_planes_detalles');
    }
};
