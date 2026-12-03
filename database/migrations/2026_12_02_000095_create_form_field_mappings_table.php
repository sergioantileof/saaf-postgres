<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_field_mappings` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_field_mappings', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('form_mapping_profile_id', false, true);
            $table->bigInteger('deuda_campo_id', false, true);
            $table->string('form_key', 500);
            $table->string('form_key_normalizada', 500);
            $table->string('extraer', 20)->default('completo');
            $table->boolean('obligatorio')->default(0);
            $table->json('reglas')->nullable();
            $table->integer('orden', false, true)->default(0);
            $table->timestamps();
            $table->unique(['form_mapping_profile_id', 'form_key_normalizada', 'deuda_campo_id'], 'form_field_mappings_unique');
            $table->index(['deuda_campo_id'], 'form_field_mappings_deuda_campo_id_foreign');
            $table->index(['form_mapping_profile_id', 'orden'], 'form_field_mappings_form_mapping_profile_id_orden_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_field_mappings');
    }
};
