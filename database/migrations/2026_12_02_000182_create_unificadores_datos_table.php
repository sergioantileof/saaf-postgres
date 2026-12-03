<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `unificadores_datos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('unificadores_datos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';
            }

            $table->id();
            $table->date('fecha');
            $table->string('ciclo', 150);
            $table->string('codigo', 25);
            $table->string('archivo', 150);
            $table->string('atributo_01', 40)->nullable();
            $table->string('atributo_02', 40)->nullable();
            $table->string('atributo_03', 40)->nullable();
            $table->string('atributo_04', 40)->nullable();
            $table->string('atributo_05', 40)->nullable();
            $table->string('atributo_06', 40)->nullable();
            $table->string('atributo_07', 40)->nullable();
            $table->string('atributo_08', 40)->nullable();
            $table->string('atributo_09', 40)->nullable();
            $table->string('atributo_10', 40)->nullable();
            $table->string('atributo_11', 40)->nullable();
            $table->string('atributo_12', 40)->nullable();
            $table->string('atributo_13', 40)->nullable();
            $table->string('atributo_14', 40)->nullable();
            $table->string('atributo_15', 40)->nullable();
            $table->string('atributo_16', 40)->nullable();
            $table->string('atributo_17', 40)->nullable();
            $table->string('atributo_18', 40)->nullable();
            $table->string('atributo_19', 40)->nullable();
            $table->string('atributo_20', 40)->nullable();
            $table->string('atributo_21', 40)->nullable();
            $table->string('atributo_22', 40)->nullable();
            $table->string('atributo_23', 40)->nullable();
            $table->string('atributo_24', 40)->nullable();
            $table->string('atributo_25', 40)->nullable();
            $table->string('atributo_26', 40)->nullable();
            $table->string('atributo_27', 40)->nullable();
            $table->string('atributo_28', 40)->nullable();
            $table->string('atributo_29', 40)->nullable();
            $table->string('atributo_30', 40)->nullable();
            $table->string('atributo_31', 40)->nullable();
            $table->string('atributo_32', 40)->nullable();
            $table->string('atributo_33', 40)->nullable();
            $table->string('atributo_34', 40)->nullable();
            $table->string('atributo_35', 40)->nullable();
            $table->string('atributo_36', 40)->nullable();
            $table->string('atributo_37', 40)->nullable();
            $table->string('atributo_38', 40)->nullable();
            $table->string('atributo_39', 40)->nullable();
            $table->string('atributo_40', 40)->nullable();
            $table->string('atributo_41', 40)->nullable();
            $table->string('atributo_42', 40)->nullable();
            $table->string('atributo_43', 40)->nullable();
            $table->string('atributo_44', 40)->nullable();
            $table->string('atributo_45', 40)->nullable();
            $table->string('atributo_46', 40)->nullable();
            $table->string('atributo_47', 40)->nullable();
            $table->string('atributo_48', 40)->nullable();
            $table->string('atributo_49', 40)->nullable();
            $table->string('atributo_50', 40)->nullable();
            $table->string('atributo_51', 40)->nullable();
            $table->string('atributo_52', 40)->nullable();
            $table->string('atributo_53', 40)->nullable();
            $table->string('atributo_54', 40)->nullable();
            $table->string('atributo_55', 40)->nullable();
            $table->string('atributo_56', 40)->nullable();
            $table->string('atributo_57', 40)->nullable();
            $table->string('atributo_58', 40)->nullable();
            $table->string('atributo_59', 40)->nullable();
            $table->string('atributo_60', 40)->nullable();
            $table->string('atributo_61', 100)->nullable();
            $table->string('atributo_62', 100)->nullable();
            $table->string('atributo_63', 100)->nullable();
            $table->string('atributo_64', 100)->nullable();
            $table->string('atributo_65', 100)->nullable();
            $table->string('atributo_66', 100)->nullable();
            $table->string('atributo_67', 100)->nullable();
            $table->string('atributo_68', 100)->nullable();
            $table->string('atributo_69', 100)->nullable();
            $table->string('atributo_70', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unificadores_datos');
    }
};
