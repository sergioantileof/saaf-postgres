<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `call_transcripts` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('call_transcripts', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('call_id', false, true);
            $table->integer('sequence', false, true);
            $table->string('speaker', 10);
            $table->text('content');
            $table->decimal('confidence', 5, 4)->nullable();
            $table->smallInteger('step', false, true)->nullable();
            $table->timestamp('spoken_at')->nullable();
            $table->timestamps();
            $table->unique(['call_id', 'sequence'], 'call_transcripts_call_id_sequence_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_transcripts');
    }
};
