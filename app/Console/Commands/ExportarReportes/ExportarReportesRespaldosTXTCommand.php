<?php

namespace App\Console\Commands\ExportarReportes;

use App\Models\ApisConsumo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExportarReportesRespaldosTXTCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:exportar-reportes-respaldos-txt-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar la exporrtación de datos a un archivo TXT para cualquier tabla';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $tableQuery = "users";

        // Compatible MySQL/PostgreSQL (antes SHOW TABLES, sólo MySQL).
        $tables = array_map(fn ($t) => is_array($t) ? ($t['name'] ?? '') : (string) $t, \Illuminate\Support\Facades\Schema::getTableListing());
        // Compatible MySQL/PostgreSQL (antes SHOW COLUMNS, sólo MySQL).
        $columns = \App\Support\SqlCompat::columnas($tableQuery);

        $this->line("Tablas:");

        foreach ($tables as $table)
        {
            $this->line($table);
        }

        $this->line("");
        $this->line("");
        $this->line("Columnas $tableQuery:");
        foreach ($columns as $column)
        {
            $this->line($column);
        }
        /*
        $datos = ApisConsumo::get();
        $fila = NULL;
        $separador = ";";
        $archivo = storage_path("Respaldo_Apis_Consumos_".date("Y-m-d").".txt");

        $fila  = "Cliente".$separador;
        $fila .= "Nombre".$separador;
        $fila .= "Código 1".$separador;
        $fila .= "Código 2".$separador;
        $fila .= "Código 3".$separador;
        $fila .= "Endpoint".$separador;
        $fila .= "Fecha".$separador;
        $fila .= "Resultado Estado".$separador;
        $fila .= "Resultado Texto".PHP_EOL;
        
        file_put_contents($archivo, $fila, FILE_APPEND | LOCK_EX);

        foreach($datos as $dato)
        {
        
            $fila  = $dato->cliente.$separador;
            $fila .= $dato->nombre.$separador;
            $fila .= $dato->codigo_1.$separador;
            $fila .= $dato->codigo_2.$separador;
            $fila .= $dato->codigo_3.$separador;
            $fila .= $dato->endpoint.$separador;
            $fila .= $dato->fecha.$separador;
            $fila .= $dato->resultado_estado.$separador;
            $fila .= $dato->resultado_texto.PHP_EOL;

            file_put_contents($archivo, $fila, FILE_APPEND | LOCK_EX);

        }

        Log::info($datos->count());
        */
    }
}
