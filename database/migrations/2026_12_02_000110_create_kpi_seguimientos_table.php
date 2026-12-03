<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `kpi_seguimientos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('kpi_seguimientos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->date('periodo');
            $table->string('resultado', 255);
            $table->bigInteger('kpi_id', false, true);
            $table->bigInteger('kpi_meta_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['kpi_id'], 'kpi_seguimientos_kpi_id_foreign');
            $table->index(['kpi_meta_id'], 'kpi_seguimientos_kpi_meta_id_foreign');
            $table->index(['empresa_id'], 'idx_kpi_seguimientos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_seguimientos');
    }
};
