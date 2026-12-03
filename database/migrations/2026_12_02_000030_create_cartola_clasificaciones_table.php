<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cartola_clasificaciones` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cartola_clasificaciones', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('metodo', 15)->comment('inicia, contiene');
            $table->string('valor', 30)->comment('ejemplo: inicia = 0, contiene = transf');
            $table->string('clasificar', 30);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['empresa_id'], 'idx_cartola_clasificaciones_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cartola_clasificaciones');
    }
};
