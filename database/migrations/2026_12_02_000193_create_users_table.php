<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `users` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('users', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('name', 255);
            $table->string('lastname', 255)->nullable();
            $table->integer('rut')->nullable();
            $table->char('dv', 1)->nullable();
            $table->string('email', 255);
            $table->string('celular', 255)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255);
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->bigInteger('current_team_id', false, true)->nullable();
            $table->string('profile_photo_path', 2048)->nullable();
            $table->bigInteger('estado_id', false, true)->nullable()->default(1);
            $table->enum('requerimientos', ['0', '1'])->nullable()->default('0');
            $table->text('google2fa_secret')->nullable();
            $table->string('codigo_acceso', 100)->nullable();
            $table->enum('requiere_filtro', ['0', '1'])->nullable()->default('0');
            $table->enum('doble_factor', ['0', '1'])->nullable()->default('0');
            $table->enum('metodo_doble_factor', ['email', 'sms', 'wsp', 'na', 'google'])->nullable()->default('na');
            $table->enum('forzar_password', ['0', '1'])->nullable()->default('1');
            $table->bigInteger('empresa_id', false, true)->nullable()->default(0);
            $table->bigInteger('tipo_persona_id', false, true);
            $table->bigInteger('cargo_id', false, true);
            $table->timestamps();
            $table->unique(['email'], 'users_email_unique');
            $table->index(['empresa_id'], 'users_empresa_id_foreign');
            $table->index(['tipo_persona_id'], 'users_tipo_persona_id_foreign');
            $table->index(['cargo_id'], 'users_cargo_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
