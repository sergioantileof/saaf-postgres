<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `call_conclusions` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('call_conclusions', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('call_id', false, true);
            $table->bigInteger('call_case_id', false, true);
            $table->string('outcome', 40);
            $table->text('summary');
            $table->string('customer_sentiment', 20)->nullable();
            $table->decimal('promised_amount', 15, 2)->nullable();
            $table->date('promised_date')->nullable();
            $table->boolean('requires_human_followup')->default(0);
            $table->text('followup_reason')->nullable();
            $table->json('key_points')->nullable();
            $table->decimal('confidence', 4, 3)->nullable();
            $table->string('model', 60)->nullable();
            $table->json('raw_response')->nullable();
            $table->bigInteger('reviewed_by', false, true)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('reviewer_notes')->nullable();
            $table->timestamps();
            $table->unique(['call_id'], 'call_conclusions_call_id_unique');
            $table->index(['call_case_id'], 'call_conclusions_call_case_id_foreign');
            $table->index(['outcome'], 'call_conclusions_outcome_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_conclusions');
    }
};
