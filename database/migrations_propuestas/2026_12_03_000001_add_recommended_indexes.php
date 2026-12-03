<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PROPUESTA (no incluida en la línea base): índices recomendados según las consultas del código
 * y el tamaño de las tablas. Revisar en QA y crear en horario de baja carga (MySQL 8 crea índices
 * en línea con ALGORITHM=INPLACE, sin bloquear escrituras en la mayoría de los casos).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deudas', function (Blueprint $table) {
            $table->index(['cobro_id', 'periodo'], 'idx_deudas_cobro_id_periodo');
            $table->index(['estado_id'], 'idx_deudas_estado_id');
            $table->index(['estado'], 'idx_deudas_estado');
            $table->index(['intermediario'], 'idx_deudas_intermediario');
        });
        Schema::table('debitos', function (Blueprint $table) {
            $table->index(['cobro_id', 'periodo'], 'idx_debitos_cobro_id_periodo');
            $table->index(['rut'], 'idx_debitos_rut');
            $table->index(['contrato'], 'idx_debitos_contrato');
        });
        Schema::table('bitacoras', function (Blueprint $table) {
            $table->index(['cobro_id', 'clasificacion'], 'idx_bitacoras_cobro_id_clasificacion');
            $table->index(['rut'], 'idx_bitacoras_rut');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->index(['cobro_id', 'subnomina_id'], 'idx_alodesk_llamadas_cobro_id_subnomina_id');
            $table->index(['calldate'], 'idx_alodesk_llamadas_calldate');
            $table->index(['type', 'estado'], 'idx_alodesk_llamadas_type_estado');
            $table->index(['deuda_id'], 'idx_alodesk_llamadas_deuda_id');
        });
        Schema::table('contactos', function (Blueprint $table) {
            $table->index(['codigo', 'tipo'], 'idx_contactos_codigo_tipo');
            $table->index(['estado_id'], 'idx_contactos_estado_id');
        });
        Schema::table('auxiliares', function (Blueprint $table) {
            $table->index(['empresa_id', 'titulo', 'key'], 'idx_auxiliares_empresa_id_titulo_key');
        });
        Schema::table('visitas', function (Blueprint $table) {
            $table->index(['created_at'], 'idx_visitas_created_at');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->index(['mensaje_id'], 'idx_envio_emails_mensaje_id');
        });
        Schema::table('envio_email_seguimientos', function (Blueprint $table) {
            $table->index(['mensaje_id'], 'idx_envio_email_seguimientos_mensaje_id');
        });
    }

    public function down(): void
    {
        Schema::table('deudas', function (Blueprint $table) {
            $table->dropIndex('idx_deudas_cobro_id_periodo');
            $table->dropIndex('idx_deudas_estado_id');
            $table->dropIndex('idx_deudas_estado');
            $table->dropIndex('idx_deudas_intermediario');
        });
        Schema::table('debitos', function (Blueprint $table) {
            $table->dropIndex('idx_debitos_cobro_id_periodo');
            $table->dropIndex('idx_debitos_rut');
            $table->dropIndex('idx_debitos_contrato');
        });
        Schema::table('bitacoras', function (Blueprint $table) {
            $table->dropIndex('idx_bitacoras_cobro_id_clasificacion');
            $table->dropIndex('idx_bitacoras_rut');
        });
        Schema::table('alodesk_llamadas', function (Blueprint $table) {
            $table->dropIndex('idx_alodesk_llamadas_cobro_id_subnomina_id');
            $table->dropIndex('idx_alodesk_llamadas_calldate');
            $table->dropIndex('idx_alodesk_llamadas_type_estado');
            $table->dropIndex('idx_alodesk_llamadas_deuda_id');
        });
        Schema::table('contactos', function (Blueprint $table) {
            $table->dropIndex('idx_contactos_codigo_tipo');
            $table->dropIndex('idx_contactos_estado_id');
        });
        Schema::table('auxiliares', function (Blueprint $table) {
            $table->dropIndex('idx_auxiliares_empresa_id_titulo_key');
        });
        Schema::table('visitas', function (Blueprint $table) {
            $table->dropIndex('idx_visitas_created_at');
        });
        Schema::table('envio_emails', function (Blueprint $table) {
            $table->dropIndex('idx_envio_emails_mensaje_id');
        });
        Schema::table('envio_email_seguimientos', function (Blueprint $table) {
            $table->dropIndex('idx_envio_email_seguimientos_mensaje_id');
        });
    }
};
