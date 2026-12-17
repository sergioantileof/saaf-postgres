<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Reserva de edición de un formulario (/digitacion/formularios/{document}).
 *
 * Una fila por documento (índice único): el usuario que lo tiene tomado y hasta cuándo.
 * token identifica la pestaña que la renovó por última vez: al cerrar una pestaña antigua
 * no se libera la reserva que otra pestaña (o la misma página recargada) ya renovó.
 * Si en ese plazo no registra cambios, la reserva vence y otro usuario puede tomarlo.
 * Compatible con MySQL 8 y PostgreSQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_document_reservas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_document_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->string('token', 36)->nullable();         // página (pestaña) que la tomó o renovó por última vez
            $table->timestamp('tomado_at')->nullable();      // cuándo lo tomó este usuario
            $table->timestamp('actividad_at')->nullable();   // último cambio registrado
            $table->timestamp('expira_at')->nullable();      // se libera si no hay cambios hasta esta hora
            $table->timestamps();

            $table->unique(['form_document_id'], 'form_document_reservas_documento_unique');
            $table->index(['user_id'], 'form_document_reservas_user_id_index');
            $table->foreign('form_document_id', 'form_document_reservas_documento_foreign')
                ->references('id')->on('form_documents')->onDelete('cascade');
            $table->foreign('user_id', 'form_document_reservas_user_id_foreign')
                ->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_document_reservas');
    }
};
