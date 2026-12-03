<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_mapping_profiles` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_mapping_profiles', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('nombre', 120);
            $table->string('descripcion', 500)->nullable();
            $table->string('patron_titulo', 255)->nullable();
            $table->boolean('es_predeterminada')->default(0);
            $table->boolean('activo')->default(1);
            $table->bigInteger('updated_by', false, true)->nullable();
            $table->timestamps();
            $table->index(['updated_by'], 'form_mapping_profiles_updated_by_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_mapping_profiles');
    }
};
