<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `unificadores_archivos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('unificadores_archivos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 50);
            $table->string('nombre', 120);
            $table->enum('validacion', ['archivo', 'inicio']);
            $table->enum('formato', ['excel', 'txt', 'cvs']);
            $table->enum('delimitador', ['punto-coma', 'coma', 'no-aplica', 'ancho-fijo']);
            $table->bigInteger('unificador_clientes_id', false, true);
            $table->bigInteger('disco_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->index(['unificador_clientes_id'], 'unificadores_archivos_unificador_clientes_id_foreign');
            $table->index(['disco_id'], 'unificadores_archivos_disco_id_foreign');
            $table->index(['user_id'], 'unificadores_archivos_user_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unificadores_archivos');
    }
};
