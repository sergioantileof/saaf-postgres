<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `poliza_grupos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('poliza_grupos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('poliza_id', false, true)->nullable();
            $table->string('codigo', 25)->nullable();
            $table->string('plan', 25)->nullable();
            $table->string('grupo', 30);
            $table->integer('codigo_fecu')->nullable();
            $table->string('cobertura_codigo', 30);
            $table->string('cobertura_titulo', 70);
            $table->bigInteger('capital')->nullable()->default(0);
            $table->double('capital_tope')->nullable();
            $table->decimal('prima', 10, 4)->unsigned()->nullable();
            $table->decimal('prorrateo', 7, 4)->nullable()->default(0.0000);
            $table->string('prorrateo_matriz', 250)->nullable();
            $table->integer('edad_hijo_maxima')->nullable();
            $table->integer('edad_ingreso')->nullable();
            $table->integer('edad_permanencia')->nullable();
            $table->integer('edad_permanencia_dias')->nullable();
            $table->string('subgrupo', 50)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'poliza_grupos_estado_id_foreign');
            $table->index(['cobro_id'], 'poliza_grupos_cobro_id_foreign');
            $table->index(['empresa_id'], 'idx_poliza_grupos_empresa_id');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `poliza_grupos` MODIFY `capital_tope` double(10,2) DEFAULT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('poliza_grupos');
    }
};
