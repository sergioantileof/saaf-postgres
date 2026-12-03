<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `columna_nominas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('columna_nominas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('modulo', 20);
            $table->enum('tipo', ['entrada', 'salida', 'respuesta', 'busqueda', 'reporte', 'grafico', 'rendicion'])->default('entrada');
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('rendicion_recaudador_id', false, true)->nullable();
            $table->bigInteger('columna_id', false, true)->nullable();
            $table->integer('indice')->comment('Si es carga Excel: ingresar letra de la columna; si es txt ingresar numero de la columna');
            $table->string('titulo', 45);
            $table->string('formato', 120)->nullable()->comment('formatos como fecha, rellenos con 0 u otro caracter');
            $table->string('formateo_entrada', 200)->nullable();
            $table->string('formateo_salida', 200)->nullable();
            $table->enum('editable', ['0', '1'])->nullable()->default('1');
            $table->string('hoja_excel', 60)->nullable();
            $table->string('formateo_matriz', 200)->nullable();
            $table->enum('origen', ['base', 'fijo', 'actualizar', 'autollenado', 'digitacion', 'visualizacion', 'base-poliza', 'base-cliente', 'base-recaudador', 'tabla-auxiliar', 'tabla-auxiliar-actualiza', 'actualizar-indice', 'base-historica'])->default('base');
            $table->string('valor_fijo', 30)->nullable();
            $table->string('valor_matriz', 1000)->nullable();
            $table->integer('inicio')->nullable();
            $table->integer('ancho')->nullable()->comment('el numero indica el largo del campo, el cual se puede rellenar');
            $table->string('relleno', 10)->nullable();
            $table->enum('direccion', ['izq', 'der'])->nullable();
            $table->enum('grilla', ['si', 'no'])->default('no');
            $table->enum('key', ['si', 'no'])->default('si');
            $table->enum('key_cuadratura', ['si', 'no'])->default('no');
            $table->enum('nulo', ['no', 'si'])->default('si');
            $table->enum('tipo_input', ['text', 'textarea', 'number', 'date', 'time', 'email', 'select', 'select_multiple', 'radio'])->nullable();
            $table->text('enlace_sql')->nullable();
            $table->string('base_campo', 35)->nullable();
            $table->string('proceso', 80)->nullable();
            $table->bigInteger('columnable_id', false, true);
            $table->string('columnable_type', 30);
            $table->string('categoria', 30)->nullable()->default('empresa');
            $table->string('auxiliar_nombre', 45)->nullable();
            $table->string('auxiliar_campo', 10)->nullable();
            $table->enum('actualizar', ['0', '1'])->nullable()->default('0');
            $table->string('actualizar_campo', 25)->nullable();
            $table->string('campo_cuadratura', 30)->nullable();
            $table->enum('filtro_exportar', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('estado_id', false, true)->default(1)->comment('1=activo ; 3=inactivo');
            $table->timestamps();
            $table->bigInteger('empresa_id', false, true);
            $table->index(['cobro_id'], 'columna_nominas_cobro_id_foreign');
            $table->index(['columna_id'], 'columna_nominas_columna_id_foreign');
            $table->index(['rendicion_recaudador_id'], 'columna_nominas_rendicion_recaudador_id_foreign');
            $table->index(['empresa_id'], 'idx_columna_nominas_empresa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('columna_nominas');
    }
};
