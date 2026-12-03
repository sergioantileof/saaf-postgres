<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `links` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('links', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 150);
            $table->string('slug', 200);
            $table->integer('rut');
            $table->integer('razon_social');
            $table->integer('tipo_vigencia')->comment('1 = inicio ; 2 = fin proceso ; 3 = fin de mes');
            $table->enum('inicio_cobro', ['0', '1', '2'])->comment('0 = mismo mes; 1 = mes siguiente ; 2 = mes subsiguiente');
            $table->enum('cobertura_salud', ['0', '1'])->comment('0 = no; 1 = si');
            $table->enum('cobertura_vida', ['0', '1'])->comment('0 = no; 1 = si');
            $table->date('vigencia');
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'links_user_id_foreign');
            $table->index(['estado_id'], 'links_estado_id_foreign');
            $table->index(['cobro_id'], 'links_cobro_id_foreign');
            $table->index(['empresa_id'], 'links_empresa_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
