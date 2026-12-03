<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `calls` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('calls', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('uuid', 36);
            $table->bigInteger('call_case_id', false, true);
            $table->bigInteger('call_script_id', false, true)->nullable();
            $table->string('mode', 20)->default('script');
            $table->string('twilio_call_sid', 64)->nullable();
            $table->string('status', 20)->default('queued');
            $table->string('answered_by', 30)->nullable();
            $table->string('from_number', 20)->nullable();
            $table->string('to_number', 20);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_seconds', false, true)->nullable();
            $table->string('recording_sid', 64)->nullable();
            $table->string('recording_url', 500)->nullable();
            $table->integer('recording_duration', false, true)->nullable();
            $table->smallInteger('current_step', false, true)->default(0);
            $table->smallInteger('customer_turns', false, true)->default(0);
            $table->text('rendered_script')->nullable();
            $table->string('error_code', 20)->nullable();
            $table->text('error_message')->nullable();
            $table->boolean('concluded')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['uuid'], 'calls_uuid_unique');
            $table->unique(['twilio_call_sid'], 'calls_twilio_call_sid_unique');
            $table->index(['call_script_id'], 'calls_call_script_id_foreign');
            $table->index(['call_case_id', 'created_at'], 'calls_call_case_id_created_at_index');
            $table->index(['status', 'created_at'], 'calls_status_created_at_index');
            $table->index(['answered_at'], 'calls_answered_at_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calls');
    }
};
