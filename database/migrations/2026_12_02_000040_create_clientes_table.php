<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `clientes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('clientes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('nombres', 120);
            $table->string('apellidos', 120)->nullable();
            $table->string('apellido_materno', 60)->nullable();
            $table->integer('rut')->nullable();
            $table->string('dv', 1)->nullable();
            $table->string('codigo', 50)->nullable();
            $table->enum('tipo_persona', ['natural', 'juridica'])->default('natural');
            $table->enum('nuevos_contactos', ['0', '1'])->default('0');
            $table->enum('contacto_cel', ['0', '1'])->default('1');
            $table->enum('contacto_sms', ['0', '1'])->default('1');
            $table->enum('contacto_wsp', ['0', '1'])->default('1');
            $table->enum('contacto_email', ['0', '1'])->default('1');
            $table->string('sexo_codigo', 5)->nullable();
            $table->string('sexo', 5)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('codigo_pais', 10)->nullable();
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->timestamps();
            $table->index(['empresa_id'], 'clientes_empresa_id_foreign');
            $table->index(['cobro_id'], 'clientes_cobro_id_foreign');
            $table->index(['rut'], 'clientes_rut_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
