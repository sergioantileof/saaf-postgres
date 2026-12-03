<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_fields` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_fields', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_document_id', false, true);
            $table->smallInteger('page_number', false, true)->default(1);
            $table->integer('position', false, true)->default(0);
            $table->string('key', 500);
            $table->text('value')->nullable();
            $table->string('key_type', 20)->nullable();
            $table->string('search_value', 191)->nullable();
            $table->string('catalogo', 60)->nullable();
            $table->string('catalogo_id', 60)->nullable();
            $table->string('catalogo_glosa', 60)->nullable();
            $table->string('catalogo_metodo', 20)->nullable();
            $table->decimal('catalogo_score', 4, 3)->nullable();
            $table->string('original_key', 500)->nullable();
            $table->text('original_value')->nullable();
            $table->decimal('confidence', 4, 3)->nullable();
            $table->boolean('legible')->default(1);
            $table->string('notes', 1000)->nullable();
            $table->boolean('is_edited')->default(0);
            $table->boolean('is_manual')->default(0);
            $table->bigInteger('edited_by', false, true)->nullable();
            $table->timestamp('edited_at')->nullable();
            $table->timestamps();
            $table->index(['edited_by'], 'form_fields_edited_by_foreign');
            $table->index(['form_document_id', 'page_number', 'position'], 'form_fields_form_document_id_page_number_position_index');
            $table->index(['key'], 'form_fields_key_index');
            $table->index(['key_type', 'search_value'], 'form_fields_key_type_search_value_idx');
            $table->index(['search_value'], 'form_fields_search_value_idx');
            $table->index(['form_document_id', 'catalogo'], 'form_fields_form_document_id_catalogo_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
