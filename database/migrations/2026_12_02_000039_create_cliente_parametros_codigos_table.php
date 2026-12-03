<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `cliente_parametros_codigos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('cliente_parametros_codigos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('cliente_id', false, true);
            $table->string('codigo_matriz', 25);
            $table->string('codigo_asociado', 25);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('cobro_id', false, true)->comment('asociar a un proceso de nómina');
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cliente_id'], 'cliente_parametros_codigos_cliente_id_foreign');
            $table->index(['estado_id'], 'cliente_parametros_codigos_estado_id_foreign');
            $table->index(['cobro_id'], 'cliente_parametros_codigos_cobro_id_foreign');
            $table->index(['user_id'], 'cliente_parametros_codigos_user_id_foreign');
            $table->index(['empresa_id'], 'idx_cliente_parametros_codigos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_parametros_codigos');
    }
};
