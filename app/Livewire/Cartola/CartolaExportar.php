<?php

namespace App\Livewire\Cartola;

use App\Exports\CreditosCartolasExportar;
use App\Models\Cartola;
use App\Models\CartolasSucursal;
use App\Models\Credito;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CartolaExportar extends Component
{
    public $cta_cte = '';
    public $cargo_abono = 'A';
    public $clasificacion = '';
    public $fecha = '';
    public $fechaFin = '';
    public $tiempo = '';
    public $sucursal_id = '';

    public $matrizCartolasIds = [];

    public $cuentas;
    public $clasificaciones;
    public $sucursales;

    protected $reglas = [
                        'tiempo' => ['required'],
                        'fecha' => ['required_if:tiempo,0,tiempo,5'],
                        'fechaFin' => ['required_if:tiempo,5']
                        ];

    protected $mensajes = [
                        'tiempo.required' => 'Debes seleccionar el tiempo de descarga',
                        'fecha.required_if' => 'Debes ingresar una fecha',
                        'fechaFin.required_if' => 'Debes ingresar una fecha'
                        ];                        

    public function exportar()
    {
        $this->resetValidation();
        $this->validate($this->reglas, $this->mensajes);

        $hoy = date("Y-m-d");
        $diaMesAnterior = date("Y-m-01");

        $fechaInicio = NULL;
        $fechaFin = NULL;
        $archivo = NULL;

        if($this->tiempo == '0')
        {

            $fechaInicio = $this->fecha;
            $fechaFin = $this->fecha;            

        }elseif($this->tiempo == '1')
        {

            $fechaInicio = date("Y-m-d", strtotime($fechaInicio . " - 7 day"));
            $fechaFin = $hoy;

        }elseif($this->tiempo == '2')
        {

            $fechaInicio = date("Y-m-d", strtotime($fechaInicio . " - 30 day"));
            $fechaFin = $hoy;

        }elseif($this->tiempo == '3')
        {

            $fechaInicio = date("Y-m-01", strtotime($diaMesAnterior . " - 1 month"));
            $ultimo_dia = date("t", strtotime($fechaInicio));
            $fechaFin = date("Y-m-$ultimo_dia", strtotime($diaMesAnterior . " - 1 month"));

        }elseif($this->tiempo == '4')
        {

            $fechaInicio = date("Y-m-01", strtotime($diaMesAnterior . " - 2 month"));
            $fechaInicioMes = date("Y-m-01", strtotime($diaMesAnterior . " - 1 month"));
            $ultimo_dia = date("t", strtotime($fechaInicioMes));
            $fechaFin = date("Y-m-$ultimo_dia", strtotime($diaMesAnterior . " - 1 month")); 
        
        }elseif($this->tiempo == '5')
        {

            $fechaInicio =  $this->fecha;
            $fechaFin =  $this->fechaFin; 

        }

        if(!empty($this->sucursal_id))
        {
            $Sucursales = CartolasSucursal::select("cartola_id")->where("sucursal_id", "=", $this->sucursal_id)->get();

            foreach($Sucursales as $Sucursal)
            {
                $this->matrizCartolasIds[] = $Sucursal->cartola_id;
            }

        }elseif(empty($this->sucursal_id))
        {
            $this->matrizCartolasIds = [];
        }
        
        //withoutGlobalScope('filtroUsers')
        $creditos = Credito::whereBetween("creditos.fecha", [$fechaInicio, $fechaFin])
                                    ->where("creditos.cargo_abono", "=", $this->cargo_abono)
                                    ->when(!empty($this->cta_cte), fn ($query) => 
                                        $query->where("creditos.cta_cte", "=", $this->cta_cte)
                                    )
                                    ->when(!empty($this->matrizCartolasIds), fn ($query) => 
                                        $query->whereIn("creditos.cartola_id", $this->matrizCartolasIds)
                                    )
                                    ->get();

        $param = str_replace("-", "", $fechaInicio.'_'.$fechaFin);
        $archivo = 'Detalle_Creditos_Cartolas_'.$param.'.xlsx';

        return Excel::download(new CreditosCartolasExportar($creditos), $archivo);
    }

    public function render()
    {
        $this->cuentas = Cartola::all();
        $this->clasificaciones = Credito::select("creditos.clasificacion")->distinct("creditos.clasificacion")->orderBy("creditos.clasificacion", "ASC")->get();
        $this->sucursales = CartolasSucursal::with(['sucursal'])->select("sucursal_id")->distinct("sucursal_id")->orderBy("sucursal_id", "ASC")->get();

        return view('livewire.cartola.cartola-exportar');
    }
}
