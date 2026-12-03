<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `saldo_remuneracion_empresas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('saldo_remuneracion_empresas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('tipo_registro', 1);
            $table->char('codigo_clase_servicio', 3);
            $table->string('nombre_empresa_originadora', 30);
            $table->string('numero_cuenta_originador', 25);
            $table->integer('rut_empresa_originadora')->nullable();
            $table->char('dv_empresa_originadora', 1)->nullable();
            $table->char('clase_estandar_entrada', 3);
            $table->string('descripcion_operacion', 15);
            $table->date('fecha_descriptiva')->nullable();
            $table->date('fecha_efectiva')->nullable();
            $table->char('fecha_settlement', 3);
            $table->char('estatus_ifo', 1);
            $table->string('identificador_ifo', 10);
            $table->string('codigo_referencia', 30);
            $table->string('numero_de_lote', 10);
            $table->string('archivo', 50);
            $table->string('archivo_carga', 40);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_remuneracion_empresas');
    }
};
