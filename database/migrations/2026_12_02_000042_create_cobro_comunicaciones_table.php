<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cobro_comunicaciones` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cobro_comunicaciones', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('template_id', false, true);
            $table->enum('tipo', ['sms', 'email', 'wsp']);
            $table->enum('evento', ['inicial', 'leído', 'no leído']);
            $table->enum('secuencia', ['1', '2', '3', '4', '5']);
            $table->integer('tiempo')->default(0)->comment('tiempo en días');
            $table->text('observacion')->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cobro_id'], 'cobro_comunicaciones_cobro_id_foreign');
            $table->index(['template_id'], 'cobro_comunicaciones_template_id_foreign');
            $table->index(['estado_id'], 'cobro_comunicaciones_estado_id_foreign');
            $table->index(['user_id'], 'cobro_comunicaciones_user_id_foreign');
            $table->index(['empresa_id'], 'idx_cobro_comunicaciones_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cobro_comunicaciones');
    }
};
