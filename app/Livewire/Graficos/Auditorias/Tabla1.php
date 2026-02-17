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
                                        DB::Raw("DATE_FORMAT(campaign_requirements.createdAt, 'YYYY-MM-DD') AS fecha"),
                                        DB::Raw("DATE_FORMAT(campaign_requirements.createdAt, HH24:MI') AS hora"),
                                        DB::Raw("DATE_FORMAT(campaign_requirements.updatedAt, 'YYYY-MM-DD') AS fechacambio"),
                                        DB::Raw("DATE_FORMAT(campaign_requirements.updatedAt, HH24:MI') AS horacambio")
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
