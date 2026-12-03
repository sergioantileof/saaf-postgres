<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `bases` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('bases', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 50);
            $table->string('proceso', 50);
            $table->string('archivo_default', 80)->nullable();
            $table->enum('var_fecha', ['0', '1'])->nullable()->default('0');
            $table->enum('var_hora', ['0', '1'])->nullable()->default('0');
            $table->enum('var_archivo', ['0', '1'])->nullable()->default('1');
            $table->enum('var_periodo', ['0', '1'])->nullable()->default('1');
            $table->enum('var_fecha_entrega', ['0', '1'])->nullable()->default('0');
            $table->enum('var_parametro1', ['0', '1'])->nullable()->default('0');
            $table->enum('var_parametro2', ['0', '1'])->nullable()->default('0');
            $table->enum('var_parametro3', ['0', '1'])->nullable()->default('0');
            $table->enum('var_user_asigna_id', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'bases_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_bases_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bases');
    }
};
