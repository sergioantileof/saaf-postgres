<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `regiones` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('regiones', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }
            $table->comment('Lista de regiones de Chile');

            $table->integer('id')->comment('ID unico');
            $col = $table->string('titulo', 60)->comment('Nombre extenso');
            if ($mysql) {
                $col->collation('latin1_spanish_ci');
            }
            $col = $table->string('romano', 5)->comment('Número de región');
            if ($mysql) {
                $col->collation('latin1_spanish_ci');
            }
            $table->integer('num_provincias')->comment('total provincias');
            $table->integer('num_comunas')->comment('Total de comunas');
            $table->primary(['id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regiones');
    }
};
