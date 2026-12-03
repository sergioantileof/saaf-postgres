<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `agenda_proceso_detalles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('agenda_proceso_detalles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('agenda_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->string('titulo', 150);
            $table->longText('mensaje')->nullable();
            $table->string('categoria', 50);
            $table->timestamps();
            $table->index(['agenda_id'], 'agenda_proceso_detalles_agenda_id_foreign');
            $table->index(['estado_id'], 'agenda_proceso_detalles_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_proceso_detalles');
    }
};
