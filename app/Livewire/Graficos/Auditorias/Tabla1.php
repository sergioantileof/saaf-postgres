<?php

namespace App\Livewire\Graficos\Auditorias;

use App\Models\CampaignRequirement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Tabla1 extends Component
{
    public $cobroId;
    public $fecha;
    public $titulo;
    public $espacio;
    public $datos;

    public function mount()
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-%d";
            $formato2 = "%H:%i";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD";
            $formato2 = "HH24:MI";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD";
            $formato2 = "HH24:MI";
        }

        $this->titulo = 'Listado de Clientes para Suscripción';
        $this->espacio = 12;

        $periodoAnterior = date("Y-m-d 00:00:00", strtotime(date("Y-m-d") . "-10 day")); 

        $this->datos = CampaignRequirement::leftJoin("insureds", "insureds.id", "=", "campaign_requirements.insuredId")
                                ->leftJoin("persons", "persons.id", "=", "insureds.personId")
                                ->select(
                                        DB::Raw("CONCAT(persons.firstName, ' ',persons.lastName) AS fulltName"),
                                        "persons.dni",
                                        "persons.email",
                                        "persons.phone",
                                        DB::Raw("campaign_requirements.insuredId"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isActive = 1 THEN 'SI' ELSE 'NO' END) AS activo"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isSigned = 1 THEN 'SI' ELSE 'NO' END) AS firmado"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isSent = 1 THEN 'SI' ELSE 'NO' END) AS enviadoconsorcio"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isFinishedByUser = 1 THEN 'SI' ELSE 'NO' END) AS finalizadousuario"),
                                        DB::Raw("$funcion1(campaign_requirements.createdAt, '$formato1') AS fecha"),
                                        DB::Raw("$funcion1(campaign_requirements.createdAt, '$formato2') AS hora"),
                                        DB::Raw("$funcion1(campaign_requirements.updatedAt, '$formato1') AS fechacambio"),
                                        DB::Raw("$funcion1(campaign_requirements.updatedAt, '$formato2') AS horacambio")
                                    )
                                    ->where("campaign_requirements.createdAt", ">=", $periodoAnterior)
                                    ->orderBy("campaign_requirements.updatedAt", "DESC")
                                    ->get();
    }

    public function render()
    {
        return view('livewire.graficos.suscripcion.tabla1');
    }
}
