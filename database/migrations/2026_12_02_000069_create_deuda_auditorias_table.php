<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `deuda_auditorias` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('deuda_auditorias', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('key', 255);
            $table->string('categoria', 255)->comment('persona, empresa');
            $table->string('clasificacion', 255);
            $table->integer('rut');
            $table->string('nombres', 200);
            $table->string('poliza', 25)->comment('agregar poliza, identificador, contrato, etc');
            $table->date('periodo');
            $table->double('total_subanterior')->nullable();
            $table->double('total_anterior')->nullable();
            $table->double('total_actual')->nullable();
            $table->double('porcentaje')->nullable();
            $table->bigInteger('subnomina_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->timestamps();
            $table->index(['subnomina_id'], 'deuda_auditorias_subnomina_id_foreign');
            $table->index(['cobro_id'], 'deuda_auditorias_cobro_id_foreign');
            $table->index(['empresa_id'], 'deuda_auditorias_empresa_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deuda_auditorias');
    }
};
