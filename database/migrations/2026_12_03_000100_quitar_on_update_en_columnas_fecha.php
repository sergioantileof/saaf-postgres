<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Quita "ON UPDATE CURRENT_TIMESTAMP" de columnas que guardan la fecha ORIGINAL de un evento.
 *
 * En MySQL esas columnas cambian solas con cualquier UPDATE del registro (por ejemplo al
 * cambiar un estado), y se pierde la fecha real de la gestión. El valor por defecto al
 * insertar (CURRENT_TIMESTAMP) se mantiene. Los datos existentes no se modifican.
 *
 * PostgreSQL no tiene ON UPDATE en columnas: en ese motor la migración no hace nada.
 */
return new class extends Migration
{
    /** @var array<string, string> tabla => columna */
    private array $columnas = [
        'bitacora_procesos' => 'fecha',
        'bitacoras' => 'fecha',
        'notificacions' => 'fecha',
        'rendicion_encabezados' => 'fecha_carga',
        'sessions_auditorias' => 'fecha',
    ];

    public function up(): void
    {
        $this->aplicar(false);
    }

    public function down(): void
    {
        $this->aplicar(true);
    }

    private function aplicar(bool $conOnUpdate): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        $sufijo = $conOnUpdate ? ' ON UPDATE CURRENT_TIMESTAMP' : '';

        foreach ($this->columnas as $tabla => $columna) {
            try {
                if (! DB::getSchemaBuilder()->hasColumn($tabla, $columna)) {
                    continue;
                }
                DB::statement("ALTER TABLE `{$tabla}` MODIFY `{$columna}` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP{$sufijo}");
            } catch (\Throwable $e) {
                Log::error("Migración ON UPDATE {$tabla}.{$columna}: ".$e->getMessage());
                throw $e;
            }
        }
    }
};
