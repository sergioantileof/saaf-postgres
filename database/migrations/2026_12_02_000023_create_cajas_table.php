<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cajas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cajas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->date('fecha_apertura');
            $table->date('fecha_cierre')->nullable();
            $table->bigInteger('total_caja')->nullable();
            $table->bigInteger('total_debito')->nullable();
            $table->bigInteger('total_credito')->nullable();
            $table->bigInteger('total_diferencia')->nullable();
            $table->bigInteger('cantidad_comprobante')->nullable();
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'cajas_user_id_foreign');
            $table->index(['empresa_id'], 'cajas_empresa_id_foreign');
            $table->index(['estado_id'], 'cajas_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};
