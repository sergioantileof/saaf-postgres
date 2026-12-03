<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cartolas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cartolas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('banco_id', false, true);
            $table->string('cta_cte', 30);
            $table->string('ctacte', 30)->nullable();
            $table->enum('cargo_abono', ['A', 'C', 'A,C']);
            $table->string('frecuencia', 30)->comment('LU = 1,MA = 2,MI = 3,JU = 4,VI = 5');
            $table->string('distribucion', 10)->nullable();
            $table->enum('moneda', ['clp', 'usd', 'eur']);
            $table->enum('ejecucion', ['upload', 'sftp', 'api', 's3']);
            $table->enum('formato', ['excel', 'csv', 'txt']);
            $table->text('descripcion');
            $table->double('tolerancia_porcentaje')->nullable()->default(0);
            $table->double('tolerancia_pesos')->nullable()->default(0);
            $table->integer('retroactivo')->nullable()->default(0);
            $table->integer('plazo_sla')->nullable()->default(10);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_cajero_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'cartolas_user_id_foreign');
            $table->index(['empresa_id'], 'cartolas_empresa_id_foreign');
            $table->index(['banco_id'], 'cartolas_banco_id_foreign');
            $table->index(['cobro_id'], 'cartolas_cobro_id_foreign');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `cartolas` MODIFY `tolerancia_porcentaje` double(3,0) DEFAULT \'0\'');
            DB::statement('ALTER TABLE `cartolas` MODIFY `tolerancia_pesos` double(6,0) DEFAULT \'0\'');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('cartolas');
    }
};
