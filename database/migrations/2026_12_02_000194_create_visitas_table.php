<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `visitas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('visitas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('user_id', false, true);
            $table->string('route', 255)->nullable();
            $table->string('uri', 255);
            $table->mediumText('query')->nullable();
            $table->string('ip', 20)->nullable();
            $table->string('navegador', 255)->nullable();
            $table->string('navegador_version', 15)->nullable();
            $table->string('dispositivo', 100)->nullable();
            $table->string('sistema_operativo', 100)->nullable();
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['user_id'], 'visitas_user_id_foreign');
            $table->index(['empresa_id'], 'idx_visitas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
