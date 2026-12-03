<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `reportes` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('reportes', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->enum('modulo', ['sin clasificar', 'rendiciones', 'apps', 'deudas', 'usuarios', 'nóminas', 'notificaciones', 'clientes', 'contactos', 'bitacora', 'creditos', 'cajas', 'glosas']);
            $table->string('titulo', 100);
            $table->longText('tabla');
            $table->text('campos')->nullable();
            $table->string('parametro1', 20)->nullable();
            $table->string('operador1', 4)->nullable()->comment('= ; >= ; <=');
            $table->string('tipo_dato1', 10)->nullable()->comment('numero, texto');
            $table->string('parametro2', 20)->nullable();
            $table->string('operador2', 4)->nullable()->comment('= ; >= ; <=');
            $table->string('tipo_dato2', 10)->nullable()->comment('numero, texto');
            $table->string('parametro3', 20)->nullable();
            $table->string('operador3', 4)->nullable()->comment('= ; >= ; <=');
            $table->string('tipo_dato3', 10)->nullable()->comment('numero, texto');
            $table->string('parametro4', 20)->nullable();
            $table->string('operador4', 4)->nullable()->comment('= ; >= ; <=');
            $table->string('tipo_dato4', 10)->nullable()->comment('numero, texto');
            $table->string('parametro5', 20)->nullable();
            $table->string('operador5', 4)->nullable()->comment('= ; >= ; <=');
            $table->string('tipo_dato5', 10)->nullable()->comment('numero, texto');
            $table->longText('sql')->nullable();
            $table->text('variables')->nullable();
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('estado_id', false, true);
            $table->timestamps();
            $table->index(['user_id'], 'reportes_user_id_foreign');
            $table->index(['cobro_id'], 'reportes_cobro_id_foreign');
            $table->index(['empresa_id'], 'reportes_empresa_id_foreign');
            $table->index(['estado_id'], 'reportes_estado_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
