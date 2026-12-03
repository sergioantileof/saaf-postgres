<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `call_scripts` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('call_scripts', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('name', 150);
            $table->string('code', 60);
            $table->string('description', 255)->nullable();
            $table->string('mode', 20)->default('script');
            $table->text('body');
            $table->json('questions')->nullable();
            $table->text('closing_message');
            $table->text('conversation_instructions')->nullable();
            $table->string('voice', 60)->nullable();
            $table->string('language', 10)->nullable();
            $table->boolean('is_active')->default(1);
            $table->integer('version', false, true)->default(1);
            $table->bigInteger('created_by', false, true)->nullable();
            $table->bigInteger('updated_by', false, true)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->unique(['code'], 'call_scripts_code_unique');
            $table->index(['is_active', 'mode'], 'call_scripts_is_active_mode_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_scripts');
    }
};
