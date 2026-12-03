<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Llaves foráneas de la línea base (430 restricciones).
 * Se crean después de todas las tablas para no depender del orden de creación.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agenda_proceso_detalles', function (Blueprint $table) {
            $table->foreign(['agenda_id'], 'agenda_proceso_detalles_agenda_id_foreign')->references(['id'])->on('agenda_procesos');
            $table->foreign(['estado_id'], 'agenda_proceso_detalles_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('agenda_procesos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'importar_procesos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'importar_procesos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'importar_procesos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'importar_procesos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('agrupadores', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'agrupadores_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'agrupadores_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_agrupadores_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('apps', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'apps_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['empresa_id'], 'fk_apps_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('auditorias', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'auditorias_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'auditorias_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'auditorias_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_auditorias_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('auditorias_conceptos', function (Blueprint $table) {
            $table->foreign(['auditoria_id'], 'auditorias_conceptos_auditoria_id_foreign')->references(['id'])->on('auditorias');
            $table->foreign(['cobro_id'], 'auditorias_conceptos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'auditorias_conceptos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'auditorias_conceptos_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_auditorias_conceptos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('auditorias_detalles', function (Blueprint $table) {
            $table->foreign(['auditoria_concepto_id'], 'auditorias_detalles_auditoria_concepto_id_foreign')->references(['id'])->on('auditorias_conceptos');
            $table->foreign(['auditoria_id'], 'auditorias_detalles_auditoria_id_foreign')->references(['id'])->on('auditorias');
            $table->foreign(['cobro_id'], 'auditorias_detalles_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'auditorias_detalles_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'auditorias_detalles_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_auditorias_detalles_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('auxiliares', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'auxiliares_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['empresa_id'], 'fk_auxiliares_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('bases', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'bases_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['empresa_id'], 'fk_bases_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('bitacora_alertas', function (Blueprint $table) {
            $table->foreign(['deuda_id'], 'bitacora_alertas_deuda_id_foreign')->references(['id'])->on('deudas');
            $table->foreign(['estado_id'], 'bitacora_alertas_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'bitacora_alertas_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_bitacora_alertas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('bitacora_procesos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'bitacora_procesos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'bitacora_procesos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'bitacora_procesos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('bitacora_tipos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'bitacora_tipos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'bitacora_tipos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'bitacora_tipos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('bitacoras', function (Blueprint $table) {
            $table->foreign(['bitacora_tipo_id'], 'bitacoras_bitacora_tipo_id_foreign')->references(['id'])->on('bitacora_tipos');
            $table->foreign(['cobro_id'], 'bitacoras_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'bitacoras_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'bitacoras_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('bovedas', function (Blueprint $table) {
            $table->foreign(['user_id'], 'bovedas_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_bovedas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('brevos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_brevos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cajas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'cajas_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'cajas_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'cajas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('call_cases', function (Blueprint $table) {
            $table->foreign(['call_script_id'], 'call_cases_call_script_id_foreign')->references(['id'])->on('call_scripts')->onDelete('set null');
        });
        Schema::table('call_conclusions', function (Blueprint $table) {
            $table->foreign(['call_case_id'], 'call_conclusions_call_case_id_foreign')->references(['id'])->on('call_cases')->onDelete('cascade');
            $table->foreign(['call_id'], 'call_conclusions_call_id_foreign')->references(['id'])->on('calls')->onDelete('cascade');
        });
        Schema::table('call_transcripts', function (Blueprint $table) {
            $table->foreign(['call_id'], 'call_transcripts_call_id_foreign')->references(['id'])->on('calls')->onDelete('cascade');
        });
        Schema::table('calls', function (Blueprint $table) {
            $table->foreign(['call_case_id'], 'calls_call_case_id_foreign')->references(['id'])->on('call_cases')->onDelete('cascade');
            $table->foreign(['call_script_id'], 'calls_call_script_id_foreign')->references(['id'])->on('call_scripts')->onDelete('set null');
        });
        Schema::table('cargos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_cargos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cartola_clasificaciones', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_cartola_clasificaciones_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cartola_frecuencias', function (Blueprint $table) {
            $table->foreign(['cartola_id'], 'cartola_frecuencias_cartola_id_foreign')->references(['id'])->on('cartolas');
            $table->foreign(['empresa_id'], 'cartola_frecuencias_empresa_id_foreign')->references(['id'])->on('empresas');
        });
        Schema::table('cartola_users', function (Blueprint $table) {
            $table->foreign(['cartola_id'], 'cartola_users_cartola_id_foreign')->references(['id'])->on('cartolas');
            $table->foreign(['empresa_id'], 'cartola_users_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'cartola_users_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('cartolas', function (Blueprint $table) {
            $table->foreign(['banco_id'], 'cartolas_banco_id_foreign')->references(['id'])->on('bancos');
            $table->foreign(['cobro_id'], 'cartolas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'cartolas_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'cartolas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('cartolas_sucursales', function (Blueprint $table) {
            $table->foreign(['cartola_id'], 'cartolas_sucursales_cartola_id_foreign')->references(['id'])->on('cartolas');
            $table->foreign(['estado_id'], 'cartolas_sucursales_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['sucursal_id'], 'cartolas_sucursales_sucursal_id_foreign')->references(['id'])->on('sucursales');
            $table->foreign(['empresa_id'], 'fk_cartolas_sucursales_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('chats', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'chats_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_asigna_id'], 'chats_user_asigna_id_foreign')->references(['id'])->on('users');
            $table->foreign(['user_id'], 'chats_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('chats_mensajes', function (Blueprint $table) {
            $table->foreign(['user_asigna_id'], 'chats_mensajes_asigna_id_foreign')->references(['id'])->on('users');
            $table->foreign(['chat_id'], 'chats_mensajes_chat_id_foreign')->references(['id'])->on('chats');
            $table->foreign(['estado_id'], 'chats_mensajes_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'chats_mensajes_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('cliente_medio_pagos', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'cliente_medio_pagos_cliente_id_foreign')->references(['id'])->on('clientes');
            $table->foreign(['estado_id'], 'cliente_medio_pagos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['medio_pago_id'], 'cliente_medio_pagos_medio_pago_id_foreign')->references(['id'])->on('medio_pagos');
            $table->foreign(['user_id'], 'cliente_medio_pagos_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_cliente_medio_pagos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cliente_parametros', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'cliente_parametros_cliente_id_foreign')->references(['id'])->on('clientes');
            $table->foreign(['cobro_id'], 'cliente_parametros_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'cliente_parametros_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'cliente_parametros_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_cliente_parametros_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cliente_parametros_codigos', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'cliente_parametros_codigos_cliente_id_foreign')->references(['id'])->on('clientes');
            $table->foreign(['cobro_id'], 'cliente_parametros_codigos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'cliente_parametros_codigos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'cliente_parametros_codigos_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_cliente_parametros_codigos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('clientes', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'clientes_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'clientes_empresa_id_foreign')->references(['id'])->on('empresas');
        });
        Schema::table('cobro_comprobantes', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'cobro_comprobantes_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'cobro_comprobantes_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'cobro_comprobantes_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_cobro_comprobantes_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cobro_comunicaciones', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'cobro_comunicaciones_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'cobro_comunicaciones_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['template_id'], 'cobro_comunicaciones_template_id_foreign')->references(['id'])->on('templates');
            $table->foreign(['user_id'], 'cobro_comunicaciones_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_cobro_comunicaciones_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cobro_logicas', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'cobro_logicas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'fk_cobro_logicas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('cobros', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'cobros_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'fk_cobro_user_id')->references(['id'])->on('users');
        });
        Schema::table('cobros_parametros', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'cobros_parametros_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'fk_cobros_parametros_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('codigos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_codigos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('columna_informe_detalles', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'columna_informe_detalles_cobro_id_foreign')->references(['id'])->on('cobros')->onDelete('cascade');
            $table->foreign(['columna_id'], 'columna_informe_detalles_columna_id_foreign')->references(['id'])->on('columnas')->onDelete('cascade');
            $table->foreign(['columnainforme_id'], 'columna_informe_detalles_columnainforme_id_foreign')->references(['id'])->on('columna_informes')->onDelete('cascade');
            $table->foreign(['empresa_id'], 'fk_columna_informe_detalles_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('columna_informe_filtros', function (Blueprint $table) {
            $table->foreign(['columna_id'], 'columna_informe_filtros_columna_id_foreign')->references(['id'])->on('columnas')->onDelete('cascade');
            $table->foreign(['columna_informe_id'], 'columna_informe_filtros_columna_informe_id_foreign')->references(['id'])->on('columna_informes')->onDelete('set null');
            $table->foreign(['estado_id'], 'columna_informe_filtros_estado_id_foreign')->references(['id'])->on('estados')->onDelete('cascade');
            $table->foreign(['empresa_id'], 'fk_columna_informe_filtros_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('columna_informe_hojas', function (Blueprint $table) {
            $table->foreign(['columna_informe_id'], 'columna_informe_hojas_columna_informe_id_foreign')->references(['id'])->on('columna_informes')->onDelete('cascade');
            $table->foreign(['estado_id'], 'columna_informe_hojas_estado_id_foreign')->references(['id'])->on('estados')->onDelete('cascade');
            $table->foreign(['empresa_id'], 'fk_columna_informe_hojas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('columna_informes', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'columna_informes_cobro_id_foreign')->references(['id'])->on('cobros')->onDelete('cascade');
            $table->foreign(['empresa_id'], 'fk_columna_informes_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('columna_nomina_personalizadas', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'columna_nomina_personalizadas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['columna_id'], 'columna_nomina_personalizadas_columna_id_foreign')->references(['id'])->on('columnas')->onDelete('set null');
            $table->foreign(['user_id'], 'columna_nomina_personalizadas_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_columna_nomina_personalizadas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('columna_nominas', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'columna_nominas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['columna_id'], 'columna_nominas_columna_id_foreign')->references(['id'])->on('columnas')->onDelete('set null');
            $table->foreign(['rendicion_recaudador_id'], 'columna_nominas_rendicion_recaudador_id_foreign')->references(['id'])->on('rendicion_recaudadores')->onDelete('set null');
            $table->foreign(['empresa_id'], 'fk_columna_nominas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('comprobante_conceptos', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'comprobante_conceptos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['empresa_id'], 'fk_comprobante_conceptos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('comprobante_conceptos_grupos', function (Blueprint $table) {
            $table->foreign(['concepto_id'], 'comprobante_conceptos_grupos_concepto_id_foreign')->references(['id'])->on('comprobante_conceptos');
            $table->foreign(['estado_id'], 'comprobante_conceptos_grupos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['empresa_id'], 'fk_comprobante_conceptos_grupos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('comprobante_detalles', function (Blueprint $table) {
            $table->foreign(['caja_id'], 'comprobante_detalles_caja_id_foreign')->references(['id'])->on('cajas');
            $table->foreign(['debito_id'], 'comprobante_detalles_cobro_id_foreign')->references(['id'])->on('deudas');
            $table->foreign(['concepto_id'], 'comprobante_detalles_concepto_id_foreign')->references(['id'])->on('comprobante_conceptos')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign(['credito_id'], 'comprobante_detalles_credito_id_foreign')->references(['id'])->on('creditos');
            $table->foreign(['debito_id'], 'comprobante_detalles_debito_id_foreign')->references(['id'])->on('debitos');
            $table->foreign(['empresa_id'], 'comprobante_detalles_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'comprobante_detalles_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['rendicion_id'], 'comprobante_detalles_rendicion_id_foreign')->references(['id'])->on('rendiciones');
            $table->foreign(['user_id'], 'comprobante_detalles_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('comprobante_encabezados', function (Blueprint $table) {
            $table->foreign(['caja_id'], 'comprobante_encabezados_caja_id_foreign')->references(['id'])->on('cajas');
            $table->foreign(['empresa_id'], 'comprobante_encabezados_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'comprobante_encabezados_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'comprobante_encabezados_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('comunicaciones', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'comunicaciones_cobro_id_foreign')->references(['id'])->on('cobros')->onDelete('set null');
            $table->foreign(['estado_id'], 'comunicaciones_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['empresa_id'], 'fk_comunicaciones_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('comunicaciones_ciclos', function (Blueprint $table) {
            $table->foreign(['comunicacion_id'], 'comunicaciones_ciclos_comunicaciones_id_foreign')->references(['id'])->on('comunicaciones');
            $table->foreign(['estado_id'], 'comunicaciones_ciclos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['template_id'], 'comunicaciones_ciclos_template_id_foreign')->references(['id'])->on('templates')->onDelete('set null');
            $table->foreign(['empresa_id'], 'fk_comunicaciones_ciclos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('configuraciones', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'configuraciones_cobro_id_foreign')->references(['id'])->on('cobros')->onDelete('set null');
            $table->foreign(['proceso_id'], 'configuraciones_proceso_id_foreign')->references(['id'])->on('procesos')->onDelete('set null');
            $table->foreign(['empresa_id'], 'fk_configuraciones_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('configuraciones_bandejas', function (Blueprint $table) {
            $table->foreign(['bandeja_id'], 'configuraciones_bandejas_bandeja_id_foreign')->references(['id'])->on('email_bandejas')->onDelete('set null');
            $table->foreign(['nomina_id'], 'configuraciones_bandejas_nomina_id_foreign')->references(['id'])->on('cobros')->onDelete('set null');
            $table->foreign(['empresa_id'], 'fk_configuraciones_bandejas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('configuraciones_globales', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_configuraciones_globales_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('contactos', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'contactos_cliente_id_foreign')->references(['id'])->on('clientes');
            $table->foreign(['cobro_id'], 'contactos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'contactos_empresa_id_foreign')->references(['id'])->on('empresas');
        });
        Schema::table('creditos', function (Blueprint $table) {
            $table->foreign(['cartola_id'], 'creditos_cartola_id_foreign')->references(['id'])->on('cartolas');
            $table->foreign(['empresa_id'], 'creditos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'creditos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('datos_cierres', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'datos_cierres_estado_id_foreign')->references(['id'])->on('estados')->onDelete('cascade');
            $table->foreign(['user_id'], 'datos_cierres_user_id_foreign')->references(['id'])->on('users')->onDelete('cascade');
            $table->foreign(['empresa_id'], 'fk_datos_cierres_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('debitos', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'debitos_cliente_id_foreign')->references(['id'])->on('clientes');
            $table->foreign(['cobro_id'], 'debitos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'debitos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'debitos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['subnomina_id'], 'debitos_subnomina_id_foreign')->references(['id'])->on('subnominas');
            $table->foreign(['user_id'], 'debitos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('destinatarios', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'destinatarios_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'destinatarios_proceso_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_destinatarios_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('deuda_auditorias', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'deuda_auditorias_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'deuda_auditorias_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['subnomina_id'], 'deuda_auditorias_subnomina_id_foreign')->references(['id'])->on('subnominas');
        });
        Schema::table('deudas', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'deudas_cliente_id_foreign')->references(['id'])->on('clientes')->onDelete('set null');
            $table->foreign(['cobro_id'], 'deudas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'deudas_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['medio_pago_id'], 'deudas_medio_pago_id_foreign')->references(['id'])->on('medio_pagos')->onDelete('set null');
            $table->foreign(['subnomina_id'], 'deudas_subnomina_id_foreign')->references(['id'])->on('subnominas');
            $table->foreign(['user_id'], 'deudas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('discos', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'discos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['proceso_id'], 'discos_proceso_id_foreign')->references(['id'])->on('procesos');
            $table->foreign(['empresa_id'], 'fk_discos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('documento_comprobantes', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'documento_comprobantes_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'documento_comprobantes_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'documento_comprobantes_user_id_foreign')->references(['id'])->on('users');
            $table->foreign(['empresa_id'], 'fk_documento_comprobantes_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('documentos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'documentos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['deuda_id'], 'documentos_deuda_id_foreign')->references(['id'])->on('deudas')->onDelete('set null');
            $table->foreign(['empresa_id'], 'documentos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'documentos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('email_archivos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'email_archivos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['email_id'], 'email_archivos_email_id_foreign')->references(['id'])->on('emails');
            $table->foreign(['empresa_id'], 'email_archivos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'email_archivos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('email_bandejas', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'email_bandejas_cobro_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'email_bandejas_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'email_bandejas_estado_foreign')->references(['id'])->on('estados');
        });
        Schema::table('email_mails', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'email_mails_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['email_id'], 'email_mails_email_id_foreign')->references(['id'])->on('emails');
            $table->foreign(['empresa_id'], 'email_mails_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'email_mails_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('emails', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'emails_cobro_foreign')->references(['id'])->on('cobros');
            $table->foreign(['email_bandeja_id'], 'emails_email_bandeja_id_foreign')->references(['id'])->on('email_bandejas');
            $table->foreign(['empresa_id'], 'emails_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'emails_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['requerimiento_subcategoria_id'], 'emails_requerimiento_subcategoria_id_foreign')->references(['id'])->on('requerimiento_subcategorias');
            $table->foreign(['user_id'], 'emails_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('empleadores', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'empleadores_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'empleadores_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'empleadores_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('envio_email_seguimientos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'envio_email_seguimientos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['envio_email_id'], 'envio_email_seguimientos_envio_email_id_foreign')->references(['id'])->on('envio_emails');
            $table->foreign(['subnomina_id'], 'envio_email_seguimientos_subnomina_id_foreign')->references(['id'])->on('subnominas');
            $table->foreign(['empresa_id'], 'fk_envio_email_seguimientos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'envio_emails_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['deuda_id'], 'envio_emails_deuda_id_foreign')->references(['id'])->on('deudas')->onDelete('set null');
            $table->foreign(['empresa_id'], 'envio_emails_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'envio_emails_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'envio_emails_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('escaneos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'escaneos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'escaneos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'escaneos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('estado_modulos', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'estado_modulos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('flujos', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'user_flujos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'user_flujos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('form_batches', function (Blueprint $table) {
            $table->foreign(['user_id'], 'form_batches_user_id_foreign')->references(['id'])->on('users')->onDelete('set null');
        });
        Schema::table('form_despacho', function (Blueprint $table) {
            $table->foreign(['user_id'], 'form_despacho_user_id_foreign')->references(['id'])->on('users')->onDelete('cascade');
        });
        Schema::table('form_despacho_documentos', function (Blueprint $table) {
            $table->foreign(['form_despacho_id'], 'form_despacho_documentos_form_despacho_id_foreign')->references(['id'])->on('form_despacho')->onDelete('cascade');
        });
        Schema::table('form_document_pages', function (Blueprint $table) {
            $table->foreign(['form_document_id'], 'form_document_pages_form_document_id_foreign')->references(['id'])->on('form_documents')->onDelete('cascade');
        });
        Schema::table('form_document_reviews', function (Blueprint $table) {
            $table->foreign(['form_document_id'], 'form_document_reviews_form_document_id_foreign')->references(['id'])->on('form_documents')->onDelete('cascade');
            $table->foreign(['user_id'], 'form_document_reviews_user_id_foreign')->references(['id'])->on('users')->onDelete('set null');
        });
        Schema::table('form_documents', function (Blueprint $table) {
            $table->foreign(['form_batch_id'], 'form_documents_form_batch_id_foreign')->references(['id'])->on('form_batches')->onDelete('cascade');
            $table->foreign(['reviewed_by'], 'form_documents_reviewed_by_foreign')->references(['id'])->on('users')->onDelete('set null');
        });
        Schema::table('form_field_mappings', function (Blueprint $table) {
            $table->foreign(['deuda_campo_id'], 'form_field_mappings_deuda_campo_id_foreign')->references(['id'])->on('deuda_campos')->onDelete('cascade');
            $table->foreign(['form_mapping_profile_id'], 'form_field_mappings_form_mapping_profile_id_foreign')->references(['id'])->on('form_mapping_profiles')->onDelete('cascade');
        });
        Schema::table('form_fields', function (Blueprint $table) {
            $table->foreign(['edited_by'], 'form_fields_edited_by_foreign')->references(['id'])->on('users')->onDelete('set null');
            $table->foreign(['form_document_id'], 'form_fields_form_document_id_foreign')->references(['id'])->on('form_documents')->onDelete('cascade');
        });
        Schema::table('form_import_files', function (Blueprint $table) {
            $table->foreign(['form_batch_id'], 'form_import_files_form_batch_id_foreign')->references(['id'])->on('form_batches')->onDelete('cascade');
            $table->foreign(['form_document_id'], 'form_import_files_form_document_id_foreign')->references(['id'])->on('form_documents')->onDelete('set null');
        });
        Schema::table('form_mapping_profiles', function (Blueprint $table) {
            $table->foreign(['updated_by'], 'form_mapping_profiles_updated_by_foreign')->references(['id'])->on('users')->onDelete('set null');
        });
        Schema::table('glosa_historicos', function (Blueprint $table) {
            $table->foreign(['cartola_id'], 'glosa_historicos_cartola_id_foreign')->references(['id'])->on('cartolas');
            $table->foreign(['empresa_id'], 'glosa_historicos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'glosa_historicos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('grafico_columnas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_grafico_columnas_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['columna_id'], 'grafico_columnas_columna_id_foreign')->references(['id'])->on('columnas')->onDelete('set null');
            $table->foreign(['grafico_id'], 'grafico_columnas_grafico_id_foreign')->references(['id'])->on('graficos');
        });
        Schema::table('graficos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_graficos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'graficos_estado_id_foreign')->references(['id'])->on('estados')->onDelete('cascade');
        });
        Schema::table('importadors', function (Blueprint $table) {
            $table->foreign(['disco_id'], 'importadors_disco_id_foreign')->references(['id'])->on('discos')->onDelete('set null');
            $table->foreign(['empresa_id'], 'importadors_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'importadors_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('kpi_logicas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_kpi_logicas_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['kpi_id'], 'kpi_logicas_kpi_id_foreign')->references(['id'])->on('kpis');
        });
        Schema::table('kpi_metas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_kpi_metas_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['kpi_id'], 'kpi_metas_kpi_id_foreign')->references(['id'])->on('kpis');
        });
        Schema::table('kpi_seguimientos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_kpi_seguimientos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['kpi_id'], 'kpi_seguimientos_kpi_id_foreign')->references(['id'])->on('kpis');
            $table->foreign(['kpi_meta_id'], 'kpi_seguimientos_kpi_meta_id_foreign')->references(['id'])->on('kpi_metas');
        });
        Schema::table('kpis', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_kpis_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cobro_id'], 'kpis_cobro_id_foreign')->references(['id'])->on('cobros');
        });
        Schema::table('link_grupos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_link_grupos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'link_grupos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['link_id'], 'link_grupos_link_id_foreign')->references(['id'])->on('links');
            $table->foreign(['poliza_grupo_id'], 'link_grupos_poliza_grupo_id_foreign')->references(['id'])->on('poliza_grupos');
        });
        Schema::table('links', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'links_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'links_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'links_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'links_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('mallas_detalles', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_mallas_detalles_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'mallas_detalles_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['malla_encabezado_id'], 'mallas_detalles_malla_encabezado_id_foreign')->references(['id'])->on('mallas_encabezados');
            $table->foreign(['malla_proceso_id'], 'mallas_detalles_malla_proceso_id_foreign')->references(['id'])->on('mallas_procesos');
        });
        Schema::table('mallas_encabezados', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_mallas_encabezados_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'mallas_encabezados_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('mallas_procesos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_mallas_procesos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'mallas_procesos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('medio_pagos', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'medio_pagos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->foreign(['permission_id'], 'model_has_permissions_permission_id_foreign')->references(['id'])->on('permissions')->onDelete('cascade');
        });
        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->foreign(['role_id'], 'model_has_roles_role_id_foreign')->references(['id'])->on('roles')->onDelete('cascade');
        });
        Schema::table('notificacion_bitacoras', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_notificacion_bitacoras_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('notificacions', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_notificacions_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['deuda_id'], 'notificacions_deuda_id_foreign')->references(['id'])->on('deudas')->onDelete('set null');
            $table->foreign(['user_id'], 'notificacions_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('otp_codigos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_otp_codigos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'otp_codigos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('pagos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'pagos_cobro_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'pagos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'pagos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'pagos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('parentescos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_parentescos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'parentescos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('poliza_grupos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_poliza_grupos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cobro_id'], 'poliza_grupos_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'poliza_grupos_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('polizas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_polizas_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cobro_id'], 'polizas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'polizas_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('previsiones', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'previsiones_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('proceso_parametros', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_proceso_parametros_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'proceso_parametros_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['proceso_seleccionado_id'], 'proceso_parametros_proceso_seleccionado_id_foreign')->references(['id'])->on('proceso_seleccionados');
        });
        Schema::table('proceso_seleccionados', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_proceso_seleccionados_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cobro_id'], 'proceso_seleccionados_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'proceso_seleccionados_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['proceso_id'], 'proceso_seleccionados_proceso_id_foreign')->references(['id'])->on('procesos');
        });
        Schema::table('proceso_users', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_proceso_users_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['email_bandeja_id'], 'proceso_users_email_bandeja_id_foreign')->references(['id'])->on('email_bandejas');
            $table->foreign(['estado_id'], 'proceso_users_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['proceso_id'], 'proceso_users_proceso_id_foreign')->references(['id'])->on('procesos');
            $table->foreign(['user_id'], 'proceso_users_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('productos_detalles', function (Blueprint $table) {
            $table->foreign(['producto_id'], 'productos_detalles_producto_id_foreign')->references(['id'])->on('productos');
        });
        Schema::table('productos_planes_detalles', function (Blueprint $table) {
            $table->foreign(['producto_detalle_id'], 'productos_planes_detalles_producto_detalle_id_foreign')->references(['id'])->on('productos_detalles');
            $table->foreign(['producto_plan_id'], 'productos_planes_detalles_producto_plan_id_foreign')->references(['id'])->on('productos_planes');
        });
        Schema::table('recaudadores', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_recaudadores_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'recaudadores_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('rendicion_cierres', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_rendicion_cierres_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'rendicion_cierres_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('rendicion_cuadraturas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_rendicion_cuadraturas_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['deuda_id'], 'rendicion_cuadraturas_deuda_id_foreign')->references(['id'])->on('deudas');
            $table->foreign(['rendicion_encabezado_id'], 'rendicion_cuadraturas_rendicion_enccabezado_id_foreign')->references(['id'])->on('rendicion_encabezados');
            $table->foreign(['rendicion_id'], 'rendicion_cuadraturas_rendicion_id_foreign')->references(['id'])->on('rendiciones');
            $table->foreign(['rendicion_recaudador_id'], 'rendicion_cuadraturas_rendicion_recaudador_id_foreign')->references(['id'])->on('rendicion_recaudadores');
        });
        Schema::table('rendicion_encabezados', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_rendicion_encabezados_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'rendicion_encabezados_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'rendicion_encabezados_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('rendicion_recaudadores', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_rendicion_recaudadores_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cobro_id'], 'rendicion_recaudadores_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['disco_id'], 'rendicion_recaudadores_disco_id_foreign')->references(['id'])->on('discos');
            $table->foreign(['estado_id'], 'rendicion_recaudadores_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['recaudador_id'], 'rendicion_recaudadores_recaudador_id_foreign')->references(['id'])->on('recaudadores');
            $table->foreign(['user_id'], 'rendicion_recaudadores_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('rendiciones', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_rendiciones_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['encabezado_id'], 'rendiciones_enccabezado_id_foreign')->references(['id'])->on('comprobante_encabezados');
            $table->foreign(['estado_id'], 'rendiciones_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['rendicion_encabezado_id'], 'rendiciones_rendicion_enccabezado_id_foreign')->references(['id'])->on('rendicion_encabezados');
            $table->foreign(['rendicion_recaudador_id'], 'rendiciones_rendicion_recaudador_id_foreign')->references(['id'])->on('rendicion_recaudadores')->onDelete('set null');
            $table->foreign(['user_id'], 'rendiciones_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('reportes', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'reportes_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'reportes_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'reportes_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'reportes_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('requerimiento_categorias', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_requerimiento_categorias_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['bandeja_email_id'], 'requerimiento_categorias_bandeja_email_id_foreign')->references(['id'])->on('email_bandejas');
            $table->foreign(['estado_id'], 'requerimiento_categorias_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('requerimiento_subcategorias', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_requerimiento_subcategorias_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'requerimiento_subcategorias_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['requerimiento_categoria_id'], 'requerimiento_subcategorias_requerimiento_categoria_id_foreign')->references(['id'])->on('requerimiento_categorias');
        });
        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->foreign(['permission_id'], 'role_has_permissions_permission_id_foreign')->references(['id'])->on('permissions')->onDelete('cascade');
            $table->foreign(['role_id'], 'role_has_permissions_role_id_foreign')->references(['id'])->on('roles')->onDelete('cascade');
        });
        Schema::table('subnominas', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'subnominas_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'subnominas_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'subnominas_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'subnominas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('sucursales', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_sucursales_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('suscripciones', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_suscripciones_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cliente_medio_pago_id'], 'suscripciones_cliente_medio_pago_id_foreign')->references(['id'])->on('cliente_medio_pagos');
            $table->foreign(['estado_id'], 'suscripciones_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'suscripciones_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('suscripciones_documentos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_suscripciones_documentos_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'suscripciones_documentos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['suscripcion_id'], 'suscripciones_documentos_suscripcion_id_foreign')->references(['id'])->on('suscripciones');
        });
        Schema::table('suscripciones_medios_pagos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'suscripciones_medios_pagos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'suscripciones_medios_pagos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['medio_pago_id'], 'suscripciones_medios_pagos_medio_pago_id_foreign')->references(['id'])->on('medio_pagos');
            $table->foreign(['producto_plan_id'], 'suscripciones_medios_pagos_producto_plan_id_foreign')->references(['id'])->on('productos_planes');
            $table->foreign(['user_id'], 'suscripciones_medios_pagos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('suscripciones_tokens', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'suscripciones_tokens_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'suscripciones_tokens_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['suscripcion_medio_pago_id'], 'suscripciones_tokens_suscripcion_medio_pago_id_foreign')->references(['id'])->on('suscripciones_medios_pagos');
            $table->foreign(['user_id'], 'suscripciones_tokens_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('tareas_programadas', function (Blueprint $table) {
            $table->foreign(['estado_id'], 'tareas_programadas_estado_id_foreign')->references(['id'])->on('estados');
        });
        Schema::table('templates', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_templates_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['cobro_id'], 'templates_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'templates_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['proceso_id'], 'templates_proceso_id_foreign')->references(['id'])->on('procesos')->onDelete('set null');
            $table->foreign(['user_id'], 'templates_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('tipo_personas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_tipo_personas_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('unificadores_archivos', function (Blueprint $table) {
            $table->foreign(['disco_id'], 'unificadores_archivos_disco_id_foreign')->references(['id'])->on('discos');
            $table->foreign(['unificador_clientes_id'], 'unificadores_archivos_unificador_clientes_id_foreign')->references(['id'])->on('unificadores_clientes');
            $table->foreign(['user_id'], 'unificadores_archivos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('unificadores_clientes', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'unificador_clientes_cobro_id_foreign')->references(['id'])->on('cobros');
            $table->foreign(['user_id'], 'unificador_clientes_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('unificadores_columnas', function (Blueprint $table) {
            $table->foreign(['columna_id'], 'unificadores_columnas_columna_id_foreign')->references(['id'])->on('columnas');
            $table->foreign(['columna_nomina_id'], 'unificadores_columnas_columna_nomina_id_foreign')->references(['id'])->on('columna_nominas')->onDelete('set null');
            $table->foreign(['unificador_archivos_id'], 'unificadores_columnas_unificador_archivos_id_foreign')->references(['id'])->on('unificadores_archivos');
            $table->foreign(['user_id'], 'unificadores_columnas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('universo_mandatos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_universo_mandatos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('universo_temporal_mandatos', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_universo_temporal_mandatos_empresa_id')->references(['id'])->on('empresas');
        });
        Schema::table('user_accesos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'user_accesos_cobro_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'user_accesos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'user_accesos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_bandejas', function (Blueprint $table) {
            $table->foreign(['bandeja_id'], 'user_bandejas_bandeja_id_foreign')->references(['id'])->on('email_bandejas');
            $table->foreign(['estado_id'], 'user_bandejas_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'user_bandejas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_cartolas', function (Blueprint $table) {
            $table->foreign(['cartola_id'], 'user_cartolas_cartola_id_foreign')->references(['id'])->on('cartolas');
            $table->foreign(['estado_id'], 'user_cartolas_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'user_cartolas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_clientes', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'user_clientes_cliente_foreign')->references(['id'])->on('clientes');
            $table->foreign(['estado_id'], 'user_clientes_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'user_clientes_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_cobros', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'user_nominas_cobro_foreign')->references(['id'])->on('cobros');
            $table->foreign(['estado_id'], 'user_nominas_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_id'], 'user_nominas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_codigos', function (Blueprint $table) {
            $table->foreign(['cobro_id'], 'user_codigos_cobro_foreign')->references(['id'])->on('cobros');
            $table->foreign(['empresa_id'], 'user_codigos_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['estado_id'], 'user_codigos_estado_id_foreign')->references(['id'])->on('estados');
            $table->foreign(['user_acceso_id'], 'user_codigos_user_acceso_id_foreign')->references(['id'])->on('user_accesos');
            $table->foreign(['user_id'], 'user_codigos_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_importadores', function (Blueprint $table) {
            $table->foreign(['importador_id'], 'user_importadores_importador_id_foreign')->references(['id'])->on('importadors');
            $table->foreign(['user_id'], 'user_importadores_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('user_rendiciones', function (Blueprint $table) {
            $table->foreign(['rendicion_id'], 'user_rendiciones_rendicion_id_foreign')->references(['id'])->on('rendicion_encabezados');
            $table->foreign(['user_id'], 'user_rendiciones_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreign(['cargo_id'], 'users_cargo_id_foreign')->references(['id'])->on('cargos');
            $table->foreign(['empresa_id'], 'users_empresa_id_foreign')->references(['id'])->on('empresas');
            $table->foreign(['tipo_persona_id'], 'users_tipo_persona_id_foreign')->references(['id'])->on('tipo_personas');
        });
        Schema::table('visitas', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_visitas_empresa_id')->references(['id'])->on('empresas');
            $table->foreign(['user_id'], 'visitas_user_id_foreign')->references(['id'])->on('users');
        });
        Schema::table('wsps', function (Blueprint $table) {
            $table->foreign(['empresa_id'], 'fk_wsps_empresa_id')->references(['id'])->on('empresas');
        });
    }

    public function down(): void
    {
        Schema::table('wsps', function (Blueprint $table) {
            $table->dropForeign('fk_wsps_empresa_id');
        });
        Schema::table('visitas', function (Blueprint $table) {
            $table->dropForeign('fk_visitas_empresa_id');
            $table->dropForeign('visitas_user_id_foreign');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_cargo_id_foreign');
            $table->dropForeign('users_empresa_id_foreign');
            $table->dropForeign('users_tipo_persona_id_foreign');
        });
        Schema::table('user_rendiciones', function (Blueprint $table) {
            $table->dropForeign('user_rendiciones_rendicion_id_foreign');
            $table->dropForeign('user_rendiciones_user_id_foreign');
        });
        Schema::table('user_importadores', function (Blueprint $table) {
            $table->dropForeign('user_importadores_importador_id_foreign');
            $table->dropForeign('user_importadores_user_id_foreign');
        });
        Schema::table('user_codigos', function (Blueprint $table) {
            $table->dropForeign('user_codigos_cobro_foreign');
            $table->dropForeign('user_codigos_empresa_id_foreign');
            $table->dropForeign('user_codigos_estado_id_foreign');
            $table->dropForeign('user_codigos_user_acceso_id_foreign');
            $table->dropForeign('user_codigos_user_id_foreign');
        });
        Schema::table('user_cobros', function (Blueprint $table) {
            $table->dropForeign('user_nominas_cobro_foreign');
            $table->dropForeign('user_nominas_estado_id_foreign');
            $table->dropForeign('user_nominas_user_id_foreign');
        });
        Schema::table('user_clientes', function (Blueprint $table) {
            $table->dropForeign('user_clientes_cliente_foreign');
            $table->dropForeign('user_clientes_estado_id_foreign');
            $table->dropForeign('user_clientes_user_id_foreign');
        });
        Schema::table('user_cartolas', function (Blueprint $table) {
            $table->dropForeign('user_cartolas_cartola_id_foreign');
            $table->dropForeign('user_cartolas_estado_id_foreign');
            $table->dropForeign('user_cartolas_user_id_foreign');
        });
        Schema::table('user_bandejas', function (Blueprint $table) {
            $table->dropForeign('user_bandejas_bandeja_id_foreign');
            $table->dropForeign('user_bandejas_estado_id_foreign');
            $table->dropForeign('user_bandejas_user_id_foreign');
        });
        Schema::table('user_accesos', function (Blueprint $table) {
            $table->dropForeign('user_accesos_cobro_foreign');
            $table->dropForeign('user_accesos_estado_id_foreign');
            $table->dropForeign('user_accesos_user_id_foreign');
        });
        Schema::table('universo_temporal_mandatos', function (Blueprint $table) {
            $table->dropForeign('fk_universo_temporal_mandatos_empresa_id');
        });
        Schema::table('universo_mandatos', function (Blueprint $table) {
            $table->dropForeign('fk_universo_mandatos_empresa_id');
        });
        Schema::table('unificadores_columnas', function (Blueprint $table) {
            $table->dropForeign('unificadores_columnas_columna_id_foreign');
            $table->dropForeign('unificadores_columnas_columna_nomina_id_foreign');
            $table->dropForeign('unificadores_columnas_unificador_archivos_id_foreign');
            $table->dropForeign('unificadores_columnas_user_id_foreign');
        });
        Schema::table('unificadores_clientes', function (Blueprint $table) {
            $table->dropForeign('unificador_clientes_cobro_id_foreign');
            $table->dropForeign('unificador_clientes_user_id_foreign');
        });
        Schema::table('unificadores_archivos', function (Blueprint $table) {
            $table->dropForeign('unificadores_archivos_disco_id_foreign');
            $table->dropForeign('unificadores_archivos_unificador_clientes_id_foreign');
            $table->dropForeign('unificadores_archivos_user_id_foreign');
        });
        Schema::table('tipo_personas', function (Blueprint $table) {
            $table->dropForeign('fk_tipo_personas_empresa_id');
        });
        Schema::table('templates', function (Blueprint $table) {
            $table->dropForeign('fk_templates_empresa_id');
            $table->dropForeign('templates_cobro_id_foreign');
            $table->dropForeign('templates_estado_id_foreign');
            $table->dropForeign('templates_proceso_id_foreign');
            $table->dropForeign('templates_user_id_foreign');
        });
        Schema::table('tareas_programadas', function (Blueprint $table) {
            $table->dropForeign('tareas_programadas_estado_id_foreign');
        });
        Schema::table('suscripciones_tokens', function (Blueprint $table) {
            $table->dropForeign('suscripciones_tokens_empresa_id_foreign');
            $table->dropForeign('suscripciones_tokens_estado_id_foreign');
            $table->dropForeign('suscripciones_tokens_suscripcion_medio_pago_id_foreign');
            $table->dropForeign('suscripciones_tokens_user_id_foreign');
        });
        Schema::table('suscripciones_medios_pagos', function (Blueprint $table) {
            $table->dropForeign('suscripciones_medios_pagos_empresa_id_foreign');
            $table->dropForeign('suscripciones_medios_pagos_estado_id_foreign');
            $table->dropForeign('suscripciones_medios_pagos_medio_pago_id_foreign');
            $table->dropForeign('suscripciones_medios_pagos_producto_plan_id_foreign');
            $table->dropForeign('suscripciones_medios_pagos_user_id_foreign');
        });
        Schema::table('suscripciones_documentos', function (Blueprint $table) {
            $table->dropForeign('fk_suscripciones_documentos_empresa_id');
            $table->dropForeign('suscripciones_documentos_estado_id_foreign');
            $table->dropForeign('suscripciones_documentos_suscripcion_id_foreign');
        });
        Schema::table('suscripciones', function (Blueprint $table) {
            $table->dropForeign('fk_suscripciones_empresa_id');
            $table->dropForeign('suscripciones_cliente_medio_pago_id_foreign');
            $table->dropForeign('suscripciones_estado_id_foreign');
            $table->dropForeign('suscripciones_user_id_foreign');
        });
        Schema::table('sucursales', function (Blueprint $table) {
            $table->dropForeign('fk_sucursales_empresa_id');
        });
        Schema::table('subnominas', function (Blueprint $table) {
            $table->dropForeign('subnominas_cobro_id_foreign');
            $table->dropForeign('subnominas_empresa_id_foreign');
            $table->dropForeign('subnominas_estado_id_foreign');
            $table->dropForeign('subnominas_user_id_foreign');
        });
        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->dropForeign('role_has_permissions_permission_id_foreign');
            $table->dropForeign('role_has_permissions_role_id_foreign');
        });
        Schema::table('requerimiento_subcategorias', function (Blueprint $table) {
            $table->dropForeign('fk_requerimiento_subcategorias_empresa_id');
            $table->dropForeign('requerimiento_subcategorias_estado_id_foreign');
            $table->dropForeign('requerimiento_subcategorias_requerimiento_categoria_id_foreign');
        });
        Schema::table('requerimiento_categorias', function (Blueprint $table) {
            $table->dropForeign('fk_requerimiento_categorias_empresa_id');
            $table->dropForeign('requerimiento_categorias_bandeja_email_id_foreign');
            $table->dropForeign('requerimiento_categorias_estado_id_foreign');
        });
        Schema::table('reportes', function (Blueprint $table) {
            $table->dropForeign('reportes_cobro_id_foreign');
            $table->dropForeign('reportes_empresa_id_foreign');
            $table->dropForeign('reportes_estado_id_foreign');
            $table->dropForeign('reportes_user_id_foreign');
        });
        Schema::table('rendiciones', function (Blueprint $table) {
            $table->dropForeign('fk_rendiciones_empresa_id');
            $table->dropForeign('rendiciones_enccabezado_id_foreign');
            $table->dropForeign('rendiciones_estado_id_foreign');
            $table->dropForeign('rendiciones_rendicion_enccabezado_id_foreign');
            $table->dropForeign('rendiciones_rendicion_recaudador_id_foreign');
            $table->dropForeign('rendiciones_user_id_foreign');
        });
        Schema::table('rendicion_recaudadores', function (Blueprint $table) {
            $table->dropForeign('fk_rendicion_recaudadores_empresa_id');
            $table->dropForeign('rendicion_recaudadores_cobro_id_foreign');
            $table->dropForeign('rendicion_recaudadores_disco_id_foreign');
            $table->dropForeign('rendicion_recaudadores_estado_id_foreign');
            $table->dropForeign('rendicion_recaudadores_recaudador_id_foreign');
            $table->dropForeign('rendicion_recaudadores_user_id_foreign');
        });
        Schema::table('rendicion_encabezados', function (Blueprint $table) {
            $table->dropForeign('fk_rendicion_encabezados_empresa_id');
            $table->dropForeign('rendicion_encabezados_estado_id_foreign');
            $table->dropForeign('rendicion_encabezados_user_id_foreign');
        });
        Schema::table('rendicion_cuadraturas', function (Blueprint $table) {
            $table->dropForeign('fk_rendicion_cuadraturas_empresa_id');
            $table->dropForeign('rendicion_cuadraturas_deuda_id_foreign');
            $table->dropForeign('rendicion_cuadraturas_rendicion_enccabezado_id_foreign');
            $table->dropForeign('rendicion_cuadraturas_rendicion_id_foreign');
            $table->dropForeign('rendicion_cuadraturas_rendicion_recaudador_id_foreign');
        });
        Schema::table('rendicion_cierres', function (Blueprint $table) {
            $table->dropForeign('fk_rendicion_cierres_empresa_id');
            $table->dropForeign('rendicion_cierres_estado_id_foreign');
        });
        Schema::table('recaudadores', function (Blueprint $table) {
            $table->dropForeign('fk_recaudadores_empresa_id');
            $table->dropForeign('recaudadores_estado_id_foreign');
        });
        Schema::table('productos_planes_detalles', function (Blueprint $table) {
            $table->dropForeign('productos_planes_detalles_producto_detalle_id_foreign');
            $table->dropForeign('productos_planes_detalles_producto_plan_id_foreign');
        });
        Schema::table('productos_detalles', function (Blueprint $table) {
            $table->dropForeign('productos_detalles_producto_id_foreign');
        });
        Schema::table('proceso_users', function (Blueprint $table) {
            $table->dropForeign('fk_proceso_users_empresa_id');
            $table->dropForeign('proceso_users_email_bandeja_id_foreign');
            $table->dropForeign('proceso_users_estado_id_foreign');
            $table->dropForeign('proceso_users_proceso_id_foreign');
            $table->dropForeign('proceso_users_user_id_foreign');
        });
        Schema::table('proceso_seleccionados', function (Blueprint $table) {
            $table->dropForeign('fk_proceso_seleccionados_empresa_id');
            $table->dropForeign('proceso_seleccionados_cobro_id_foreign');
            $table->dropForeign('proceso_seleccionados_estado_id_foreign');
            $table->dropForeign('proceso_seleccionados_proceso_id_foreign');
        });
        Schema::table('proceso_parametros', function (Blueprint $table) {
            $table->dropForeign('fk_proceso_parametros_empresa_id');
            $table->dropForeign('proceso_parametros_estado_id_foreign');
            $table->dropForeign('proceso_parametros_proceso_seleccionado_id_foreign');
        });
        Schema::table('previsiones', function (Blueprint $table) {
            $table->dropForeign('previsiones_estado_id_foreign');
        });
        Schema::table('polizas', function (Blueprint $table) {
            $table->dropForeign('fk_polizas_empresa_id');
            $table->dropForeign('polizas_cobro_id_foreign');
            $table->dropForeign('polizas_estado_id_foreign');
        });
        Schema::table('poliza_grupos', function (Blueprint $table) {
            $table->dropForeign('fk_poliza_grupos_empresa_id');
            $table->dropForeign('poliza_grupos_cobro_id_foreign');
            $table->dropForeign('poliza_grupos_estado_id_foreign');
        });
        Schema::table('parentescos', function (Blueprint $table) {
            $table->dropForeign('fk_parentescos_empresa_id');
            $table->dropForeign('parentescos_estado_id_foreign');
        });
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropForeign('pagos_cobro_foreign');
            $table->dropForeign('pagos_empresa_id_foreign');
            $table->dropForeign('pagos_estado_id_foreign');
            $table->dropForeign('pagos_user_id_foreign');
        });
        Schema::table('otp_codigos', function (Blueprint $table) {
            $table->dropForeign('fk_otp_codigos_empresa_id');
            $table->dropForeign('otp_codigos_estado_id_foreign');
        });
        Schema::table('notificacions', function (Blueprint $table) {
            $table->dropForeign('fk_notificacions_empresa_id');
            $table->dropForeign('notificacions_deuda_id_foreign');
            $table->dropForeign('notificacions_user_id_foreign');
        });
        Schema::table('notificacion_bitacoras', function (Blueprint $table) {
            $table->dropForeign('fk_notificacion_bitacoras_empresa_id');
        });
        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->dropForeign('model_has_roles_role_id_foreign');
        });
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->dropForeign('model_has_permissions_permission_id_foreign');
        });
        Schema::table('medio_pagos', function (Blueprint $table) {
            $table->dropForeign('medio_pagos_estado_id_foreign');
        });
        Schema::table('mallas_procesos', function (Blueprint $table) {
            $table->dropForeign('fk_mallas_procesos_empresa_id');
            $table->dropForeign('mallas_procesos_estado_id_foreign');
        });
        Schema::table('mallas_encabezados', function (Blueprint $table) {
            $table->dropForeign('fk_mallas_encabezados_empresa_id');
            $table->dropForeign('mallas_encabezados_estado_id_foreign');
        });
        Schema::table('mallas_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_mallas_detalles_empresa_id');
            $table->dropForeign('mallas_detalles_estado_id_foreign');
            $table->dropForeign('mallas_detalles_malla_encabezado_id_foreign');
            $table->dropForeign('mallas_detalles_malla_proceso_id_foreign');
        });
        Schema::table('links', function (Blueprint $table) {
            $table->dropForeign('links_cobro_id_foreign');
            $table->dropForeign('links_empresa_id_foreign');
            $table->dropForeign('links_estado_id_foreign');
            $table->dropForeign('links_user_id_foreign');
        });
        Schema::table('link_grupos', function (Blueprint $table) {
            $table->dropForeign('fk_link_grupos_empresa_id');
            $table->dropForeign('link_grupos_estado_id_foreign');
            $table->dropForeign('link_grupos_link_id_foreign');
            $table->dropForeign('link_grupos_poliza_grupo_id_foreign');
        });
        Schema::table('kpis', function (Blueprint $table) {
            $table->dropForeign('fk_kpis_empresa_id');
            $table->dropForeign('kpis_cobro_id_foreign');
        });
        Schema::table('kpi_seguimientos', function (Blueprint $table) {
            $table->dropForeign('fk_kpi_seguimientos_empresa_id');
            $table->dropForeign('kpi_seguimientos_kpi_id_foreign');
            $table->dropForeign('kpi_seguimientos_kpi_meta_id_foreign');
        });
        Schema::table('kpi_metas', function (Blueprint $table) {
            $table->dropForeign('fk_kpi_metas_empresa_id');
            $table->dropForeign('kpi_metas_kpi_id_foreign');
        });
        Schema::table('kpi_logicas', function (Blueprint $table) {
            $table->dropForeign('fk_kpi_logicas_empresa_id');
            $table->dropForeign('kpi_logicas_kpi_id_foreign');
        });
        Schema::table('importadors', function (Blueprint $table) {
            $table->dropForeign('importadors_disco_id_foreign');
            $table->dropForeign('importadors_empresa_id_foreign');
            $table->dropForeign('importadors_user_id_foreign');
        });
        Schema::table('graficos', function (Blueprint $table) {
            $table->dropForeign('fk_graficos_empresa_id');
            $table->dropForeign('graficos_estado_id_foreign');
        });
        Schema::table('grafico_columnas', function (Blueprint $table) {
            $table->dropForeign('fk_grafico_columnas_empresa_id');
            $table->dropForeign('grafico_columnas_columna_id_foreign');
            $table->dropForeign('grafico_columnas_grafico_id_foreign');
        });
        Schema::table('glosa_historicos', function (Blueprint $table) {
            $table->dropForeign('glosa_historicos_cartola_id_foreign');
            $table->dropForeign('glosa_historicos_empresa_id_foreign');
            $table->dropForeign('glosa_historicos_user_id_foreign');
        });
        Schema::table('form_mapping_profiles', function (Blueprint $table) {
            $table->dropForeign('form_mapping_profiles_updated_by_foreign');
        });
        Schema::table('form_import_files', function (Blueprint $table) {
            $table->dropForeign('form_import_files_form_batch_id_foreign');
            $table->dropForeign('form_import_files_form_document_id_foreign');
        });
        Schema::table('form_fields', function (Blueprint $table) {
            $table->dropForeign('form_fields_edited_by_foreign');
            $table->dropForeign('form_fields_form_document_id_foreign');
        });
        Schema::table('form_field_mappings', function (Blueprint $table) {
            $table->dropForeign('form_field_mappings_deuda_campo_id_foreign');
            $table->dropForeign('form_field_mappings_form_mapping_profile_id_foreign');
        });
        Schema::table('form_documents', function (Blueprint $table) {
            $table->dropForeign('form_documents_form_batch_id_foreign');
            $table->dropForeign('form_documents_reviewed_by_foreign');
        });
        Schema::table('form_document_reviews', function (Blueprint $table) {
            $table->dropForeign('form_document_reviews_form_document_id_foreign');
            $table->dropForeign('form_document_reviews_user_id_foreign');
        });
        Schema::table('form_document_pages', function (Blueprint $table) {
            $table->dropForeign('form_document_pages_form_document_id_foreign');
        });
        Schema::table('form_despacho_documentos', function (Blueprint $table) {
            $table->dropForeign('form_despacho_documentos_form_despacho_id_foreign');
        });
        Schema::table('form_despacho', function (Blueprint $table) {
            $table->dropForeign('form_despacho_user_id_foreign');
        });
        Schema::table('form_batches', function (Blueprint $table) {
            $table->dropForeign('form_batches_user_id_foreign');
        });
        Schema::table('flujos', function (Blueprint $table) {
            $table->dropForeign('user_flujos_estado_id_foreign');
            $table->dropForeign('user_flujos_user_id_foreign');
        });
        Schema::table('estado_modulos', function (Blueprint $table) {
            $table->dropForeign('estado_modulos_estado_id_foreign');
        });
        Schema::table('escaneos', function (Blueprint $table) {
            $table->dropForeign('escaneos_cobro_id_foreign');
            $table->dropForeign('escaneos_empresa_id_foreign');
            $table->dropForeign('escaneos_estado_id_foreign');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->dropForeign('envio_emails_cobro_id_foreign');
            $table->dropForeign('envio_emails_deuda_id_foreign');
            $table->dropForeign('envio_emails_empresa_id_foreign');
            $table->dropForeign('envio_emails_estado_id_foreign');
            $table->dropForeign('envio_emails_user_id_foreign');
        });
        Schema::table('envio_email_seguimientos', function (Blueprint $table) {
            $table->dropForeign('envio_email_seguimientos_cobro_id_foreign');
            $table->dropForeign('envio_email_seguimientos_envio_email_id_foreign');
            $table->dropForeign('envio_email_seguimientos_subnomina_id_foreign');
            $table->dropForeign('fk_envio_email_seguimientos_empresa_id');
        });
        Schema::table('empleadores', function (Blueprint $table) {
            $table->dropForeign('empleadores_cobro_id_foreign');
            $table->dropForeign('empleadores_empresa_id_foreign');
            $table->dropForeign('empleadores_estado_id_foreign');
        });
        Schema::table('emails', function (Blueprint $table) {
            $table->dropForeign('emails_cobro_foreign');
            $table->dropForeign('emails_email_bandeja_id_foreign');
            $table->dropForeign('emails_empresa_id_foreign');
            $table->dropForeign('emails_estado_id_foreign');
            $table->dropForeign('emails_requerimiento_subcategoria_id_foreign');
            $table->dropForeign('emails_user_id_foreign');
        });
        Schema::table('email_mails', function (Blueprint $table) {
            $table->dropForeign('email_mails_cobro_id_foreign');
            $table->dropForeign('email_mails_email_id_foreign');
            $table->dropForeign('email_mails_empresa_id_foreign');
            $table->dropForeign('email_mails_estado_id_foreign');
        });
        Schema::table('email_bandejas', function (Blueprint $table) {
            $table->dropForeign('email_bandejas_cobro_foreign');
            $table->dropForeign('email_bandejas_empresa_id_foreign');
            $table->dropForeign('email_bandejas_estado_foreign');
        });
        Schema::table('email_archivos', function (Blueprint $table) {
            $table->dropForeign('email_archivos_cobro_id_foreign');
            $table->dropForeign('email_archivos_email_id_foreign');
            $table->dropForeign('email_archivos_empresa_id_foreign');
            $table->dropForeign('email_archivos_estado_id_foreign');
        });
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropForeign('documentos_cobro_id_foreign');
            $table->dropForeign('documentos_deuda_id_foreign');
            $table->dropForeign('documentos_empresa_id_foreign');
            $table->dropForeign('documentos_user_id_foreign');
        });
        Schema::table('documento_comprobantes', function (Blueprint $table) {
            $table->dropForeign('documento_comprobantes_cobro_id_foreign');
            $table->dropForeign('documento_comprobantes_estado_id_foreign');
            $table->dropForeign('documento_comprobantes_user_id_foreign');
            $table->dropForeign('fk_documento_comprobantes_empresa_id');
        });
        Schema::table('discos', function (Blueprint $table) {
            $table->dropForeign('discos_estado_id_foreign');
            $table->dropForeign('discos_proceso_id_foreign');
            $table->dropForeign('fk_discos_empresa_id');
        });
        Schema::table('deudas', function (Blueprint $table) {
            $table->dropForeign('deudas_cliente_id_foreign');
            $table->dropForeign('deudas_cobro_id_foreign');
            $table->dropForeign('deudas_empresa_id_foreign');
            $table->dropForeign('deudas_medio_pago_id_foreign');
            $table->dropForeign('deudas_subnomina_id_foreign');
            $table->dropForeign('deudas_user_id_foreign');
        });
        Schema::table('deuda_auditorias', function (Blueprint $table) {
            $table->dropForeign('deuda_auditorias_cobro_id_foreign');
            $table->dropForeign('deuda_auditorias_empresa_id_foreign');
            $table->dropForeign('deuda_auditorias_subnomina_id_foreign');
        });
        Schema::table('destinatarios', function (Blueprint $table) {
            $table->dropForeign('destinatarios_estado_id_foreign');
            $table->dropForeign('destinatarios_proceso_id_foreign');
            $table->dropForeign('fk_destinatarios_empresa_id');
        });
        Schema::table('debitos', function (Blueprint $table) {
            $table->dropForeign('debitos_cliente_id_foreign');
            $table->dropForeign('debitos_cobro_id_foreign');
            $table->dropForeign('debitos_empresa_id_foreign');
            $table->dropForeign('debitos_estado_id_foreign');
            $table->dropForeign('debitos_subnomina_id_foreign');
            $table->dropForeign('debitos_user_id_foreign');
        });
        Schema::table('datos_cierres', function (Blueprint $table) {
            $table->dropForeign('datos_cierres_estado_id_foreign');
            $table->dropForeign('datos_cierres_user_id_foreign');
            $table->dropForeign('fk_datos_cierres_empresa_id');
        });
        Schema::table('creditos', function (Blueprint $table) {
            $table->dropForeign('creditos_cartola_id_foreign');
            $table->dropForeign('creditos_empresa_id_foreign');
            $table->dropForeign('creditos_user_id_foreign');
        });
        Schema::table('contactos', function (Blueprint $table) {
            $table->dropForeign('contactos_cliente_id_foreign');
            $table->dropForeign('contactos_cobro_id_foreign');
            $table->dropForeign('contactos_empresa_id_foreign');
        });
        Schema::table('configuraciones_globales', function (Blueprint $table) {
            $table->dropForeign('fk_configuraciones_globales_empresa_id');
        });
        Schema::table('configuraciones_bandejas', function (Blueprint $table) {
            $table->dropForeign('configuraciones_bandejas_bandeja_id_foreign');
            $table->dropForeign('configuraciones_bandejas_nomina_id_foreign');
            $table->dropForeign('fk_configuraciones_bandejas_empresa_id');
        });
        Schema::table('configuraciones', function (Blueprint $table) {
            $table->dropForeign('configuraciones_cobro_id_foreign');
            $table->dropForeign('configuraciones_proceso_id_foreign');
            $table->dropForeign('fk_configuraciones_empresa_id');
        });
        Schema::table('comunicaciones_ciclos', function (Blueprint $table) {
            $table->dropForeign('comunicaciones_ciclos_comunicaciones_id_foreign');
            $table->dropForeign('comunicaciones_ciclos_estado_id_foreign');
            $table->dropForeign('comunicaciones_ciclos_template_id_foreign');
            $table->dropForeign('fk_comunicaciones_ciclos_empresa_id');
        });
        Schema::table('comunicaciones', function (Blueprint $table) {
            $table->dropForeign('comunicaciones_cobro_id_foreign');
            $table->dropForeign('comunicaciones_estado_id_foreign');
            $table->dropForeign('fk_comunicaciones_empresa_id');
        });
        Schema::table('comprobante_encabezados', function (Blueprint $table) {
            $table->dropForeign('comprobante_encabezados_caja_id_foreign');
            $table->dropForeign('comprobante_encabezados_empresa_id_foreign');
            $table->dropForeign('comprobante_encabezados_estado_id_foreign');
            $table->dropForeign('comprobante_encabezados_user_id_foreign');
        });
        Schema::table('comprobante_detalles', function (Blueprint $table) {
            $table->dropForeign('comprobante_detalles_caja_id_foreign');
            $table->dropForeign('comprobante_detalles_cobro_id_foreign');
            $table->dropForeign('comprobante_detalles_concepto_id_foreign');
            $table->dropForeign('comprobante_detalles_credito_id_foreign');
            $table->dropForeign('comprobante_detalles_debito_id_foreign');
            $table->dropForeign('comprobante_detalles_empresa_id_foreign');
            $table->dropForeign('comprobante_detalles_estado_id_foreign');
            $table->dropForeign('comprobante_detalles_rendicion_id_foreign');
            $table->dropForeign('comprobante_detalles_user_id_foreign');
        });
        Schema::table('comprobante_conceptos_grupos', function (Blueprint $table) {
            $table->dropForeign('comprobante_conceptos_grupos_concepto_id_foreign');
            $table->dropForeign('comprobante_conceptos_grupos_estado_id_foreign');
            $table->dropForeign('fk_comprobante_conceptos_grupos_empresa_id');
        });
        Schema::table('comprobante_conceptos', function (Blueprint $table) {
            $table->dropForeign('comprobante_conceptos_estado_id_foreign');
            $table->dropForeign('fk_comprobante_conceptos_empresa_id');
        });
        Schema::table('columna_nominas', function (Blueprint $table) {
            $table->dropForeign('columna_nominas_cobro_id_foreign');
            $table->dropForeign('columna_nominas_columna_id_foreign');
            $table->dropForeign('columna_nominas_rendicion_recaudador_id_foreign');
            $table->dropForeign('fk_columna_nominas_empresa_id');
        });
        Schema::table('columna_nomina_personalizadas', function (Blueprint $table) {
            $table->dropForeign('columna_nomina_personalizadas_cobro_id_foreign');
            $table->dropForeign('columna_nomina_personalizadas_columna_id_foreign');
            $table->dropForeign('columna_nomina_personalizadas_user_id_foreign');
            $table->dropForeign('fk_columna_nomina_personalizadas_empresa_id');
        });
        Schema::table('columna_informes', function (Blueprint $table) {
            $table->dropForeign('columna_informes_cobro_id_foreign');
            $table->dropForeign('fk_columna_informes_empresa_id');
        });
        Schema::table('columna_informe_hojas', function (Blueprint $table) {
            $table->dropForeign('columna_informe_hojas_columna_informe_id_foreign');
            $table->dropForeign('columna_informe_hojas_estado_id_foreign');
            $table->dropForeign('fk_columna_informe_hojas_empresa_id');
        });
        Schema::table('columna_informe_filtros', function (Blueprint $table) {
            $table->dropForeign('columna_informe_filtros_columna_id_foreign');
            $table->dropForeign('columna_informe_filtros_columna_informe_id_foreign');
            $table->dropForeign('columna_informe_filtros_estado_id_foreign');
            $table->dropForeign('fk_columna_informe_filtros_empresa_id');
        });
        Schema::table('columna_informe_detalles', function (Blueprint $table) {
            $table->dropForeign('columna_informe_detalles_cobro_id_foreign');
            $table->dropForeign('columna_informe_detalles_columna_id_foreign');
            $table->dropForeign('columna_informe_detalles_columnainforme_id_foreign');
            $table->dropForeign('fk_columna_informe_detalles_empresa_id');
        });
        Schema::table('codigos', function (Blueprint $table) {
            $table->dropForeign('fk_codigos_empresa_id');
        });
        Schema::table('cobros_parametros', function (Blueprint $table) {
            $table->dropForeign('cobros_parametros_cobro_id_foreign');
            $table->dropForeign('fk_cobros_parametros_empresa_id');
        });
        Schema::table('cobros', function (Blueprint $table) {
            $table->dropForeign('cobros_empresa_id_foreign');
            $table->dropForeign('fk_cobro_user_id');
        });
        Schema::table('cobro_logicas', function (Blueprint $table) {
            $table->dropForeign('cobro_logicas_cobro_id_foreign');
            $table->dropForeign('fk_cobro_logicas_empresa_id');
        });
        Schema::table('cobro_comunicaciones', function (Blueprint $table) {
            $table->dropForeign('cobro_comunicaciones_cobro_id_foreign');
            $table->dropForeign('cobro_comunicaciones_estado_id_foreign');
            $table->dropForeign('cobro_comunicaciones_template_id_foreign');
            $table->dropForeign('cobro_comunicaciones_user_id_foreign');
            $table->dropForeign('fk_cobro_comunicaciones_empresa_id');
        });
        Schema::table('cobro_comprobantes', function (Blueprint $table) {
            $table->dropForeign('cobro_comprobantes_cobro_id_foreign');
            $table->dropForeign('cobro_comprobantes_estado_id_foreign');
            $table->dropForeign('cobro_comprobantes_user_id_foreign');
            $table->dropForeign('fk_cobro_comprobantes_empresa_id');
        });
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropForeign('clientes_cobro_id_foreign');
            $table->dropForeign('clientes_empresa_id_foreign');
        });
        Schema::table('cliente_parametros_codigos', function (Blueprint $table) {
            $table->dropForeign('cliente_parametros_codigos_cliente_id_foreign');
            $table->dropForeign('cliente_parametros_codigos_cobro_id_foreign');
            $table->dropForeign('cliente_parametros_codigos_estado_id_foreign');
            $table->dropForeign('cliente_parametros_codigos_user_id_foreign');
            $table->dropForeign('fk_cliente_parametros_codigos_empresa_id');
        });
        Schema::table('cliente_parametros', function (Blueprint $table) {
            $table->dropForeign('cliente_parametros_cliente_id_foreign');
            $table->dropForeign('cliente_parametros_cobro_id_foreign');
            $table->dropForeign('cliente_parametros_estado_id_foreign');
            $table->dropForeign('cliente_parametros_user_id_foreign');
            $table->dropForeign('fk_cliente_parametros_empresa_id');
        });
        Schema::table('cliente_medio_pagos', function (Blueprint $table) {
            $table->dropForeign('cliente_medio_pagos_cliente_id_foreign');
            $table->dropForeign('cliente_medio_pagos_estado_id_foreign');
            $table->dropForeign('cliente_medio_pagos_medio_pago_id_foreign');
            $table->dropForeign('cliente_medio_pagos_user_id_foreign');
            $table->dropForeign('fk_cliente_medio_pagos_empresa_id');
        });
        Schema::table('chats_mensajes', function (Blueprint $table) {
            $table->dropForeign('chats_mensajes_asigna_id_foreign');
            $table->dropForeign('chats_mensajes_chat_id_foreign');
            $table->dropForeign('chats_mensajes_estado_id_foreign');
            $table->dropForeign('chats_mensajes_user_id_foreign');
        });
        Schema::table('chats', function (Blueprint $table) {
            $table->dropForeign('chats_estado_id_foreign');
            $table->dropForeign('chats_user_asigna_id_foreign');
            $table->dropForeign('chats_user_id_foreign');
        });
        Schema::table('cartolas_sucursales', function (Blueprint $table) {
            $table->dropForeign('cartolas_sucursales_cartola_id_foreign');
            $table->dropForeign('cartolas_sucursales_estado_id_foreign');
            $table->dropForeign('cartolas_sucursales_sucursal_id_foreign');
            $table->dropForeign('fk_cartolas_sucursales_empresa_id');
        });
        Schema::table('cartolas', function (Blueprint $table) {
            $table->dropForeign('cartolas_banco_id_foreign');
            $table->dropForeign('cartolas_cobro_id_foreign');
            $table->dropForeign('cartolas_empresa_id_foreign');
            $table->dropForeign('cartolas_user_id_foreign');
        });
        Schema::table('cartola_users', function (Blueprint $table) {
            $table->dropForeign('cartola_users_cartola_id_foreign');
            $table->dropForeign('cartola_users_empresa_id_foreign');
            $table->dropForeign('cartola_users_user_id_foreign');
        });
        Schema::table('cartola_frecuencias', function (Blueprint $table) {
            $table->dropForeign('cartola_frecuencias_cartola_id_foreign');
            $table->dropForeign('cartola_frecuencias_empresa_id_foreign');
        });
        Schema::table('cartola_clasificaciones', function (Blueprint $table) {
            $table->dropForeign('fk_cartola_clasificaciones_empresa_id');
        });
        Schema::table('cargos', function (Blueprint $table) {
            $table->dropForeign('fk_cargos_empresa_id');
        });
        Schema::table('calls', function (Blueprint $table) {
            $table->dropForeign('calls_call_case_id_foreign');
            $table->dropForeign('calls_call_script_id_foreign');
        });
        Schema::table('call_transcripts', function (Blueprint $table) {
            $table->dropForeign('call_transcripts_call_id_foreign');
        });
        Schema::table('call_conclusions', function (Blueprint $table) {
            $table->dropForeign('call_conclusions_call_case_id_foreign');
            $table->dropForeign('call_conclusions_call_id_foreign');
        });
        Schema::table('call_cases', function (Blueprint $table) {
            $table->dropForeign('call_cases_call_script_id_foreign');
        });
        Schema::table('cajas', function (Blueprint $table) {
            $table->dropForeign('cajas_empresa_id_foreign');
            $table->dropForeign('cajas_estado_id_foreign');
            $table->dropForeign('cajas_user_id_foreign');
        });
        Schema::table('brevos', function (Blueprint $table) {
            $table->dropForeign('fk_brevos_empresa_id');
        });
        Schema::table('bovedas', function (Blueprint $table) {
            $table->dropForeign('bovedas_user_id_foreign');
            $table->dropForeign('fk_bovedas_empresa_id');
        });
        Schema::table('bitacoras', function (Blueprint $table) {
            $table->dropForeign('bitacoras_bitacora_tipo_id_foreign');
            $table->dropForeign('bitacoras_cobro_id_foreign');
            $table->dropForeign('bitacoras_empresa_id_foreign');
            $table->dropForeign('bitacoras_user_id_foreign');
        });
        Schema::table('bitacora_tipos', function (Blueprint $table) {
            $table->dropForeign('bitacora_tipos_cobro_id_foreign');
            $table->dropForeign('bitacora_tipos_empresa_id_foreign');
            $table->dropForeign('bitacora_tipos_estado_id_foreign');
        });
        Schema::table('bitacora_procesos', function (Blueprint $table) {
            $table->dropForeign('bitacora_procesos_cobro_id_foreign');
            $table->dropForeign('bitacora_procesos_empresa_id_foreign');
            $table->dropForeign('bitacora_procesos_user_id_foreign');
        });
        Schema::table('bitacora_alertas', function (Blueprint $table) {
            $table->dropForeign('bitacora_alertas_deuda_id_foreign');
            $table->dropForeign('bitacora_alertas_estado_id_foreign');
            $table->dropForeign('bitacora_alertas_user_id_foreign');
            $table->dropForeign('fk_bitacora_alertas_empresa_id');
        });
        Schema::table('bases', function (Blueprint $table) {
            $table->dropForeign('bases_estado_id_foreign');
            $table->dropForeign('fk_bases_empresa_id');
        });
        Schema::table('auxiliares', function (Blueprint $table) {
            $table->dropForeign('auxiliares_estado_id_foreign');
            $table->dropForeign('fk_auxiliares_empresa_id');
        });
        Schema::table('auditorias_detalles', function (Blueprint $table) {
            $table->dropForeign('auditorias_detalles_auditoria_concepto_id_foreign');
            $table->dropForeign('auditorias_detalles_auditoria_id_foreign');
            $table->dropForeign('auditorias_detalles_cobro_id_foreign');
            $table->dropForeign('auditorias_detalles_estado_id_foreign');
            $table->dropForeign('auditorias_detalles_user_id_foreign');
            $table->dropForeign('fk_auditorias_detalles_empresa_id');
        });
        Schema::table('auditorias_conceptos', function (Blueprint $table) {
            $table->dropForeign('auditorias_conceptos_auditoria_id_foreign');
            $table->dropForeign('auditorias_conceptos_cobro_id_foreign');
            $table->dropForeign('auditorias_conceptos_estado_id_foreign');
            $table->dropForeign('auditorias_conceptos_user_id_foreign');
            $table->dropForeign('fk_auditorias_conceptos_empresa_id');
        });
        Schema::table('auditorias', function (Blueprint $table) {
            $table->dropForeign('auditorias_cobro_id_foreign');
            $table->dropForeign('auditorias_estado_id_foreign');
            $table->dropForeign('auditorias_user_id_foreign');
            $table->dropForeign('fk_auditorias_empresa_id');
        });
        Schema::table('apps', function (Blueprint $table) {
            $table->dropForeign('apps_estado_id_foreign');
            $table->dropForeign('fk_apps_empresa_id');
        });
        Schema::table('agrupadores', function (Blueprint $table) {
            $table->dropForeign('agrupadores_estado_id_foreign');
            $table->dropForeign('agrupadores_user_id_foreign');
            $table->dropForeign('fk_agrupadores_empresa_id');
        });
        Schema::table('agenda_procesos', function (Blueprint $table) {
            $table->dropForeign('importar_procesos_cobro_id_foreign');
            $table->dropForeign('importar_procesos_empresa_id_foreign');
            $table->dropForeign('importar_procesos_estado_id_foreign');
            $table->dropForeign('importar_procesos_user_id_foreign');
        });
        Schema::table('agenda_proceso_detalles', function (Blueprint $table) {
            $table->dropForeign('agenda_proceso_detalles_agenda_id_foreign');
            $table->dropForeign('agenda_proceso_detalles_estado_id_foreign');
        });
    }
};
