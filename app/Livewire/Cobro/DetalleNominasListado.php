<?php

namespace App\Livewire\Cobro;

use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Pago;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Livewire\Component;

class DetalleNominasListado extends Component
{
    public $nomina;
    public $datalleNominas;
    public $rut;
    public $poliza;
    public $fecha;
    public $razonSocial;
    public $totalPagar;
    public $medioPago;
    public $cobro_id;
    public $empresa_id;
    public $documento;
    public $pago;

    public function ejecutarPago()
    {

        try{

            $user = Auth::user();
            $pago = Pago::create([
                'persona' => 'jurídica',
                'medio_pago' => $this->medioPago,
                'total' => $this->totalPagar,
                'rut' => $this->rut,
                'contrato' => $this->poliza,
                'documento' => $this->documento,
                'periodo' => $this->fecha,        
                'token' => NULL,
                'tarjeta' => NULL,
                'tipo_tarjeta' => NULL,
                'user_id' => $user->id,
                'empresa_id' => $this->empresa_id,
                'cobro_id' => $this->cobro_id,
                'estado_id' => 1,//
                'created_at' => now(),        
                'updated_at' => now(),
            ]);

            $msj = 'Se agendó un pago por transferencia, código: ' . $pago->id;

        }catch(Exception $e){

            $msj = 'Se generó un error: : ' . $e->getMessage();

        }

        $this->dispatch('modal', id:'formRecaudacionModal', estado:'hide');
        $this->dispatch('alerta', titulo: $msj);
        $this->mount();
    }

    public function ejecutarImportacionRecaudacion()
    {

        try{

            $user = Auth::user();
            $pago = Pago::create([
                'persona' => 'jurídica',
                'medio_pago' => $this->medioPago,
                'total' => $this->totalPagar,
                'rut' => $this->rut,
                'contrato' => $this->poliza,
                'documento' => $this->documento,
                'periodo' => $this->fecha,        
                'token' => NULL,
                'tarjeta' => NULL,
                'tipo_tarjeta' => NULL,
                'user_id' => $user->id,
                'empresa_id' => $this->empresa_id,
                'cobro_id' => $this->cobro_id,
                'estado_id' => 1,//
                'created_at' => now(),        
                'updated_at' => now(),
            ]);

            $msj = 'Se agendó un pago por transferencia, código: ' . $pago->id;

        }catch(Exception $e){

            $msj = 'Se generó un error: : ' . $e->getMessage();

        }

        $this->dispatch('modal', id:'formRecaudacionModal', estado:'hide');
        $this->dispatch('alerta', titulo: $msj);
        $this->mount();
    }

    public function formPagar()
    {
        $this->dispatch('modal', id:'formRecaudacionModal', estado:'show');
        $this->mount();
    }

    public function formImportarRecaudacion()
    {
        $this->dispatch('modal', id:'formImportarRecaudacionModal', estado:'show');
        $this->mount();
    }    
    
    public function actualizarNomina($respuesta, $rut, $poliza, $periodo)
    {
        
       $deudas = Deuda::where("deudas.rut_2", "=", $rut)->where("deudas.poliza", "=", $poliza)->where("deudas.periodo", "=", $periodo)->get();

       $respuesta = (empty($respuesta)) ? NULL : $respuesta;
       foreach($deudas as $deuda) {
            $deuda->update(['codigo_respuesta_1' => $respuesta, 'codigo_respuesta_2' => $respuesta]);
       }

       $this->mount();
       $this->dispatch('alerta', titulo:'Registro actualizado con éxito');
    }

    public function mount()
    {

        $this->documento = ($this->poliza*1) . (str_replace("-", "", $this->fecha)*1);
        $this->pago = Pago::where("pagos.rut", "=", $this->rut)
                            ->where("pagos.documento", "=", $this->documento)
                            ->where("pagos.periodo", "=", $this->fecha)
                            ->first();
                            
        $this->datalleNominas = Deuda::select(
                                "deudas.poliza", 
                                "deudas.rut_2",
                                "deudas.nombres",
                                "codigo_respuesta_1",
                                DB::Raw("ROUND(SUM(deudas.total),0) as total")
                                )
                                ->where("deudas.rut", "=", $this->rut)
                                ->where("deudas.poliza", "=", $this->poliza)
                                ->where("deudas.periodo", "=", $this->fecha)
                                ->where("deudas.total", ">", 0)
                                ->groupBy(["deudas.poliza", "deudas.rut_2", "deudas.nombres", "codigo_respuesta_1"])
                                ->get();
        
        $this->totalPagar = Deuda::select(DB::Raw("ROUND(SUM(deudas.total),0) as total"))
                                    ->where("deudas.rut", "=", $this->rut)
                                    ->where("deudas.poliza", "=", $this->poliza)
                                    ->where("deudas.periodo", "=", $this->fecha)
                                    ->where("deudas.total", ">", 0)
                                    ->whereNull("deudas.codigo_respuesta_1")
                                    //->groupBy(["deudas.poliza", "deudas.rut_2", "deudas.nombres", "codigo_respuesta_1"])
                                    ->first()->total;
        $cliente = Cliente::where("clientes.rut", "=", $this->rut)->first();
        $this->razonSocial = $cliente->nombres;
        $this->nomina = Cobro::find($cliente->cobro_id);
        $this->cobro_id = $cliente->cobro_id;
        $this->empresa_id = $cliente->empresa_id;


    }

    public function render()
    {
        return view('livewire.cobro.detalle-nominas-listado');
    }
}
