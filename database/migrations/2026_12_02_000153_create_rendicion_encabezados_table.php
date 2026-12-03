<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `rendicion_encabezados` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('rendicion_encabezados', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('rendicion_recaudador_id', false, true)->nullable();
            $table->string('archivo', 255);
            $table->string('proceso', 50)->default('');
            $table->string('categoria', 50)->default('');
            $table->date('fecha');
            $table->bigInteger('total');
            $table->bigInteger('cantidad');
            $table->bigInteger('total_cuadrado')->nullable();
            $table->bigInteger('cantidad_cuadrado')->nullable();
            $table->string('comentario', 250)->nullable();
            $col = $table->timestamp('fecha_carga')->useCurrent();
            if ($mysql) {
                $col->useCurrentOnUpdate();
            }
            $table->timestamp('fecha_cierre')->nullable();
            $table->integer('sla')->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['estado_id'], 'rendicion_encabezados_estado_id_foreign');
            $table->index(['user_id'], 'rendicion_encabezados_user_id_foreign');
            $table->index(['empresa_id'], 'idx_rendicion_encabezados_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendicion_encabezados');
    }
};
