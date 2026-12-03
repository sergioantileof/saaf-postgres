<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `auditorias_conceptos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('auditorias_conceptos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('titulo', 100);
            $table->enum('tipo_valor', ['unitario', 'multiple', 'texto'])->comment('unitario = radio, multiple = checkbox, texto = input define el tipo de imput a mostrar');
            $table->string('valores', 150)->comment('valores separados por como para generar lista desplegable');
            $table->string('valor_default', 30)->nullable();
            $table->enum('obligatorio', ['1', '2'])->default('1')->comment('1 = no ; 2 = si');
            $table->bigInteger('auditoria_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['auditoria_id'], 'auditorias_conceptos_auditoria_id_foreign');
            $table->index(['estado_id'], 'auditorias_conceptos_estado_id_foreign');
            $table->index(['cobro_id'], 'auditorias_conceptos_cobro_id_foreign');
            $table->index(['user_id'], 'auditorias_conceptos_user_id_foreign');
            $table->index(['empresa_id'], 'idx_auditorias_conceptos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias_conceptos');
    }
};
