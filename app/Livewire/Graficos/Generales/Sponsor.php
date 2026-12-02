<?php

namespace App\Livewire\Graficos\Generales;

use App\Models\Cobro;
use App\Models\Subnomina;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class Sponsor extends Component
{
    #[Url(as: 'p', except: '')]
    public string $periodo = '';

    public array $matrizResmen = [];
    public array $matrizResmenAnterior = [];
    public string $periodoInicio;
    public string $periodoFinal;
    public string $periodoInicioAnterior;
    public string $periodoFinalAnterior;
    public array $matrizEstados = [];
    public array $nominasEstados = [];
    public string $porcentajeAvance;
    public int $nominasCantidad;
    public object $periodos;
    public string $yyyymm;

    public object $nominas;
    public object $subnominas;

    public function mount()
    {

    }

    public function render()
    {    

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
        }

        $this->periodo = date("Y-m-01");
        $diaTope = 20;
        $diaCurso = date("d");

        $this->periodoInicio = $this->periodo;
        $ultimoDiaMes = date('t', strtotime($this->periodoInicio));
        $this->periodoFinal = ((int)$diaCurso <= $diaTope) ? date("Y-m-$diaCurso", strtotime($this->periodoInicio)) : date("Y-m-$diaCurso", strtotime($ultimoDiaMes));

        $this->periodoInicioAnterior = date("Y-m-d", strtotime($this->periodoInicio . ' -1 month'));;
        $ultimoDiaMesAnterior = date('t', strtotime($this->periodoInicioAnterior));
        $this->periodoFinalAnterior = ((int)$diaCurso <= $diaTope) ? date("Y-m-$diaCurso", strtotime($this->periodoInicioAnterior)) : date("Y-m-t", strtotime($this->periodoInicioAnterior));

        $this->nominas = Cobro::where("categoria", "=", "sponsor")->get();
        $this->nominasCantidad = $this->nominas->count();
 
        $this->periodos = Subnomina::select(
                            DB::Raw("$funcion1(subnominas.created_at, '$formato1') as periodo"),
                            DB::Raw("COUNT(subnominas.id) as cantidad"),
                    )
                    ->groupBy(DB::Raw("$funcion1(subnominas.created_at, '$formato1')"))
                    ->orderBy(DB::Raw("$funcion1(subnominas.created_at, '$formato1')"), "DESC")
                    ->get();

        /* INICIO MES ACTUAL */
                $this->subnominas = Subnomina::with(['estado'])
                                ->whereBetween("subnominas.created_at", [$this->periodoInicio . " 00:00:00", $this->periodoFinal . " 23:59:59"])
                                ->orderBy("subnominas.periodo", "DESC")
                                ->get();
                $subnominasCantidad = $this->subnominas->count();
        
                $matrizEstados = [];
                $idsSubnominas = [];
                $cantidad = 0;
                $total = 0;
                $asegurados = 0;
                $polizas = 0;
                $empresas = 0;

                foreach($this->subnominas as $subnomina)
                {
                        $idsSubnominas[] = $subnomina->id;
                        $cantidad += $subnomina->cantidad;
                        $total += $subnomina->total;
                        $asegurados += $subnomina->asegurados;
                        $polizas += $subnomina->polizas;
                        $empresas += $subnomina->empresas;
                        $this->nominasEstados[$subnomina->cobro_id]['titulo'] = $subnomina->estado->titulo;
                        $this->nominasEstados[$subnomina->cobro_id]['fecha'] = $subnomina->created_at;                        
                }

                $subnominasEstados = Subnomina::select(
                                "subnominas.periodo as valor",
                                DB::Raw("COUNT(subnominas.id) as cantidad"),
                        )
                        ->whereBetween("subnominas.created_at", [$this->periodoInicio . " 00:00:00", $this->periodoFinal . " 23:59:59"])->groupBy("subnominas.periodo")
                        ->get();
                $sumaEstados = 0;
                
                foreach($subnominasEstados as $subnominaEstado)
                {
                        $tit = $subnominaEstado->valor;
                        $can = $subnominaEstado->cantidad;
                        $matrizEstados[$tit] = $can;
                        $sumaEstados += $can;
                }
                
                $this->matrizResmen['cantidad'] = $cantidad;
                $this->matrizResmen['total'] = $total;
                $this->matrizResmen['asegurados'] = $asegurados;
                $this->matrizResmen['polizas'] = $polizas;
                $this->matrizResmen['empresas'] = $empresas;
        /* FIN MES ACTUAL */

        /* INICIO MES ANTERIOR */
                $subnominasAnterior = Subnomina::whereBetween("subnominas.created_at", [$this->periodoInicioAnterior . " 00:00:00", $this->periodoFinalAnterior . " 23:59:59"])
                                ->orderBy("subnominas.periodo", "DESC")
                                ->get();

                $idsSubnominas = [];
                $cantidadAnterior = 0;
                $totalAnterior = 0;
                $aseguradosAnterior = 0;
                $polizasAnterior = 0;
                $empresasAnterior = 0;

                foreach($subnominasAnterior as $subnominaAnterior)
                {
                        $idsSubnominas[] = $subnomina->id;
                        $cantidadAnterior += $subnominaAnterior->cantidad;
                        $totalAnterior += $subnominaAnterior->total;
                        $aseguradosAnterior += $subnominaAnterior->asegurados;
                        $polizasAnterior += $subnominaAnterior->polizas;
                        $empresasAnterior += $subnominaAnterior->empresas;
                }

                $this->matrizResmenAnterior['cantidad'] = $cantidadAnterior;
                $this->matrizResmenAnterior['total'] = $totalAnterior;
                $this->matrizResmenAnterior['asegurados'] = $aseguradosAnterior;
                $this->matrizResmenAnterior['polizas'] = $polizasAnterior;
                $this->matrizResmenAnterior['empresas'] = $empresasAnterior;     
        /* FIN MES ANTERIOR */
        
        $this->porcentajeAvance = round((($subnominasCantidad / $this->nominasCantidad)*100), 2) ;


        return view('livewire.graficos.generales.sponsor');
    }
}
