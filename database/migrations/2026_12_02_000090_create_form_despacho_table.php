<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `form_despacho` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('form_despacho', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->char('uuid', 36);
            $table->bigInteger('user_id', false, true);
            $table->integer('cantidad_documentos', false, true);
            $table->timestamps();
            $table->unique(['uuid'], 'form_despacho_uuid_unique');
            $table->index(['user_id'], 'form_despacho_user_id_foreign');
            $table->index(['created_at'], 'form_despacho_created_at_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_despacho');
    }
};
