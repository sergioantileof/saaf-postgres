<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_document_reviews` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_document_reviews', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_document_id', false, true);
            $table->tinyInteger('numero', false, true);
            $table->tinyInteger('de', false, true);
            $table->bigInteger('user_id', false, true)->nullable();
            $table->string('estado', 20)->default('cerrada');
            $table->integer('campos_modificados', false, true)->default(0);
            $table->integer('alertas_pendientes', false, true)->default(0);
            $table->text('comentario')->nullable();
            $table->boolean('final')->default(0);
            $table->timestamp('cerrada_at')->nullable();
            $table->timestamps();
            $table->index(['user_id'], 'form_document_reviews_user_id_foreign');
            $table->index(['form_document_id', 'estado'], 'form_document_reviews_form_document_id_estado_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_document_reviews');
    }
};
