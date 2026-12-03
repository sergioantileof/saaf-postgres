<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `deudas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('deudas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('key', 255)->nullable();
            $table->string('poliza', 35)->nullable()->comment('agregar poliza, identificador, contrato, etc');
            $table->string('grupo', 50)->nullable();
            $table->integer('rut')->nullable();
            $table->string('dv', 1)->nullable();
            $table->string('razon_social', 200)->nullable();
            $table->string('holding', 60)->nullable();
            $table->string('afavorde', 100)->nullable()->comment('si no existe se repite el dato de la columna contratante');
            $table->string('identificador', 30)->nullable();
            $table->string('banco_debitador', 3)->nullable()->comment('códigos bancarios de la super intendencia');
            $table->string('cuenta', 20)->nullable();
            $table->string('banco_convenio', 3)->nullable()->comment('códigos bancarios de la super intendencia');
            $table->date('fecha_cargo')->nullable();
            $table->date('fecha_respuesta')->nullable();
            $table->string('codigo_respuesta_1', 60)->nullable();
            $table->string('codigo_respuesta_2', 60)->nullable();
            $table->date('periodo')->nullable()->comment('fecha que siempre inicia con 01');
            $table->integer('rut_2')->nullable();
            $table->string('dv_2', 1)->nullable();
            $table->string('nombres', 60)->nullable();
            $table->string('apellidos_1', 60)->nullable();
            $table->string('apellidos_2', 60)->nullable();
            $table->integer('rut_3')->nullable();
            $table->char('dv_3', 1)->nullable();
            $table->string('nombres_3', 60)->nullable();
            $table->string('apellidos_p_3', 60)->nullable();
            $table->string('apellidos_m_3', 60)->nullable();
            $table->date('fecha_emision')->nullable();
            $table->bigInteger('folio_documento')->nullable()->comment('puede ser factura, boleta, nota de crédito');
            $table->string('numero_documento', 30)->nullable();
            $table->double('neto')->nullable();
            $table->double('exento')->nullable();
            $table->double('afecto')->nullable();
            $table->double('iva')->nullable();
            $table->double('total')->nullable();
            $table->double('abono')->nullable();
            $table->double('pagado')->nullable();
            $table->double('comision_neta')->nullable();
            $table->double('comision_bruta')->nullable();
            $table->double('comision_total')->nullable();
            $table->enum('tipo_documento', ['bo', 'fe', 'fa', 'nc', 'sd'])->default('sd')->comment('bo: boleta, fe: factura afecta, fa: factura exenta, nc: nota de crédito, sd: sin documento');
            $table->enum('tipo_cobro', ['anticipada', 'vencida', 'sin definir'])->default('sin definir');
            $table->enum('tipo_cobranza', ['automática', 'contrapago', 'precobranza', 'autocobranza', 'sin definir'])->default('sin definir');
            $table->string('ejecutiva', 255)->nullable()->comment('corresponde al nombre de la ejecutiva que administra en la compañía');
            $table->integer('intermediario_rut')->nullable();
            $table->char('intermediario_dv', 1)->nullable();
            $table->string('intermediario', 150)->nullable()->comment('corresponde al corredor, agente de venta');
            $table->string('tramo', 15)->nullable();
            $table->enum('facturado', ['si', 'no'])->nullable();
            $table->enum('vigente', ['si', 'no'])->nullable();
            $table->string('personas', 60)->nullable()->comment('codigos que posteriormente sistema buscará en la tabla de personas para ingresar en tabla deuda_persona');
            $table->string('observacion', 200)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('agrupador_1', 250)->nullable()->comment('algun dato que sirva para agrupar');
            $table->string('agrupador_2', 150)->nullable()->comment('algun dato que sirva para agrupar');
            $table->string('agrupador_3', 70)->nullable()->comment('algun dato que sirva para agrupar');
            $table->string('disponible_1', 250)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_2', 250)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_3', 200)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_4', 200)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_5', 150)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_6', 150)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_7', 80)->nullable()->comment('información adeicional que quiera manejar el cliente');
            $table->string('disponible_8', 40)->nullable();
            $table->string('contactos', 250)->nullable()->comment('agregar email: nombremail@mail.cl ; o celular:912345678');
            $table->string('telefono', 15)->nullable();
            $table->string('email', 70)->nullable();
            $table->date('fecha_1')->nullable();
            $table->date('fecha_2')->nullable();
            $table->date('fecha_3')->nullable();
            $table->date('fecha_4')->nullable();
            $table->date('fecha_5')->nullable();
            $table->date('fecha_recepcion')->nullable();
            $table->timestamp('fecha_cierre')->nullable();
            $table->time('hora_1')->nullable();
            $table->time('hora_2')->nullable();
            $table->bigInteger('numero_1')->nullable();
            $table->bigInteger('numero_2')->nullable();
            $table->bigInteger('numero_3')->nullable();
            $table->bigInteger('numero_4')->nullable();
            $table->decimal('decimal_1', 20, 6)->nullable();
            $table->decimal('decimal_2', 20, 6)->nullable();
            $table->decimal('decimal_3', 20, 6)->nullable();
            $table->decimal('decimal_4', 20, 6)->nullable();
            $table->decimal('decimal_5', 20, 6)->nullable();
            $table->decimal('decimal_6', 20, 6)->nullable();
            $table->decimal('decimal_7', 20, 6)->nullable();
            $table->integer('sla')->nullable();
            $table->string('sla_estado', 10)->nullable();
            $table->string('imagen_1', 255)->nullable();
            $table->string('imagen_2', 255)->nullable();
            $table->string('imagen_3', 255)->nullable();
            $table->string('imagen_4', 255)->nullable();
            $table->integer('rut_colaborador')->nullable();
            $table->char('dv_colaborador', 1)->nullable();
            $table->integer('rut_supervisor')->nullable();
            $table->char('dv_supervisor', 1)->nullable();
            $table->string('estado', 25)->nullable();
            $table->string('motivo', 60)->nullable();
            $table->string('relacion', 50)->nullable();
            $table->string('tipo_persona', 50)->nullable();
            $table->string('categoria', 30)->nullable();
            $table->double('peso')->nullable();
            $table->double('estatura')->nullable();
            $table->enum('digitacion', ['0', '1'])->nullable()->default('0');
            $table->bigInteger('codigo_agrupa', false, true)->nullable();
            $table->bigInteger('requerimiento_id', false, true)->nullable();
            $table->bigInteger('template_id', false, true)->nullable();
            $table->bigInteger('estado_id', false, true);
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('subnomina_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cliente_id', false, true)->nullable();
            $table->timestamps();
            $table->bigInteger('medio_pago_id', false, true)->nullable();
            $table->index(['user_id'], 'deudas_user_id_foreign');
            $table->index(['subnomina_id'], 'deudas_subnomina_id_foreign');
            $table->index(['cobro_id'], 'deudas_cobro_id_foreign');
            $table->index(['empresa_id'], 'deudas_empresa_id_foreign');
            $table->index(['cliente_id'], 'deudas_cliente_id_foreign');
            $table->index(['poliza'], 'deudas_indice_poliza');
            $table->index(['rut'], 'deudas_indice_rut');
            $table->index(['rut_2'], 'deudas_indice_rut_2');
            $table->index(['cuenta'], 'deudas_indice_cuenta');
            $table->index(['periodo'], 'deudas_periodo_foreign');
            $table->index(['identificador'], 'deudas_indice_identificador');
            $table->index(['key'], 'deudas_key_foreign');
            $table->index(['medio_pago_id'], 'deudas_medio_pago_id_foreign');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `deudas` MODIFY `abono` double(15,4) DEFAULT NULL');
            DB::statement('ALTER TABLE `deudas` MODIFY `pagado` double(15,4) DEFAULT NULL');
            DB::statement('ALTER TABLE `deudas` MODIFY `comision_neta` double(15,4) DEFAULT NULL');
            DB::statement('ALTER TABLE `deudas` MODIFY `comision_bruta` double(15,4) DEFAULT NULL');
            DB::statement('ALTER TABLE `deudas` MODIFY `comision_total` double(15,4) DEFAULT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('deudas');
    }
};
