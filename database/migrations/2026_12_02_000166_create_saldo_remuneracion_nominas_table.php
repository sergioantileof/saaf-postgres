<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `saldo_remuneracion_nominas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('saldo_remuneracion_nominas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('tipo_registro', 1);
            $table->char('codigo_prioridad', 2);
            $table->string('destino', 10);
            $table->string('origen', 10);
            $table->date('fecha_creacion_archivo')->nullable();
            $table->time('hora_creacion_archivo');
            $table->char('modificador_identificador_archivo', 1);
            $table->char('tamano_registro', 3);
            $table->integer('registros_por_bloque');
            $table->char('codigo_formato', 1);
            $table->string('nombre_destino', 30);
            $table->string('nombre_origen', 30);
            $table->string('codigo_referencia', 30);
            $table->string('archivo', 50);
            $table->string('archivo_carga', 40);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_remuneracion_nominas');
    }
};
