<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `chats_mensajes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('chats_mensajes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->longText('texto')->nullable();
            $table->enum('leido', ['0', '1'])->default('0');
            $table->bigInteger('chat_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('user_asigna_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->index(['chat_id'], 'chats_mensajes_chat_id_foreign');
            $table->index(['user_id'], 'chats_mensajes_user_id_foreign');
            $table->index(['user_asigna_id'], 'chats_mensajes_asigna_id_foreign');
            $table->index(['estado_id'], 'chats_mensajes_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chats_mensajes');
    }
};
