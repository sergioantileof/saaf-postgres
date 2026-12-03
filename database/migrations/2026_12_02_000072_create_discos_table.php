<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `discos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('discos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('proceso_id', false, true);
            $table->enum('driver', ['sftp', 's3']);
            $table->string('ruta', 150)->nullable();
            $table->string('key', 150)->nullable();
            $table->text('clave')->nullable();
            $table->string('nombre', 50)->nullable();
            $table->string('region', 40)->nullable();
            $table->string('url', 150)->nullable();
            $table->integer('puerto')->nullable();
            $table->integer('tiempo')->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'discos_estado_id_foreign');
            $table->index(['proceso_id'], 'discos_proceso_id_foreign');
            $table->index(['empresa_id'], 'idx_discos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discos');
    }
};
