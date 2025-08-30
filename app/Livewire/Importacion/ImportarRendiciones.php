<?php

namespace App\Livewire\Importacion;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ImportarRendiciones extends Component
{
    public $nominas;
    public $cobroId;
    public $importar;
    public $importar_formato;
    public $disco_archivo;
    public $disco_ruta;
    public $categoria;

    public $fecha_entrega;
    public $periodo;
    public $archivo;
    public $parametro1;
    public $parametro2;
    public $user_asigna_id;

    public $agendas;
    public $users;
    
    public function mount()
    {
        $this->nominas = Cobro::all();
        $this->users = User::all();
        $this->agendas = AgendaProceso::select(
                                    "agenda_procesos.*",
                                    DB::Raw("(
                                        SELECT 
                                            COUNT(deudas.id) 
                                        FROM deudas 
                                        WHERE deudas.cobro_id = agenda_procesos.cobro_id 
                                        AND deudas.periodo = agenda_procesos.periodo
                                        ) as total_detalle"
                                    ),
                                    DB::Raw("(
                                        SELECT 
                                            COUNT(debitos.id) 
                                        FROM debitos
                                        WHERE debitos.cobro_id = agenda_procesos.cobro_id 
                                        AND debitos.periodo = agenda_procesos.periodo
                                        ) as total_debito"
                                    )
                                    )
                                    ->orderBy("agenda_procesos.id", "DESC")->limit(15)->get();
    }

    public function updatedCobroId($value)
    {

        $nomina = Cobro::find($value);

        $this->importar = $nomina->importar;
        $this->importar_formato = $nomina->importar_formato;
        $this->disco_archivo = $nomina->disco_archivo;
        $this->disco_ruta = $nomina->disco_ruta.'rendiciones/';
        $this->categoria = $nomina->categoria;

    }

    public function agendarCargaDebito()
    {
        $Proceso = "importar-rendicion";
        $agendaEstado = 7;
        $nomina = Cobro::find($this->cobroId);
        $UserId = Auth::user()->id;
        $Archivo = $this->archivo; 
        $CobroId = $this->cobroId;
        $Periodo = $this->fecha_entrega;
        $FechaEntrega = $this->fecha_entrega;
        $Parametro1 = $this->parametro1;//categoría
        $Parametro2 = $this->parametro2;//Proceso
        $UserAsignaId = (empty($this->user_asigna_id)) ? $UserId : $this->user_asigna_id;//Proceso
        
        $agenda = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                ->where("agenda_procesos.proceso", "=", $Proceso)
                                ->where("agenda_procesos.parametro1", "=", $Parametro1)
                                ->where("agenda_procesos.parametro2", "=", $Parametro2)
                                ->first();
        if( !empty($agenda) ) {
        $agendaEstado = $agenda->estado_id;
        }

        if( empty($CobroId) )
        {
            $this->dispatch('alerta', titulo: 'Debes seleccionar una Nómina');
       
        }elseif( empty($FechaEntrega) ){
            $this->dispatch('alerta', titulo: 'Debes especificar la Fecha de Rendición');
        
        }elseif( empty($Parametro1) ){
            $this->dispatch('alerta', titulo: 'Debes seleccionar la Categoría');
        
        }elseif( empty($Parametro2) ){
            $this->dispatch('alerta', titulo: 'Debes seleccionar el Proceso');

        }elseif( empty($Archivo) ){
            $this->dispatch('alerta', titulo: 'Debes ingresar el nombre del Archivo, incluye la extensión');    

        }elseif( !empty($agendaEstado) && $agendaEstado == 1 ){
            $this->dispatch('alerta', titulo: 'Existe un proceso agendado para esta Rendición');

        }elseif( !empty($agendaEstado) && $agendaEstado == 16 ){
            $this->dispatch('alerta', titulo: 'Existe un proceso en ejecución para esta Rendición');
        }else{

            $SubnominaId = NULL;
            $EmpresaId = $nomina->empresa_id;
            $Fecha = date("Y-m-d");

            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2);
            //CargaArchivoDebitoFtp::dispatch($archivo, $cobro_id, $periodo, $fecha_entrega);
            if( !empty($agenda) )
            {
                $this->reset(['importar', 'cobroId', 'importar_formato', 'disco_archivo', 'disco_ruta', 'categoria', 'parametro1', 'parametro2', 'archivo']);
                $this->dispatch('alerta', titulo: 'El proceso de carga de ha agendado con éxito, ID: '.$agenda->id);
                $this->mount();
            }else{
                $this->dispatch('alerta', titulo: 'El proceso de carga no se puedo agendar, inténtalo más tarde.');
            }

        }

    }

    public function render()
    {
        return view('livewire.importacion.importar-rendiciones');
    }
}
