<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `apis_consumos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('apis_consumos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->string('cliente', 30);
            $table->string('nombre', 30);
            $table->string('codigo_1', 20);
            $table->string('codigo_2', 20)->nullable();
            $table->string('codigo_3', 20)->nullable();
            $table->string('endpoint', 255)->nullable();
            $table->timestamp('fecha');
            $table->string('resultado_estado', 5);
            $table->text('resultado_texto')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apis_consumos');
    }
};
