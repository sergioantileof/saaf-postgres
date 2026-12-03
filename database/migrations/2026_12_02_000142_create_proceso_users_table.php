<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `proceso_users` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('proceso_users', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('proceso_id', false, true)->comment('1=requerimientos ; 2=cartolas');
            $table->bigInteger('email_bandeja_id', false, true)->nullable();
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('procesousersable_id', false, true)->nullable();
            $table->string('procesousersable_type', 150)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['email_bandeja_id'], 'proceso_users_email_bandeja_id_foreign');
            $table->index(['user_id'], 'proceso_users_user_id_foreign');
            $table->index(['estado_id'], 'proceso_users_estado_id_foreign');
            $table->index(['proceso_id'], 'proceso_users_proceso_id_foreign');
            $table->index(['empresa_id'], 'idx_proceso_users_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proceso_users');
    }
};
