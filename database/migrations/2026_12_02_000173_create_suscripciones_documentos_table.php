<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `suscripciones_documentos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('suscripciones_documentos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 255)->nullable();
            $table->string('ruta', 255)->nullable();
            $table->string('url', 255)->nullable();
            $table->string('tipo', 30)->nullable();
            $table->bigInteger('suscripcion_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['suscripcion_id'], 'suscripciones_documentos_suscripcion_id_foreign');
            $table->index(['estado_id'], 'suscripciones_documentos_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_suscripciones_documentos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones_documentos');
    }
};
