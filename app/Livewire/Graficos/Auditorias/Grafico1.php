<?php

namespace App\Livewire\Graficos\Auditorias;

use App\Models\Auditoria;
use App\Models\AuditoriasConcepto;
use App\Models\AuditoriasDetalle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Grafico1 extends Component
{
    public $indice;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idContenedor;
    public $titulo;
    public $tituloHtml;
    public $espacio;
    public $espacioMD;
    public $alto;
    public $apilar;
    public $msjY;
    public $msjX;

    public $cobroId;
    public $fecha;
    public $colores = [];

    public $tituloX;
    public $tituloY;
    public $tipografico;

    public $arrayGrafico;

    public $conceptoId;
    public $conceptoTitulo;

    public $totalRegistros;

    public $periodoActual;

    public function mount()
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
        }

        $arrayColores = ["#845adf", "#f5b849", "#9ee69dff", "#e6533c", "#a5e63cff", "#23b7e5", "#b5e48fff", "#df75d1ff", "#508513ff"];
        shuffle($arrayColores);
        
        $this->msjY = "Clientes";
        $this->msjX = "Periodo";        
        $this->idContenedor = "grafico".$this->indice;
        $this->colores = $arrayColores;
        $this->titulo = NULL;
        $this->tituloHtml = 'Auditoría: ' . $this->conceptoTitulo;
        $this->espacio = 3;
        $this->espacioMD = 3*2;
        $this->alto = 500;
        $this->apilar = false;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "donut";

        $Querys = AuditoriasDetalle::leftJoin("auditorias_conceptos", "auditorias_conceptos.id", "=", "auditorias_detalles.auditoria_concepto_id")
                                    ->select(
                                        "auditorias_detalles.valor",
                                        DB::Raw("COUNT(*) AS cantidad")
                                    )
                                    ->where(DB::Raw("$funcion1(auditorias_detalles.created_at, '$formato1')"), "=", $this->periodoActual)
                                    ->where("auditorias_detalles.auditoria_concepto_id", "=", $this->conceptoId)
                                    ->groupBy(["auditorias_detalles.valor"])
                                    ->orderBy("auditorias_detalles.valor", "ASC")
                                    ->get();

        $this->totalRegistros = $Querys->count();

        if($this->totalRegistros > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = ucwords($Query->valor);
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
            }
       
        }else{

            $this->arrayGrafico = [];

        }

    }

    public function render()
    {
        return view('livewire.graficos.auditorias.grafico1');
    }
}
