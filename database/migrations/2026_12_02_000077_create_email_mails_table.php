<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `email_mails` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('email_mails', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('uid')->nullable();
            $table->string('mensaje_id', 255)->nullable();
            $table->string('tipo', 5)->nullable();
            $table->string('nombre', 255)->nullable();
            $table->string('usuario', 255)->nullable();
            $table->string('host', 255)->nullable();
            $table->string('mail', 255)->nullable();
            $table->bigInteger('email_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->index(['email_id'], 'email_mails_email_id_foreign');
            $table->index(['estado_id'], 'email_mails_estado_id_foreign');
            $table->index(['empresa_id'], 'email_mails_empresa_id_foreign');
            $table->index(['cobro_id'], 'email_mails_cobro_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_mails');
    }
};
