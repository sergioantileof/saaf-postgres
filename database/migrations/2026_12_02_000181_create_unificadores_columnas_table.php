<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `unificadores_columnas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('unificadores_columnas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('columna_id', false, true);
            $table->bigInteger('columna_nomina_id', false, true)->nullable();
            $table->string('titulo', 50);
            $table->string('tipo_dato', 10);
            $table->integer('indice')->comment('Si es carga Excel: ingresar letra de la columna; si es txt ingresar numero de la columna');
            $table->string('formateo_entrada', 200)->nullable();
            $table->string('formateo_salida', 200)->nullable();
            $table->integer('inicio')->nullable();
            $table->integer('ancho')->nullable()->comment('el numero indica el largo del campo, el cual se puede rellenar');
            $table->string('campo_modelo', 50);
            $table->bigInteger('unificador_archivos_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->index(['columna_id'], 'unificadores_columnas_columna_id_foreign');
            $table->index(['columna_nomina_id'], 'unificadores_columnas_columna_nomina_id_foreign');
            $table->index(['unificador_archivos_id'], 'unificadores_columnas_unificador_archivos_id_foreign');
            $table->index(['user_id'], 'unificadores_columnas_user_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unificadores_columnas');
    }
};
