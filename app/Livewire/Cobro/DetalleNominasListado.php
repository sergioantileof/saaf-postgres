<?php

namespace App\Livewire\Cobro;

use Exception;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Configuracion;
use App\Models\Pago;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
    public object $debito;

    public string $origen = 'debitos';

    public int $cobroId = 1;
    public array $procesoId = [42];
    public array $configuraciones;
    public bool $accionPagar;
    public bool $accionAprobar;
    public bool $accionRechazar;
    public bool $accionImportar;
    public array|null $listadoCodigoAcciones;
    public string|null $textoExplicativo;
    public bool|null $redirigirCambioEstado;

    public string|null $estadoDebito;
    public string|null $observacion;

    public function formPagar()
    {
        $this->dispatch('modal', id:'formRecaudacionModal', estado:'show');
        $this->mount();
    }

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

    public function formImportarRecaudacion()
    {
        $this->dispatch('modal', id:'formImportarRecaudacionModal', estado:'show');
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

    public function formAprobarRechazarModal($estado)
    {
        $this->estadoDebito = $estado;
        $this->dispatch('modal', id:'formAprobarRechazarModal', estado:'show');
        $this->mount();
    }

    public function ejecutarAprobarRechazar()
    {

        try{

            $estado = ($this->estadoDebito == 'aprobar') ? 'aprobado' : 'rechazado';
            $idDebito = $this->debito->id;
            $pago = Debito::where("id", "=", $idDebito)->update(['observacion' => $this->observacion, 'estado' => $estado, 'updated_at' => NOW()]);
            $msj = 'Se agendó un pago por transferencia, código: ' . $pago->id;

        }catch(Exception $e){

            $msj = 'Se generó un error: : ' . $e->getMessage();

        }

        if($this->redirigirCambioEstado)
        {
            redirect()->route('cobros.nominas')->with('mensaje', 'Se realizó el cambio de estado')->with('alerta', 'success');

        }else
        {

            $this->dispatch('modal', id:'formRecaudacionModal', estado:'hide');
            $this->dispatch('alerta', titulo: $msj);
            $this->mount();
        }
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

        $this->configuraciones = Configuracion::getConfiguraciones($this->cobroId, $this->procesoId);

        $this->accionPagar = (isset($this->configuraciones['accionPagar']['valor'])) ? $this->configuraciones['accionPagar']['valor'] : NULL;
        $this->accionAprobar = (isset($this->configuraciones['accionAprobar']['valor'])) ? $this->configuraciones['accionAprobar']['valor'] : NULL;
        $this->accionRechazar = (isset($this->configuraciones['accionRechazar']['valor'])) ? $this->configuraciones['accionRechazar']['valor'] : NULL;
        $this->accionImportar = (isset($this->configuraciones['accionImportar']['valor'])) ? $this->configuraciones['accionImportar']['valor'] : NULL;
        $this->listadoCodigoAcciones = (isset($this->configuraciones['listadoCodigoAcciones']['valor'])) ? $this->configuraciones['listadoCodigoAcciones']['valor'] : NULL;
        $this->textoExplicativo = (isset($this->configuraciones['textoExplicativo']['valor'])) ? $this->configuraciones['textoExplicativo']['valor'] : NULL;
        $this->redirigirCambioEstado = (isset($this->configuraciones['redirigirCambioEstado']['valor'])) ? $this->configuraciones['redirigirCambioEstado']['valor'] : NULL;

        $this->documento = ($this->poliza*1) . (str_replace("-", "", $this->fecha)*1);

        $this->pago = Pago::where("pagos.rut", "=", $this->rut)
                            ->where("pagos.documento", "=", $this->documento)
                            ->where("pagos.periodo", "=", $this->fecha)
                            ->first();

        $this->debito = Debito::where("debitos.rut", "=", $this->rut)
                                ->where("debitos.contrato", "=", $this->poliza)
                                ->where("debitos.periodo", "=", $this->fecha)
                                ->where("debitos.total", ">", 0)
                                ->first();

        $this->datalleNominas = Deuda::select(
                                "deudas.poliza", 
                                "deudas.rut_2",
                                "deudas.nombres",
                                "codigo_respuesta_1",
                                DB::Raw("ROUND(SUM(deudas.total)::numeric, 0) as total")
                                )
                                ->where("deudas.rut", "=", $this->rut)
                                ->where("deudas.poliza", "=", $this->poliza)
                                ->where("deudas.periodo", "=", $this->fecha)
                                ->where("deudas.total", ">", 0)
                                ->groupBy(["deudas.poliza", "deudas.rut_2", "deudas.nombres", "codigo_respuesta_1"])
                                ->get();
        
        $this->totalPagar = Deuda::select(DB::Raw("ROUND(SUM(deudas.total)::numeric ,0) as total"))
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
