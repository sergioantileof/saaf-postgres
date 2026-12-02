<?php

namespace App\Livewire\Conciliacion;

use App\Models\Credito;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ConciliacionResumenUsuario extends Component
{
    public $fechaActual;
    public $mesActual;
    public $mesAnterior;
    public $mesSubAnterior;
    public $user_id;

    public function mount()
    {
        $this->user_id = Auth::user()->id;
        $this->mesActual = date("Y-m-01");
        $this->mesAnterior =  date("Y-m-d", strtotime($this->mesActual."- 1 month"));
        $this->mesSubAnterior = date("Y-m-d", strtotime($this->mesActual."- 2 month"));
                    
    }

    public function getCreditosAvanceMes(string $periodo, int $formato)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato2 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";         
        }

        $porcentaje = 0;
        $estados = ($formato == 1) ? [7] : [5, 6, 7];

        $creditoTotal = Credito::where("creditos.cargo_abono", "=", "A")
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                        ->where("creditos.user_id", "=", $this->user_id)
                                        ->count();

        $creditoFinalizado = Credito::whereIn("creditos.estado_id", $estados)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                        ->where("creditos.user_id", "=", $this->user_id)
                                        ->count();
                                        
        if( $creditoTotal == 0 )
        {
            $porcentaje = 0;
        }else{
            $porcentaje = round( ($creditoFinalizado / $creditoTotal)*100, 2);
        }

        return ['total' => $creditoTotal, 'finalizado' => $creditoFinalizado, 'porcentaje' => $porcentaje];
    }

    public function getCreditosAvanceMesMonto(string $periodo, int $formato)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato2 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";         
        }

        $porcentaje = 0;
        $estados = ($formato == 1) ? [7] : [5, 6, 7];

        $creditoTotal = Credito::select(DB::Raw("SUM(creditos.monto) as total"))
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                        ->where("creditos.user_id", "=", $this->user_id)
                                        ->first();

        $creditoFinalizado = Credito::select(DB::Raw("SUM(creditos.monto) as total"))
                                        ->whereIn("creditos.estado_id", $estados)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                        ->where("creditos.user_id", "=", $this->user_id)
                                        ->first();
                            
        if( $creditoTotal->total == 0 )
        {
            $porcentaje = 0;
        }else{
            $porcentaje = round( ($creditoFinalizado->total / $creditoTotal->total)*100, 2);
        }

        return ['total' => $creditoTotal->total, 'finalizado' => $creditoFinalizado->total, 'porcentaje' => $porcentaje];
    }

    public function getCreditosMes(string $periodo)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m";
            $formato2 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
            $formato2 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
            $formato2 = "YYYY-MM-01";         
        }

        $creditos = Credito::leftJoin("estados", "estados.id", "=", "creditos.estado_id")
                            ->leftJoin("estado_modulos", "estado_modulos.estado_id", "=", "estados.id")
                            ->leftJoin("users", "users.id", "=", "creditos.user_id")
                            ->select(
                                DB::Raw("$funcion1(creditos.fecha, '$formato1') as periodo"),
                                "estados.titulo",
                                "estado_modulos.color",
                                "users.name",
                                DB::Raw("COUNT(creditos.id) as cantidad"),
                                DB::Raw("SUM(creditos.monto) as total")
                            )
                            ->where("creditos.cargo_abono", "=", "A")
                            ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                            ->where("creditos.user_id", "=", $this->user_id)
                            ->groupBy([
                                DB::Raw("$funcion1(creditos.fecha, '$formato1')"),
                                "estados.titulo",
                                "estado_modulos.color",
                                "users.name"
                            ])
                            ->orderBy(DB::Raw("$funcion1(creditos.fecha, '$formato1')"), "DESC")
                            ->get();
        return $creditos;
    }

    public function getCreditosAvanceUsuarios($periodo)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato2 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";         
        }

        $creditos = Credito::leftJoin("users", "users.id", "=", "creditos.user_id")
                                ->select(
                                        "creditos.user_id",
                                        "users.name",
                                        "users.lastname", 
                                        DB::Raw("COUNT(creditos.id) as cantidad"),
                                        DB::Raw("(SELECT COUNT(c.id) FROM creditos c WHERE c.user_id = creditos.user_id AND c.estado_id = 7 AND $funcion1(c.fecha, '$formato2') = '$periodo') as finalizados")
                                )
                                ->where("creditos.cargo_abono", "=", "A")
                                ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                ->where("creditos.user_id", "=", $this->user_id)
                                ->groupBy(["creditos.user_id", "users.name", "users.lastname"])
                                ->get();


        return $creditos;
    }

    public function getCreditosUsuarios($periodo)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato2 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";         
        }

        $creditos = Credito::leftJoin("users", "users.id", "=", "creditos.user_id")
                                ->select(
                                        "creditos.user_id",
                                        "users.name",
                                        "users.lastname", 
                                        DB::Raw("COUNT(creditos.id) as cantidad")
                                )
                                ->where("creditos.cargo_abono", "=", "A")
                                ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                ->where("creditos.user_id", "=", $this->user_id)
                                ->groupBy(["creditos.user_id", "users.name", "users.lastname"])
                                ->get();

        return $creditos;
    }

    public function getCreditosUsuariosTotal($periodo)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato2 = "%Y-%m-01";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-01";         
        }
            
        $creditos = Credito::where("creditos.cargo_abono", "=", "A")
                                ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodo)
                                ->where("creditos.user_id", "=", $this->user_id)
                                ->count();

        return $creditos;
    }

    public function render()
    {
        $creditosActual = $this->getCreditosMes($this->mesActual);
        $creditosAnterior = $this->getCreditosMes($this->mesAnterior);
        $creditosSubAnterior = $this->getCreditosMes($this->mesSubAnterior);
        $datosMesActual = $this->getCreditosAvanceMes($this->mesActual, 1);
        $datosMesAnterior = $this->getCreditosAvanceMes($this->mesAnterior, 1);
        $datosMesActual2 = $this->getCreditosAvanceMes($this->mesActual, 2);
        $datosMesAnterior2 = $this->getCreditosAvanceMes($this->mesAnterior, 2);
        $datosMesActualMonto = $this->getCreditosAvanceMesMonto($this->mesActual, 1);
        $datosMesAnteriorMonto = $this->getCreditosAvanceMesMonto($this->mesAnterior, 1);
        $creditosUsuarios = $this->getCreditosAvanceUsuarios($this->mesActual);
        $totalCreditos = $this->getCreditosUsuariosTotal($this->mesActual);

        $users = Credito::leftJoin("users", "users.id", "=", "creditos.user_id")
                    ->select(DB::Raw("DISTINCT creditos.user_id"), "users.name", "users.lastname")
                    ->where("creditos.cargo_abono", "=", "A")
                    ->where("creditos.user_id", "=", $this->user_id)
                    ->get();

        return view('livewire.conciliacion.conciliacion-resumen-usuario')
                            ->with('creditosActual', $creditosActual)
                            ->with('creditosAnterior', $creditosAnterior)
                            ->with('creditosSubAnterior', $creditosSubAnterior)
                            ->with('datosMesActual', $datosMesActual)
                            ->with('datosMesAnterior', $datosMesAnterior)
                            ->with('datosMesActual2', $datosMesActual2)
                            ->with('datosMesAnterior2', $datosMesAnterior2)
                            ->with('datosMesActualMonto', $datosMesActualMonto)
                            ->with('datosMesAnteriorMonto', $datosMesAnteriorMonto)
                            ->with('creditosUsuarios', $creditosUsuarios)
                            ->with('users', $users)
                            ->with('totalCreditos', $totalCreditos);
    }
}
