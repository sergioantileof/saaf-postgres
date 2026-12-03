<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `link_grupos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('link_grupos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->bigInteger('link_id', false, true);
            $table->bigInteger('poliza_grupo_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['link_id'], 'link_grupos_link_id_foreign');
            $table->index(['poliza_grupo_id'], 'link_grupos_poliza_grupo_id_foreign');
            $table->index(['estado_id'], 'link_grupos_estado_id_foreign');
            $table->index(['empresa_id'], 'idx_link_grupos_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('link_grupos');
    }
};
