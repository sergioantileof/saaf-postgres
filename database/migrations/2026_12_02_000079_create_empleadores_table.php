<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `empleadores` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('empleadores', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('razon_social', 220);
            $table->integer('rut')->nullable();
            $table->string('dv', 1)->nullable();
            $table->string('encargado', 100)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->index(['estado_id'], 'empleadores_estado_id_foreign');
            $table->index(['empresa_id'], 'empleadores_empresa_id_foreign');
            $table->index(['cobro_id'], 'empleadores_cobro_id_foreign');
            $table->index(['rut'], 'empleadores_rut_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleadores');
    }
};
