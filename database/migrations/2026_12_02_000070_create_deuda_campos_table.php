<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `deuda_campos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('deuda_campos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 150);
            $table->string('nombre_campo', 150);
            $table->string('tipo', 20);
            $table->integer('largo', false, true)->default(0);
            $table->boolean('es_calculado')->default(0);
            $table->boolean('activo')->default(1);
            $table->integer('orden', false, true)->default(0);
            $table->timestamps();
            $table->unique(['nombre_campo'], 'deuda_campos_nombre_campo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deuda_campos');
    }
};
