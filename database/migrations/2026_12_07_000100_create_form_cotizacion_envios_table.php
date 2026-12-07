<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_cotizacion_envios`: cada envío del JSON Cotización a la API Emisión Póliza
 * (Cotizacion/guardar-partner). Un registro por intento: resultado HTTP, mensaje y el JSON enviado.
 * Compatible con MySQL y PostgreSQL (lo exclusivo de MySQL se aplica sólo en MySQL).
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_cotizacion_envios', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_document_id', false, true);
            $table->string('identificador_externo', 36);              // GUID enviado (reintentos usan el mismo)
            $table->string('origen', 20);                             // revision | reintento | manual | comando
            $table->string('estado', 20);                             // enviado | rechazado | error | omitido
            $table->smallInteger('http_status')->nullable();
            $table->string('mensaje', 500)->nullable();               // ReasonPhrase o detalle del error
            $table->text('respuesta')->nullable();                    // cuerpo de la respuesta (recortado)
            $table->longText('payload')->nullable();                  // JSON enviado (datos personales: no se escribe en logs)
            $table->integer('errores_json', false, true)->default(0); // cantidad de avisos del armado
            $table->integer('duracion_ms', false, true)->nullable();
            $table->bigInteger('user_id', false, true)->nullable();
            $table->timestamps();

            $table->index(['form_document_id', 'id'], 'form_cotizacion_envios_documento_index');
            $table->index(['estado'], 'form_cotizacion_envios_estado_index');
            $table->foreign('form_document_id', 'form_cotizacion_envios_documento_foreign')
                ->references('id')->on('form_documents')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_cotizacion_envios');
    }
};
