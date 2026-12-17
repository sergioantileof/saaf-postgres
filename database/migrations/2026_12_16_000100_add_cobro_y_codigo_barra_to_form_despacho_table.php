<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Despacho de documentos: agrega a `form_despacho` la nómina (cobro_id) y el código de barras.
 *
 * - codigo_barra es único: el mismo número nunca se repite entre despachos. Es nullable para
 *   no romper filas antiguas (MySQL y PostgreSQL permiten varios NULL en un índice único).
 * - Compatible con MySQL 8 y PostgreSQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('form_despacho', function (Blueprint $table) {
            if (! Schema::hasColumn('form_despacho', 'cobro_id')) {
                $table->bigInteger('cobro_id', false, true)->nullable()->after('user_id');
                $table->index(['cobro_id'], 'form_despacho_cobro_id_index');
            }

            if (! Schema::hasColumn('form_despacho', 'codigo_barra')) {
                $table->string('codigo_barra', 20)->nullable()->after('cantidad_documentos');
                $table->unique(['codigo_barra'], 'form_despacho_codigo_barra_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('form_despacho', function (Blueprint $table) {
            if (Schema::hasColumn('form_despacho', 'codigo_barra')) {
                $table->dropUnique('form_despacho_codigo_barra_unique');
                $table->dropColumn('codigo_barra');
            }

            if (Schema::hasColumn('form_despacho', 'cobro_id')) {
                $table->dropIndex('form_despacho_cobro_id_index');
                $table->dropColumn('cobro_id');
            }
        });
    }
};
