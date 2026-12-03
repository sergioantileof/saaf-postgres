<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `call_cases` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('call_cases', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('uuid', 36);
            $table->bigInteger('call_script_id', false, true)->nullable();
            $table->bigInteger('debtor_id', false, true)->nullable();
            $table->string('debtor_name', 200);
            $table->string('debtor_rut', 15);
            $table->string('phone', 20);
            $table->decimal('amount_due', 15, 2)->default(0.00);
            $table->date('due_date')->nullable();
            $table->string('document_ref', 60)->nullable();
            $table->json('variables')->nullable();
            $table->string('status', 30)->default('pending');
            $table->smallInteger('priority')->default(0);
            $table->smallInteger('attempts', false, true)->default(0);
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('next_attempt_at')->nullable();
            $table->string('last_outcome', 40)->nullable();
            $table->boolean('legal_hold')->default(0);
            $table->text('notes')->nullable();
            $table->bigInteger('created_by', false, true)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->unique(['uuid'], 'call_cases_uuid_unique');
            $table->index(['call_script_id'], 'call_cases_call_script_id_foreign');
            $table->index(['status', 'next_attempt_at', 'priority'], 'call_cases_status_next_attempt_at_priority_index');
            $table->index(['debtor_id'], 'call_cases_debtor_id_index');
            $table->index(['debtor_rut'], 'call_cases_debtor_rut_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_cases');
    }
};
