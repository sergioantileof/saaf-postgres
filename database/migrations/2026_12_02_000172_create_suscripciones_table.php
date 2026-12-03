<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `suscripciones` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('suscripciones', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('email_user', 120)->nullable();
            $table->enum('proveedor', ['transbank', 'getnet', 'fpay', 'klap', 'google', 'apple', 'epac']);
            $table->integer('codigo_autorizacion')->nullable();
            $table->string('tipo_tarjeta', 50)->nullable();
            $table->string('numero_tarjeta', 30)->nullable();
            $table->bigInteger('cliente_medio_pago_id', false, true);
            $table->integer('codigo_respuesta')->nullable();
            $table->string('usuario', 40)->nullable();
            $table->string('usuario_proveedor', 40)->nullable();
            $table->string('token', 250)->nullable()->comment('token de algún medio de pago');
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cliente_medio_pago_id'], 'suscripciones_cliente_medio_pago_id_foreign');
            $table->index(['user_id'], 'suscripciones_user_id_foreign');
            $table->index(['estado_id'], 'suscripciones_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_suscripciones_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones');
    }
};
