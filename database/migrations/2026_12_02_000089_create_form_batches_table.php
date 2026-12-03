<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_batches` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_batches', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('uuid', 36);
            $table->string('name', 255)->nullable();
            $table->string('source', 30)->default('web');
            $table->string('status', 30)->default('borrador');
            $table->integer('total_documents', false, true)->default(0);
            $table->integer('processed_documents', false, true)->default(0);
            $table->integer('failed_documents', false, true)->default(0);
            $table->string('bus_batch_id', 255)->nullable();
            $table->string('json_path', 255)->nullable();
            $table->bigInteger('user_id', false, true)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->unique(['uuid'], 'form_batches_uuid_unique');
            $table->index(['user_id'], 'form_batches_user_id_foreign');
            $table->index(['status'], 'form_batches_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_batches');
    }
};
