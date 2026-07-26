<?php

namespace App\Console\Commands\Debitos;

use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\Debito;
use App\Models\Deuda;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CargaDebitosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:carga-debitos-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Carga debitos desde la carga de tabla Deudas';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $cobro_id = 1;
        $subnomina_id = 75;
        $cobros = Cobro::find($cobro_id);
        $plazo_vencimiento = $cobros->plazo_vencimiento;
        $tipo_documento = $cobros->tipo_documento;
        $recauda = $cobros->recauda;
        $categoria = $cobros->categoria;
        $user_id = $cobros->user_id;
        $cobro_id = $cobros->id;
        $empresa_id = $cobros->empresa_id;
        $contar=0;
    
        if( $recauda == 1)
        {
    
            try{
    
                $debitos = Deuda::select(
                                        "deudas.rut",
                                        "deudas.poliza",
                                        "deudas.razon_social",
                                        "deudas.folio_documento",
                                        "deudas.periodo",
                                        DB::Raw("ROUND(SUM(deudas.total), 0) as total"),
                                        DB::Raw("DATE_ADD(deudas.periodo, INTERVAL $plazo_vencimiento DAY) as vencimiento"),
                                )
                                ->where('deudas.subnomina_id', $subnomina_id)
                                ->groupBy([
                                        "deudas.rut",
                                        "deudas.poliza",
                                        "deudas.razon_social",
                                        "deudas.folio_documento",
                                        "deudas.periodo"
                                    ])
                                ->get();
    
                foreach($debitos as $debito)
                {
                    $folio_documento = ($debito->folio_documento == 0) ? (substr(str_replace("-", "", $debito->periodo), 0, 6).$debito->poliza): $debito->folio_documento;
    
                    $matriz = [
                        'periodo' => $debito->periodo,
                        'vencimiento' => $debito->vencimiento,
                        'contrato' => $debito->poliza,
                        'rut' => $debito->rut,
                        'razon_social' => $debito->razon_social,
                        'tipo_documento' => $tipo_documento,
                        'folio_documento' => $folio_documento,
                        'total' => $debito->total,
                        'abono' => 0,
                        'categoria' =>$categoria,
                        'user_id' => $user_id,
                        'subnomina_id' => $subnomina_id,
                        'cobro_id' => $cobro_id,
                        'empresa_id' => $empresa_id,
                    ];
    
                    $deb = Debito::createDebito($matriz);//devuelve el id
    
                        if( $deb > 0)
                        {
                                                
                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-debito")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => "Período: $debito->periodo Monto: $".number_format($debito->total, 0, ',', '.')." Folio Documento: $folio_documento",
                                'parametro1' => $debito->periodo,
                                'parametro2' => $debito->total,
                                'parametro3' => $folio_documento,
                                'parametro4' => $tipo_documento,
                                'rut' => $debito->rut,
                                'texto' => "Período: $debito->periodo Monto: $$debito->total Folio Documento: $folio_documento",
                                'clasificacion' => 'proceso',
                                'modulo' => 'deuda',
                                'modulo_id' => $deb,
                                'modulo_type' => 'App\Models\Debito',
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora
    
                        }
    
                    if($deb > 0)
                    {
                        $contar++;
                    }
    
                }
    
            }catch(Exception $e) {
    
                echo 'ERROR: ' . $e->getMessage();
            }
    
        }

    }
}
