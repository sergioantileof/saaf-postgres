<?php

namespace App\Livewire\Graficos\Suscripcion;

use App\Models\CampaignRequirement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Grafico4 extends Component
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
            $formato1 = "%Y-%m-%d";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD";
        }

        $arrayColores = ["#845adf", "#f5b849", "#9ee69dff", "#e6533c", "#a5e63cff", "#23b7e5", "#b5e48fff", "#df75d1ff", "#508513ff"];
        shuffle($arrayColores);

        $this->msjY = "Clientes";
        $this->msjX = "Fecha";
        $this->idContenedor = "grafico4";
        $this->colores = $arrayColores;
        $this->titulo = 'Solicitudes Ingresar y Firmadas por Fecha';
        $this->espacio = 12;
        $this->alto = 500;
        $this->apilar = false;
        $this->tituloX = "Fecha";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";

        $periodoAnterior = date("Y-m-d 00:00:00", strtotime(date("Y-m-d") . "-30 day")); 

        $Querys = CampaignRequirement::select(
                                        DB::Raw("$funcion1(campaign_requirements.createdAt, '$formato1') AS periodo"),
                                        DB::Raw("COUNT(*) AS cantidad"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 1 THEN 1 ELSE 0 END) AS firmado")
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
            //$matrizNoFirmados = [];
            //$matrizEnviadoConsorcio = [];
            
            foreach($Querys as $Query)
            {
                $Periodo = $Query->periodo;
                $Cantidad = (int)$Query->cantidad;
                $Firmado = (int)$Query->firmado;
                //$Nofirmado = (int)$Query->nofirmado;
                //$Enviadoconsorcio = (int)$Query->enviadoconsorcio;

                $matrizTotales[] = (int)$Cantidad;
                $matrizFirmados[] = (int)$Firmado;
                //$matrizNoFirmados[] = (int)$Nofirmado;
                //$matrizEnviadoConsorcio[] = (int)$Enviadoconsorcio;

                if( !in_array($Periodo, $matrizTiempo) )
                {
                    $matrizTiempo[] =  $Periodo;
                }
            }

            $this->arrayGrafico['categorias'] = $matrizTiempo;
            $this->arrayGrafico['datos'][] = ["type" => "bar", "name" => "Total Fecha", "data" => $matrizTotales];
            $this->arrayGrafico['datos'][] = ["type" => "bar", "name" => "Firmados", "data" => $matrizFirmados];
            //$this->arrayGrafico['datos'][] = ["type" => "bar", "name" => "Enviado Consorcio", "data" => $matrizEnviadoConsorcio];
            //$this->arrayGrafico['datos'][] = ["type" => "bar", "name" => "% No Firmados", "data" => $matrizNoFirmados];

        }else
        {
            $this->arrayGrafico = [];
        }
    }

    public function render()
    {
        return view('livewire.graficos.suscripcion.grafico4');
    }
}
