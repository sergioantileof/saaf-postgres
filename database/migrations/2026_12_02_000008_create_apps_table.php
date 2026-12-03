<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `apps` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('apps', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 150);
            $table->enum('tipo', ['json-n-0', 'json-n-1', 'json-n-2', 'unico'])->nullable();
            $table->string('campo_key', 20)->nullable();
            $table->string('campo_valores', 80)->nullable();
            $table->string('key', 150);
            $table->text('valor')->comment('email o número de teléfono');
            $table->string('url', 100)->nullable();
            $table->bigInteger('appsable_id', false, true)->nullable();
            $table->string('appsable_type', 150)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'apps_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_apps_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
