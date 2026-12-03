<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_document_pages` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_document_pages', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_document_id', false, true);
            $table->smallInteger('page_number', false, true);
            $table->string('disk', 50);
            $table->string('path', 255);
            $table->integer('width', false, true)->nullable();
            $table->integer('height', false, true)->nullable();
            $table->timestamps();
            $table->unique(['form_document_id', 'page_number'], 'form_document_pages_form_document_id_page_number_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_document_pages');
    }
};
