<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cartola_frecuencias` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cartola_frecuencias', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->enum('posicion', ['-1', '0'])->default('-1')->comment('0 = cartola del día, -1 = cartola día anterior');
            $table->bigInteger('dia_semana', false, true);
            $table->bigInteger('repeticion', false, true)->comment('entre 1 (9am) y 5 (13pm) dado que se ejecuta el proceso entre 9 y 13 hrs');
            $table->bigInteger('hora_inicio', false, true)->comment('define un entero correspondiente a la hora que inicia, ejemplo 9, inicia a las 9am');
            $table->bigInteger('cartola_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['cartola_id'], 'cartola_frecuencias_cartola_id_foreign');
            $table->index(['empresa_id'], 'cartola_frecuencias_empresa_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cartola_frecuencias');
    }
};
