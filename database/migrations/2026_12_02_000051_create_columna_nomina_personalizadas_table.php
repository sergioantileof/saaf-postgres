<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `columna_nomina_personalizadas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('columna_nomina_personalizadas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('modulo', 20);
            $table->enum('tipo', ['entrada', 'salida', 'respuesta'])->default('entrada');
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('columna_id', false, true)->nullable();
            $table->integer('indice')->comment('Si es carga Excel: ingresar letra de la columna; si es txt ingresar numero de la columna');
            $table->string('titulo', 45);
            $table->string('formato', 120)->nullable()->comment('formatos como fecha, rellenos con 0 u otro caracter');
            $table->enum('origen', ['base', 'fijo'])->default('base');
            $table->string('valor_fijo', 30)->nullable();
            $table->integer('ancho')->nullable()->comment('el numero indica el largo del campo, el cual se puede rellenar');
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1)->comment('1=activo ; 3=inactivo');
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['user_id'], 'columna_nomina_personalizadas_user_id_foreign');
            $table->index(['cobro_id'], 'columna_nomina_personalizadas_cobro_id_foreign');
            $table->index(['columna_id'], 'columna_nomina_personalizadas_columna_id_foreign');
            $table->index(['empresa_id'], 'idx_columna_nomina_personalizadas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('columna_nomina_personalizadas');
    }
};
