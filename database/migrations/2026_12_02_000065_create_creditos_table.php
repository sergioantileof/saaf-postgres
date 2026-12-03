<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `creditos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('creditos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('key', 255);
            $table->bigInteger('rut', false, true)->nullable();
            $table->string('dv', 1)->nullable();
            $table->string('cta_cte', 30);
            $table->string('rut_empresa', 15);
            $table->date('fecha_cartola');
            $table->time('hora_cartola');
            $table->string('moneda', 25);
            $table->string('sucursal_1', 60);
            $table->date('fecha_desde');
            $table->date('fecha_hasta');
            $table->bigInteger('monto');
            $table->string('descripcion_movimiento', 200);
            $table->date('fecha');
            $table->bigInteger('saldo');
            $table->string('documento', 25);
            $table->string('sucursal', 60);
            $table->enum('cargo_abono', ['A', 'C']);
            $table->string('clasificacion', 30)->default('');
            $table->integer('sla')->nullable();
            $table->string('sla_estado', 10)->nullable();
            $table->string('cartola_archivo', 150);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cartola_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'creditos_user_id_foreign');
            $table->index(['empresa_id'], 'creditos_empresa_id_foreign');
            $table->index(['cartola_id'], 'creditos_cartola_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creditos');
    }
};
