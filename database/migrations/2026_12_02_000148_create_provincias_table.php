<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `provincias` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('provincias', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }
            $table->comment('Lista de comunas por regiones');

            $table->integer('id')->comment('ID provincia');
            $table->integer('region_id')->comment('ID region asociada');
            $col = $table->string('titulo', 30)->comment('Nombre descriptivo');
            if ($mysql) {
                $col->collation('latin1_spanish_ci');
            }
            $table->integer('num_comunas')->comment('Numero de comunas');
            $table->primary(['id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provincias');
    }
};
