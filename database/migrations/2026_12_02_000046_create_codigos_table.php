<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `codigos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('codigos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }

            $table->string('codigo', 20);
            $table->string('titulo', 60);
            $table->string('grupo', 25);
            $table->boolean('final')->nullable()->default(0);
            $table->bigInteger('empresa_id', false, true);
            $table->index(['empresa_id'], 'idx_codigos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos');
    }
};
