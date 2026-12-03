<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `bovedas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('bovedas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 70)->nullable();
            $table->string('subtitulo', 70)->nullable();
            $table->string('tipo', 150);
            $table->string('url_externa', 255)->nullable();
            $table->string('cliente_key', 150);
            $table->text('secret_key');
            $table->integer('expira_en')->nullable();
            $table->dateTime('expira_fecha')->nullable();
            $table->integer('limit')->nullable();
            $table->bigInteger('user_id', false, true)->nullable();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['user_id'], 'bovedas_user_id_foreign');
            $table->index(['empresa_id'], 'idx_bovedas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bovedas');
    }
};
