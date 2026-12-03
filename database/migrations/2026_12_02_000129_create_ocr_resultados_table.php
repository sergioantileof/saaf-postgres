<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `ocr_resultados` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('ocr_resultados', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('tipo', 30);
            $table->string('imagen', 100);
            $table->string('block_type', 20);
            $table->string('confidence', 20)->nullable();
            $table->string('text', 255)->nullable();
            $table->double('geometry_width');
            $table->double('geometry_height');
            $table->double('geometry_left');
            $table->double('geometry_top');
            $table->string('id_block_type', 100);
            $table->timestamps();
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `ocr_resultados` MODIFY `geometry_width` double(20,15) NOT NULL');
            DB::statement('ALTER TABLE `ocr_resultados` MODIFY `geometry_height` double(20,15) NOT NULL');
            DB::statement('ALTER TABLE `ocr_resultados` MODIFY `geometry_left` double(20,15) NOT NULL');
            DB::statement('ALTER TABLE `ocr_resultados` MODIFY `geometry_top` double(20,15) NOT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('ocr_resultados');
    }
};
