<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `importadors` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('importadors', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 100);
            $table->string('frecuencia', 10)->comment('LU = 1,MA = 2,MI = 3,JU = 4,VI = 5');
            $table->enum('ejecucion', ['upload', 'sftp', 'api', 's3']);
            $table->enum('formato', ['excel', 'csv', 'txt']);
            $table->enum('modulo', ['deuda', 'creditos', 'emails', 'unificadores']);
            $table->string('ruta_vista', 100)->nullable();
            $table->enum('ruta_parametro', ['0', '1'])->default('0');
            $table->text('descripcion');
            $table->integer('campo_cuenta')->default(0);
            $table->enum('tipo', ['importar', 'exportar'])->default('importar');
            $table->bigInteger('disco_id', false, true)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'importadors_user_id_foreign');
            $table->index(['empresa_id'], 'importadors_empresa_id_foreign');
            $table->index(['disco_id'], 'importadors_disco_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importadors');
    }
};
