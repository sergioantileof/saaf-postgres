<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `templates` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('templates', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('tipo', 25);
            $table->string('nombre', 80);
            $table->text('observacion')->nullable();
            $table->enum('origen_contenido', ['archivo', 'texto', 'template']);
            $table->string('archivo', 100)->nullable();
            $table->mediumText('texto')->nullable();
            $table->enum('publico', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('proceso_id', false, true)->nullable();
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['proceso_id'], 'templates_proceso_id_foreign');
            $table->index(['cobro_id'], 'templates_cobro_id_foreign');
            $table->index(['estado_id'], 'templates_estado_id_foreign');
            $table->index(['user_id'], 'templates_user_id_foreign');
            $table->index(['empresa_id'], 'idx_templates_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
