<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `notificacions` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('notificacions', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $col = $table->timestamp('fecha')->useCurrent();
            if ($mysql) {
                $col->useCurrentOnUpdate();
            }
            $table->text('texto');
            $table->enum('canal', ['email', 'whatsapp', 'sms']);
            $table->bigInteger('deuda_id', false, true)->nullable();
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['deuda_id'], 'notificacions_deuda_id_foreign');
            $table->index(['user_id'], 'notificacions_user_id_foreign');
            $table->index(['empresa_id'], 'idx_notificacions_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacions');
    }
};
