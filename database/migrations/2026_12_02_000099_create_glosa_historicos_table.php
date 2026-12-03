<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `glosa_historicos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('glosa_historicos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('glosa', 255);
            $table->enum('accion', ['procesa', 'deriva']);
            $table->bigInteger('rut')->nullable();
            $table->string('dv', 1)->nullable();
            $table->string('poliza', 30)->nullable();
            $table->string('contrato', 30)->nullable();
            $table->boolean('agrupa')->default(0);
            $table->string('cobro_ids', 25)->comment('ids la tabla Cobro para definir en qué nómina(s) se realiza el cruce, forma json [1,2,3]');
            $table->string('cobro_agrupa', 100)->nullable()->comment('[1 => [campo_1, campo_2], 2 => [campo_1]');
            $table->boolean('deriva')->default(0);
            $table->bigInteger('deriva_user_id', false, true)->nullable();
            $table->bigInteger('cartola_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['cartola_id'], 'glosa_historicos_cartola_id_foreign');
            $table->index(['user_id'], 'glosa_historicos_user_id_foreign');
            $table->index(['empresa_id'], 'glosa_historicos_empresa_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('glosa_historicos');
    }
};
