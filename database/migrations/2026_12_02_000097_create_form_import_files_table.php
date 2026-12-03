<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_import_files` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_import_files', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_batch_id', false, true);
            $table->bigInteger('form_document_id', false, true)->nullable();
            $table->string('source_name', 100);
            $table->string('disk', 50);
            $table->string('source_path', 500);
            $table->string('relative_path', 500);
            $table->string('claimed_path', 500);
            $table->string('final_path', 500)->nullable();
            $table->bigInteger('size_bytes', false, true)->default(0);
            $table->string('status', 20)->default('pendiente');
            $table->text('message')->nullable();
            $table->smallInteger('attempts', false, true)->default(0);
            $table->timestamps();
            $table->index(['form_document_id'], 'form_import_files_form_document_id_foreign');
            $table->index(['status', 'created_at'], 'form_import_files_status_created_at_index');
            $table->index(['form_batch_id'], 'form_import_files_form_batch_id_index');
            $table->index(['created_at'], 'form_import_files_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_import_files');
    }
};
