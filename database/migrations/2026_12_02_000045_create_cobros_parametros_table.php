<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cobros_parametros` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cobros_parametros', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cobro_id', false, true);
            $table->enum('aprobacion_importacion', ['0', '1'])->default('0');
            $table->text('observacion_importacion')->nullable();
            $table->string('agrupador_alto', 40)->nullable();
            $table->string('agrupador_medio', 40)->nullable();
            $table->string('agrupador_bajo', 40)->nullable();
            $table->integer('limite_descarga')->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->unique(['cobro_id'], 'cobro_id');
            $table->index(['cobro_id'], 'cobros_parametros_cobro_id_foreign');
            $table->index(['empresa_id'], 'idx_cobros_parametros_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cobros_parametros');
    }
};
