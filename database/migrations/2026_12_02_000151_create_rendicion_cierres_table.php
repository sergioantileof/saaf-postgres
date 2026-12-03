<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `rendicion_cierres` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('rendicion_cierres', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->date('periodo')->nullable();
            $table->string('tipo', 20)->nullable();
            $table->string('documento', 10)->nullable();
            $table->string('titulo', 100)->nullable();
            $table->bigInteger('cantidad')->nullable()->default(0);
            $table->bigInteger('total')->nullable()->default(0);
            $table->bigInteger('cuadrada_cantidad')->nullable()->default(0);
            $table->bigInteger('cuadrada_pesos')->nullable()->default(0);
            $table->bigInteger('no_cuadrada_cantidad')->nullable()->default(0);
            $table->bigInteger('no_cuadrada_pesos')->nullable()->default(0);
            $table->bigInteger('historico_cantidad')->nullable()->default(0);
            $table->bigInteger('historico_pesos')->nullable()->default(0);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'rendicion_cierres_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_rendicion_cierres_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendicion_cierres');
    }
};
