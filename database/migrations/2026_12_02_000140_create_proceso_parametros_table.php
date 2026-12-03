<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `proceso_parametros` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('proceso_parametros', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('proceso_seleccionado_id', false, true);
            $col = $table->longText('campos');
            if ($mysql) {
                $col->collation('utf8mb4_bin');
            }
            $table->date('fecha')->nullable();
            $table->time('hora')->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['proceso_seleccionado_id'], 'proceso_parametros_proceso_seleccionado_id_foreign');
            $table->index(['estado_id'], 'proceso_parametros_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_proceso_parametros_empresa_id');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `proceso_parametros` ADD CONSTRAINT `proceso_parametros_chk_1` CHECK (json_valid(`campos`))');
        } else {
            // PostgreSQL: equivalente.
            DB::statement('ALTER TABLE "proceso_parametros" ADD CONSTRAINT "proceso_parametros_chk_1" CHECK ("campos" IS NULL OR "campos"::jsonb IS NOT NULL)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('proceso_parametros');
    }
};
