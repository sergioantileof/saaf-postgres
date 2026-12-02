<?php

namespace App\Livewire\Graficos\Suscripcion;

use App\Models\CampaignRequirement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Grafico1 extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idContenedor;
    public $titulo;
    public $espacio;
    public $alto;
    public $apilar;
    public $msjY;
    public $msjX;

    public $cobroId;
    public $fecha;
    public $colores = [];

    public $tituloX;
    public $tituloY;
    public $tipografico;

    public $arrayGrafico;

    public function mount()
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
        }

        $this->msjY = "Clientes";
        $this->msjX = "Periodo";        
        $this->idContenedor = "grafico1";
        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#9ee69dff", "#e6533c"];
        $this->titulo = 'Solicitudes de Suscripción por Período';
        $this->espacio = 12;
        $this->alto = 500;
        $this->apilar = false;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";

        $periodoAnterior = date("Y-m-01 00:00:00", strtotime(date("Y-m-d") . "-11 month")); 

        $Querys = CampaignRequirement::select(
                                        DB::Raw("$funcion1(campaign_requirements.createdAt, '$formato1') AS periodo"),
                                        DB::Raw("COUNT(*) AS cantidad"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 1 THEN 1 ELSE 0 END) AS firmado"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 0 THEN 1 ELSE 0 END) AS nofirmado"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSent = 1 THEN 1 ELSE 0 END) AS enviadoconsorcio")
                                    )
                                    ->where("campaign_requirements.createdAt", ">=", $periodoAnterior)
                                    ->groupBy(DB::Raw("$funcion1(campaign_requirements.createdAt, '$formato1')"))
                                    ->orderBy("campaign_requirements.createdAt", "ASC")
                                    ->get();

        if($Querys->count() > 0)
        {
            $matrizTiempo = [];

            $matrizTotales = [];
            $matrizFirmados = [];
            $matrizNoFirmados = [];
            $matrizEnviadoConsorcio = [];
            
            foreach($Querys as $Query)
            {
                $Periodo = $Query->periodo;
                $Cantidad = $Query->cantidad;
                $Firmado = $Query->firmado;
                $Nofirmado = $Query->nofirmado;
                $Enviadoconsorcio = $Query->enviadoconsorcio;

                $matrizTotales[] = (int)$Cantidad;
                $matrizFirmados[] = (int)$Firmado;
                $matrizNoFirmados[] = (int)$Nofirmado;
                $matrizEnviadoConsorcio[] = (int)$Enviadoconsorcio;

                if( !in_array($Periodo, $matrizTiempo) )
                {
                    $matrizTiempo[] =  $Periodo;
                }
            }

            $this->arrayGrafico['categorias'] = $matrizTiempo;
            $this->arrayGrafico['datos'][] = ["name" => "Total", "data" => $matrizTotales];
            $this->arrayGrafico['datos'][] = ["name" => "Firmados", "data" => $matrizFirmados];
            $this->arrayGrafico['datos'][] = ["name" => "Enviado Consorcio", "data" => $matrizEnviadoConsorcio];
            $this->arrayGrafico['datos'][] = ["name" => "No Firmados", "data" => $matrizNoFirmados];
            //dd($matrizTotales, $matrizFirmados, $matrizNoFirmados, $matrizEnviadoConsorcio, $this->arrayGrafico);

        }else
        {
            $this->arrayGrafico = [];
        }
    }

    public function render()
    {
        return view('livewire.graficos.suscripcion.grafico1');
    }
}
