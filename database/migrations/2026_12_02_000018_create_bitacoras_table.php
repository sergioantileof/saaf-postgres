<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `bitacoras` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('bitacoras', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('bitacora_tipo_id', false, true);
            $table->string('categoria', 50)->comment('carga debito, carga crédito, generar archivo debito');
            $col = $table->timestamp('fecha')->useCurrent();
            if ($mysql) {
                $col->useCurrentOnUpdate();
            }
            $table->string('glosa', 255)->comment('Se define un inicio genérico con parámetros');
            $table->string('parametro1', 255)->nullable()->comment('período, póliza, documento, email, cotrato, glosa banco, etc');
            $table->string('parametro2', 120)->nullable();
            $table->string('parametro3', 60)->nullable();
            $table->string('parametro4', 60)->nullable();
            $table->bigInteger('rut')->nullable();
            $table->text('texto')->nullable();
            $table->string('seguimiento_accion', 50)->nullable();
            $table->date('seguimiento_fecha')->nullable();
            $table->integer('seguimiento_estado')->nullable()->comment('20=programado ; 21=reprogramado ; 22=iniciado ; 23=gestionado ; 24=cancelado');
            $table->string('clasificacion', 30)->nullable();
            $table->string('modulo', 25);
            $table->bigInteger('modulo_id')->nullable();
            $table->string('modulo_type', 255);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'bitacoras_user_id_foreign');
            $table->index(['cobro_id'], 'bitacoras_cobro_id_foreign');
            $table->index(['empresa_id'], 'bitacoras_empresa_id_foreign');
            $table->index(['bitacora_tipo_id'], 'bitacoras_bitacora_tipo_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacoras');
    }
};
