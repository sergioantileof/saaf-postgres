<?php

namespace App\Livewire\Cartola;

use App\Exports\CreditosCartolasExportar;
use App\Models\Cartola;
use App\Models\Credito;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CartolaExportar extends Component
{
    public $cta_cte = '';
    public $cargo_abono = 'A';
    public $clasificacion = '';
    public $fecha = '';
    public $tiempo = '';

    public $cuentas;
    public $clasificaciones;

    protected $reglas = [
                        'tiempo' => ['required'],
                        'fecha' => ['required_if:tiempo,0']
                        ];

    protected $mensajes = [
                        'tiempo.required' => 'Debes seleccionar el tiempo de descarga',
                        'fecha.required_if' => 'Debes ingresar una fecha'
                        ];                        

    public function mount()
    {
        $this->cuentas = Cartola::all();
        $this->clasificaciones = Credito::select("creditos.clasificacion")->distinct("creditos.clasificacion")->orderBy("creditos.clasificacion", "ASC")->get();
    }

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

            $fechaInicio = $hoy;
            $fechaFin = date("Y-m-d", strtotime($fechaInicio . " - 7 day"));

        }elseif($this->tiempo == '2')
        {

            $fechaInicio = $hoy;
            $fechaFin = date("Y-m-d", strtotime($fechaInicio . " - 30 day"));            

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
        }


        $creditos = Credito::whereBetween("creditos.fecha", [$fechaInicio, $fechaFin])
                                    ->where("creditos.cargo_abono", "=", $this->cargo_abono)
                                    ->when(!empty($this->cta_cte), fn ($query) => 
                                        $query->where("creditos.cta_cte", "=", $this->cta_cte)
                                    )
                                    ->get();

        $param = str_replace("-", "", $fechaInicio.'_'.$fechaFin);
        $archivo = 'Detalle_Creditos_Cartolas_'.$param.'.xlsx';

        return Excel::download(new CreditosCartolasExportar($creditos), $archivo);
    }

    public function render()
    {
        return view('livewire.cartola.cartola-exportar');
    }
}
