<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * PROPUESTA (no incluida en la línea base): llaves foráneas que faltan (39).
 * ANTES de ejecutarla, correr scripts/verificar_huerfanos.sql: si alguna relación tiene huérfanos,
 * corregir esos datos (o dejar la columna en NULL) o la creación de la FK fallará.
 * Las columnas con tipo distinto al id referenciado se convierten primero (MySQL: bigint unsigned;
 * PostgreSQL: bigint). Compatible con MySQL y PostgreSQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1) Alinear tipos con el id referenciado para poder crear la FK
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `alodesk_llamadas` MODIFY `cliente_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `alodesk_llamadas` MODIFY `deuda_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `alodesk_llamadas` MODIFY `subnomina_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `alodesk_llamadas` MODIFY `cobro_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `cartola_users` MODIFY `estado_id` bigint unsigned NOT NULL DEFAULT \'1\'');
            DB::statement('ALTER TABLE `cobros` MODIFY `estado_id` bigint unsigned DEFAULT \'1\'');
            DB::statement('ALTER TABLE `columna_informes` MODIFY `disco_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `contactos` MODIFY `estado_id` bigint unsigned NOT NULL DEFAULT \'1\' COMMENT \'1=activo ; 2=anulado\'');
            DB::statement('ALTER TABLE `envio_emails` MODIFY `comunicacion_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `envio_emails` MODIFY `comunicacion_ciclo_id` bigint unsigned DEFAULT NULL');
            DB::statement('ALTER TABLE `saldo_ccas` MODIFY `estado_id` bigint unsigned NOT NULL DEFAULT \'1\'');
        } else {
            DB::statement('ALTER TABLE "alodesk_llamadas" ALTER COLUMN "cliente_id" TYPE bigint');
            DB::statement('ALTER TABLE "alodesk_llamadas" ALTER COLUMN "deuda_id" TYPE bigint');
            DB::statement('ALTER TABLE "alodesk_llamadas" ALTER COLUMN "subnomina_id" TYPE bigint');
            DB::statement('ALTER TABLE "alodesk_llamadas" ALTER COLUMN "cobro_id" TYPE bigint');
            DB::statement('ALTER TABLE "cartola_users" ALTER COLUMN "estado_id" TYPE bigint');
            DB::statement('ALTER TABLE "cobros" ALTER COLUMN "estado_id" TYPE bigint');
            DB::statement('ALTER TABLE "columna_informes" ALTER COLUMN "disco_id" TYPE bigint');
            DB::statement('ALTER TABLE "contactos" ALTER COLUMN "estado_id" TYPE bigint');
            DB::statement('ALTER TABLE "envio_emails" ALTER COLUMN "comunicacion_id" TYPE bigint');
            DB::statement('ALTER TABLE "envio_emails" ALTER COLUMN "comunicacion_ciclo_id" TYPE bigint');
            DB::statement('ALTER TABLE "saldo_ccas" ALTER COLUMN "estado_id" TYPE bigint');
        }

        // 2) Crear las llaves foráneas
        Schema::table('agenda_procesos', function (Blueprint $table) {
            $table->foreign('subnomina_id', 'fk_agenda_procesos_subnomina_id')->references('id')->on('subnominas');
            $table->foreign('user_asigna_id', 'fk_agenda_procesos_user_asigna_id')->references('id')->on('users');
        });
        Schema::table('cartolas', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_cartolas_estado_id')->references('id')->on('estados');
            $table->foreign('user_cajero_id', 'fk_cartolas_user_cajero_id')->references('id')->on('users');
        });
        Schema::table('clientes', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_clientes_estado_id')->references('id')->on('estados');
        });
        Schema::table('columna_informe_detalles', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_columna_informe_detalles_estado_id')->references('id')->on('estados');
        });
        Schema::table('columna_informe_filtros', function (Blueprint $table) {
            $table->foreign('rendicion_recaudador_id', 'fk_columna_informe_filtros_rendicion_recaudador_id')->references('id')->on('rendicion_recaudadores');
        });
        Schema::table('columna_informes', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_columna_informes_estado_id')->references('id')->on('estados');
        });
        Schema::table('columna_nomina_personalizadas', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_columna_nomina_personalizadas_estado_id')->references('id')->on('estados');
        });
        Schema::table('columna_nominas', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_columna_nominas_estado_id')->references('id')->on('estados');
        });
        Schema::table('comunas', function (Blueprint $table) {
            $table->foreign('provincia_id', 'fk_comunas_provincia_id')->references('id')->on('provincias');
        });
        Schema::table('configuraciones', function (Blueprint $table) {
            $table->foreign('nomina_id', 'fk_configuraciones_nomina_id')->references('id')->on('cobros');
        });
        Schema::table('creditos', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_creditos_estado_id')->references('id')->on('estados');
        });
        Schema::table('destinatarios', function (Blueprint $table) {
            $table->foreign('proceso_id', 'fk_destinatarios_proceso_id')->references('id')->on('procesos');
        });
        Schema::table('deudas', function (Blueprint $table) {
            $table->foreign('requerimiento_id', 'fk_deudas_requerimiento_id')->references('id')->on('emails');
            $table->foreign('template_id', 'fk_deudas_template_id')->references('id')->on('templates');
            $table->foreign('estado_id', 'fk_deudas_estado_id')->references('id')->on('estados');
        });
        Schema::table('empresas', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_empresas_estado_id')->references('id')->on('estados');
        });
        Schema::table('glosa_historicos', function (Blueprint $table) {
            $table->foreign('deriva_user_id', 'fk_glosa_historicos_deriva_user_id')->references('id')->on('users');
        });
        Schema::table('grafico_columnas', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_grafico_columnas_estado_id')->references('id')->on('estados');
        });
        Schema::table('grupos', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_grupos_estado_id')->references('id')->on('estados');
        });
        Schema::table('importadors', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_importadors_estado_id')->references('id')->on('estados');
        });
        Schema::table('poliza_grupos', function (Blueprint $table) {
            $table->foreign('poliza_id', 'fk_poliza_grupos_poliza_id')->references('id')->on('polizas');
        });
        Schema::table('procesos', function (Blueprint $table) {
            $table->foreign('user_id', 'fk_procesos_user_id')->references('id')->on('users');
        });
        Schema::table('provincias', function (Blueprint $table) {
            $table->foreign('region_id', 'fk_provincias_region_id')->references('id')->on('regiones');
        });
        Schema::table('rendicion_encabezados', function (Blueprint $table) {
            $table->foreign('rendicion_recaudador_id', 'fk_rendicion_encabezados_rendicion_recaudador_id')->references('id')->on('rendicion_recaudadores');
        });
        Schema::table('rendiciones', function (Blueprint $table) {
            $table->foreign('credito_id', 'fk_rendiciones_credito_id')->references('id')->on('creditos');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_users_estado_id')->references('id')->on('estados');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->foreign('cliente_id', 'fk_alodesk_llamadas_cliente_id')->references('id')->on('clientes');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->foreign('deuda_id', 'fk_alodesk_llamadas_deuda_id')->references('id')->on('deudas');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->foreign('subnomina_id', 'fk_alodesk_llamadas_subnomina_id')->references('id')->on('subnominas');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->foreign('cobro_id', 'fk_alodesk_llamadas_cobro_id')->references('id')->on('cobros');
        });
        Schema::table('cartola_users', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_cartola_users_estado_id')->references('id')->on('estados');
        });
        Schema::table('cobros', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_cobros_estado_id')->references('id')->on('estados');
        });
        Schema::table('columna_informes', function (Blueprint $table) {
            $table->foreign('disco_id', 'fk_columna_informes_disco_id')->references('id')->on('discos');
        });
        Schema::table('contactos', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_contactos_estado_id')->references('id')->on('estados');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->foreign('comunicacion_id', 'fk_envio_emails_comunicacion_id')->references('id')->on('comunicaciones');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->foreign('comunicacion_ciclo_id', 'fk_envio_emails_comunicacion_ciclo_id')->references('id')->on('comunicaciones_ciclos');
        });
        Schema::table('saldo_ccas', function (Blueprint $table) {
            $table->foreign('estado_id', 'fk_saldo_ccas_estado_id')->references('id')->on('estados');
        });
    }

    public function down(): void
    {
        Schema::table('saldo_ccas', function (Blueprint $table) {
            $table->dropForeign('fk_saldo_ccas_estado_id');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->dropForeign('fk_envio_emails_comunicacion_ciclo_id');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->dropForeign('fk_envio_emails_comunicacion_id');
        });
        Schema::table('contactos', function (Blueprint $table) {
            $table->dropForeign('fk_contactos_estado_id');
        });
        Schema::table('columna_informes', function (Blueprint $table) {
            $table->dropForeign('fk_columna_informes_disco_id');
        });
        Schema::table('cobros', function (Blueprint $table) {
            $table->dropForeign('fk_cobros_estado_id');
        });
        Schema::table('cartola_users', function (Blueprint $table) {
            $table->dropForeign('fk_cartola_users_estado_id');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->dropForeign('fk_alodesk_llamadas_cobro_id');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->dropForeign('fk_alodesk_llamadas_subnomina_id');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->dropForeign('fk_alodesk_llamadas_deuda_id');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->dropForeign('fk_alodesk_llamadas_cliente_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_estado_id');
        });
        Schema::table('rendiciones', function (Blueprint $table) {
            $table->dropForeign('fk_rendiciones_credito_id');
        });
        Schema::table('rendicion_encabezados', function (Blueprint $table) {
            $table->dropForeign('fk_rendicion_encabezados_rendicion_recaudador_id');
        });
        Schema::table('provincias', function (Blueprint $table) {
            $table->dropForeign('fk_provincias_region_id');
        });
        Schema::table('procesos', function (Blueprint $table) {
            $table->dropForeign('fk_procesos_user_id');
        });
        Schema::table('poliza_grupos', function (Blueprint $table) {
            $table->dropForeign('fk_poliza_grupos_poliza_id');
        });
        Schema::table('importadors', function (Blueprint $table) {
            $table->dropForeign('fk_importadors_estado_id');
        });
        Schema::table('grupos', function (Blueprint $table) {
            $table->dropForeign('fk_grupos_estado_id');
        });
        Schema::table('grafico_columnas', function (Blueprint $table) {
            $table->dropForeign('fk_grafico_columnas_estado_id');
        });
        Schema::table('glosa_historicos', function (Blueprint $table) {
            $table->dropForeign('fk_glosa_historicos_deriva_user_id');
        });
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropForeign('fk_empresas_estado_id');
        });
        Schema::table('deudas', function (Blueprint $table) {
            $table->dropForeign('fk_deudas_requerimiento_id');
            $table->dropForeign('fk_deudas_template_id');
            $table->dropForeign('fk_deudas_estado_id');
        });
        Schema::table('destinatarios', function (Blueprint $table) {
            $table->dropForeign('fk_destinatarios_proceso_id');
        });
        Schema::table('creditos', function (Blueprint $table) {
            $table->dropForeign('fk_creditos_estado_id');
        });
        Schema::table('configuraciones', function (Blueprint $table) {
            $table->dropForeign('fk_configuraciones_nomina_id');
        });
        Schema::table('comunas', function (Blueprint $table) {
            $table->dropForeign('fk_comunas_provincia_id');
        });
        Schema::table('columna_nominas', function (Blueprint $table) {
            $table->dropForeign('fk_columna_nominas_estado_id');
        });
        Schema::table('columna_nomina_personalizadas', function (Blueprint $table) {
            $table->dropForeign('fk_columna_nomina_personalizadas_estado_id');
        });
        Schema::table('columna_informes', function (Blueprint $table) {
            $table->dropForeign('fk_columna_informes_estado_id');
        });
        Schema::table('columna_informe_filtros', function (Blueprint $table) {
            $table->dropForeign('fk_columna_informe_filtros_rendicion_recaudador_id');
        });
        Schema::table('columna_informe_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_columna_informe_detalles_estado_id');
        });
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropForeign('fk_clientes_estado_id');
        });
        Schema::table('cartolas', function (Blueprint $table) {
            $table->dropForeign('fk_cartolas_estado_id');
            $table->dropForeign('fk_cartolas_user_cajero_id');
        });
        Schema::table('agenda_procesos', function (Blueprint $table) {
            $table->dropForeign('fk_agenda_procesos_subnomina_id');
            $table->dropForeign('fk_agenda_procesos_user_asigna_id');
        });
    }
};
