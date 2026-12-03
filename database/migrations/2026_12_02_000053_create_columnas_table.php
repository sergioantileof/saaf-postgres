<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `columnas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('columnas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('modulo', 20);
            $table->integer('indice')->comment('Si es carga Excel: ingresar letra de la columna; si es txt ingresar numero de la columna');
            $table->string('titulo', 40);
            $table->string('nombre', 40);
            $table->integer('posicion');
            $table->enum('nulo', ['si', 'no']);
            $table->string('tipo_dato', 25);
            $table->integer('largo');
            $table->string('matriz', 100)->nullable();
            $table->string('formato', 120)->nullable()->comment('formatos como fecha, rellenos con 0 u otro caracter');
            $table->enum('origen', ['base', 'fijo'])->default('base');
            $table->string('valor_fijo', 30)->nullable();
            $table->integer('ancho')->nullable()->comment('el numero indica el largo del campo, el cual se puede rellenar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('columnas');
    }
};
