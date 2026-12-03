<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `comunas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('comunas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }
            $table->comment('Lista de comunas por provincias');

            $table->integer('id')->comment('ID unico de la comuna');
            $table->integer('provincia_id')->comment('ID de la provincia asociada');
            $col = $table->string('titulo', 30)->nullable()->comment('Nombre descriptivo de la comuna');
            if ($mysql) {
                $col->collation('latin1_spanish_ci');
            }
            $table->primary(['id', 'provincia_id']);
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `comunas` MODIFY `id` int NOT NULL AUTO_INCREMENT COMMENT \'ID unico de la comuna\'');
        } else {
            // PostgreSQL: equivalente.
            DB::statement('CREATE SEQUENCE IF NOT EXISTS "comunas_id_seq" OWNED BY "comunas"."id"');
            DB::statement('ALTER TABLE "comunas" ALTER COLUMN "id" SET DEFAULT nextval(\'comunas_id_seq\')');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('comunas');
    }
};
