<?php

namespace App\Livewire\Cobro;

use App\Exports\DetalleDeudaAccionMasivaExportar;
use App\Imports\DetalleDeudaAccionMasivaImportar;
use Exception;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Configuracion;
use App\Models\Pago;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use App\Support\ArchivoSeguro;

class DetalleNominasListado extends Component
{

    use WithFileUploads;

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

    public $excel;
    public $errores = [];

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
        $this->dispatch('alerta', titulo: $msj, icono: "success");
        $this->mount();
    }

    public function procesoAccionMasivaImportar()
    {

        $this->errores = [];
        $diskPublic = Storage::disk('public');

        $this->validate([
            'excel' => ['required', 'file', 'mimes:xlsx,XLSX','max:3072'], // 4. Validación opcional
        ]);

        $dirTemporal = "temporal/";
        
        $extensionFile =  $this->excel->getClientOriginalExtension();
        $nameFile = ArchivoSeguro::nombre($this->excel); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
        
        $path = $this->excel->storeAs($dirTemporal, $nameFile, 'public');

        $existeFile = $diskPublic->exists($path);

        if(!$existeFile)
        {
            $this->dispatch("alerta", titulo: "No se pudo procesar con éxito el archivo, favor vuelva a intentarlo", icono: "error");
            $this->reset(['excel']);
            $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'hide');
            return false;
        }

        try{

            $importar = new DetalleDeudaAccionMasivaImportar();
            Excel::import($importar, $path);
            $actualizados = $importar->getActualizados();
            $procesados = $importar->getProcesados();

            $diskPublic->delete($path);

            $this->reset(['excel', 'errores']);
            $this->dispatch('modal', id:'formImportarRecaudacionModal', estado:'hide');
            $this->dispatch("alerta", titulo: "Se procesó con éxito el archivo, registros procesados $procesados y actualizados $actualizados", icono: "success");

        }catch(\Maatwebsite\Excel\Validators\ValidationException $e)
        {
            $failures = $e->failures();
            
            foreach($failures as $er => $failure)
            {
                $this->errores[$er]["row"] = $failure->row();
                $this->errores[$er]["attribute"] = $failure->attribute();
                $this->errores[$er]["errors"] = $failure->errors();
                $this->errores[$er]["values"] = $failure->values();
            }

            $this->reset(['excel']);
        }
   

    }  

    public function accionMasivaExportar()
    {

        if( !empty($this->rut) && !empty($this->poliza) && !empty($this->fecha))
        {

            $datalleNominas = Deuda::select(
                                    "deudas.poliza", 
                                    "deudas.rut_2",
                                    "deudas.nombres",
                                    "codigo_respuesta_1",
                                    DB::Raw("ROUND(".\App\Support\SqlCompat::decimal("SUM(deudas.total)").", 0) as total")
                                    )
                                    ->where("deudas.rut", "=", $this->rut)
                                    ->where("deudas.poliza", "=", $this->poliza)
                                    ->where("deudas.periodo", "=", $this->fecha)
                                    ->where("deudas.total", ">", 0)
                                    ->groupBy(["deudas.poliza", "deudas.rut_2", "deudas.nombres", "codigo_respuesta_1"])
                                    ->get();            
            
            return Excel::download(new DetalleDeudaAccionMasivaExportar($datalleNominas, $this->fecha), 'Detalle_Clientes_'.date('YmdHis').'.xlsx');

        }else{

            $this->dispatch("alerta", titulo: "No hay registros seleccionados", icono: "info");
    
        }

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
        $this->dispatch('alerta', titulo: $msj, icono: "success");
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
            $this->dispatch('alerta', titulo: $msj, icono: "info");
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
       $this->dispatch('alerta', titulo:'Registro actualizado con éxito', icono: "success");
    }

    public function mount()
    {
    }

    public function render()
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
                                DB::Raw("ROUND(".\App\Support\SqlCompat::decimal("SUM(deudas.total)").", 0) as total")
                                )
                                ->where("deudas.rut", "=", $this->rut)
                                ->where("deudas.poliza", "=", $this->poliza)
                                ->where("deudas.periodo", "=", $this->fecha)
                                ->where("deudas.total", ">", 0)
                                ->groupBy(["deudas.poliza", "deudas.rut_2", "deudas.nombres", "codigo_respuesta_1"])
                                ->get();
        
        $this->totalPagar = Deuda::select(DB::Raw("ROUND(".\App\Support\SqlCompat::decimal("SUM(deudas.total)").", 0) as total"))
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

    
        return view('livewire.cobro.detalle-nominas-listado');
    }
}
