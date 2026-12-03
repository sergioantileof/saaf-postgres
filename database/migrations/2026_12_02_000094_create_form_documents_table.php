<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_documents` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_documents', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('uuid', 36);
            $table->bigInteger('form_batch_id', false, true);
            $table->string('original_name', 255);
            $table->string('relative_path', 255)->nullable();
            $table->string('disk', 50);
            $table->string('storage_path', 255);
            $table->string('mime_type', 100)->nullable();
            $table->string('extension', 10);
            $table->bigInteger('size_bytes', false, true)->default(0);
            $table->char('checksum', 64)->nullable();
            $table->smallInteger('page_count', false, true)->default(0);
            $table->string('status', 30)->default('pendiente');
            $table->string('form_title', 255)->nullable();
            $table->decimal('min_confidence', 4, 3)->nullable();
            $table->integer('fields_count', false, true)->default(0);
            $table->integer('low_confidence_count', false, true)->default(0);
            $table->text('extraction_notes')->nullable();
            $table->smallInteger('attempts', false, true)->default(0);
            $table->string('model', 100)->nullable();
            $table->integer('input_tokens', false, true)->nullable();
            $table->integer('output_tokens', false, true)->nullable();
            $table->text('error_message')->nullable();
            $table->string('json_path', 255)->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->bigInteger('reviewed_by', false, true)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->tinyInteger('revisiones_requeridas', false, true)->nullable();
            $table->tinyInteger('revisiones_cerradas', false, true)->default(0);
            $table->timestamps();
            $table->unique(['uuid'], 'form_documents_uuid_unique');
            $table->index(['form_batch_id'], 'form_documents_form_batch_id_foreign');
            $table->index(['reviewed_by'], 'form_documents_reviewed_by_foreign');
            $table->index(['created_at'], 'form_documents_created_at_index');
            $table->index(['checksum'], 'form_documents_checksum_index');
            $table->index(['status'], 'form_documents_status_index');
            $table->index(['processed_at', 'status'], 'form_documents_processed_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_documents');
    }
};
