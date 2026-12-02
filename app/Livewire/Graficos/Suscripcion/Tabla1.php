<?php

namespace App\Livewire\Graficos\Suscripcion;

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

        $periodoAnterior = date("Y-m-d 00:00:00", strtotime(date("Y-m-d") . "-30 day"));

        $this->datos = CampaignRequirement::leftJoin("insureds", "insureds.id", "=", "campaign_requirements.insuredId")
                                ->leftJoin("persons", "persons.id", "=", "insureds.personId")
                                ->select(
                                        DB::Raw("CONCAT(persons.firstName, ' ',persons.lastName) AS fulltName"),
                                        "campaign_requirements.requirementCode AS codigorequerimiento",
                                        "persons.dni",
                                        "persons.email",
                                        "persons.phone",
                                        DB::Raw("campaign_requirements.insuredId"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isActive = 1 THEN 'SI' ELSE 'NO' END) AS activo"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isSigned = 1 THEN 'SI' ELSE 'NO' END) AS firmado"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isSent = 1 THEN 'SI' ELSE 'NO' END) AS enviadoconsorcio"),
                                        DB::Raw("(CASE WHEN campaign_requirements.isFinishedByUser = 1 THEN 'SI' ELSE 'NO' END) AS finalizadousuario"),
                                        "campaign_requirements.createdAt AS fechacrea",
                                        "campaign_requirements.updatedAt AS fechacambio",
                                        DB::Raw(\App\Support\SqlCompat::diasEntre("campaign_requirements.updatedAt", "campaign_requirements.createdAt")." AS dias")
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
