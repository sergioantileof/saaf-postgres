<?php

namespace App\Livewire\Dashboard;

use App\Models\Email;
use App\Models\EmailBandeja;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class Requerimientos extends Component
{
    #[Url(as: 'ib', except: '')]
    public $idBandeja;

    #[Url(as: 'ac', except: '')]
    public $periodoActual;

    #[Url(as: 'an', except: '')]
    public $periodoAnterior;

    //#[Url(as: 'fi', except: '')]
    public $fecha_inicio;

    public $porcentajeRespondidoMesActual = 0;
    public $totalRecibidoMesActual = 0;
    public $totalRespondidoMesActual = 0;
    public $totalPendienteMesActual = 0;
    public $tiempoRespuestaMesActual = 0;

    public $bandeja;
    public $bandejas;
    public $emailRecibidoUsuarios;
    public $emailPendienteUsuarios;
    public $emailPorDias;
    public $emailSubcategorias;
    public $periodos;

    public function filtrar()
    {
        $StringFiltroMes = "DATE_FORMAT(emails.fecha, '%Y-%m-01')";
        $StringSelectFecha = "DATE_FORMAT(emails.fecha, '%Y-%m-%d')";
        $StringSelectUser = "CONCAT(CONCAT(UPPER(LEFT(users.name, 1)), LOWER(SUBSTRING(users.name, 2))),' ',CONCAT(UPPER(LEFT(users.lastname, 1)), LOWER(SUBSTRING(users.lastname, 2))))";

        $this->fecha_inicio = date("Y-m-01");
        //$this->periodoActual = date("Y-m-01", strtotime($this->fecha_inicio));
        //$this->periodoActual = date("Y-m-01");
        $this->periodoAnterior = date("Y-m-01", strtotime($this->periodoActual . "- 1 month"));
        $this->periodos = Email::select(DB::Raw("DISTINCT DATE_FORMAT(fecha, '%Y-%m-%01') as periodo"))->groupBy(DB::Raw("DATE_FORMAT(fecha, '%Y-%m-%01')"))
                                    ->orderBy(DB::Raw("DATE_FORMAT(fecha, '%Y-%m-%01')"), "DESC")->get();

        $this->bandeja = EmailBandeja::find($this->idBandeja);
        $this->bandejas = EmailBandeja::where("visible", "=", 1)->where("estado_id", "=", 1)->get();

        $this->totalRecibidoMesActual = Email::where("email_bandeja_id", "=", $this->idBandeja)->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                                    ->whereIn("emails.estado_id", [4, 19, 20, 21])->count();

        $this->totalRespondidoMesActual = Email::where("email_bandeja_id", "=", $this->idBandeja)->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                                    ->whereIn("estado_id", [20, 21])->count();

        $this->totalPendienteMesActual = Email::where("email_bandeja_id", "=", $this->idBandeja)->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                                    ->whereIn("estado_id", [4, 19])->count();

        if($this->totalRecibidoMesActual > 0)
        {
            $this->porcentajeRespondidoMesActual = round(($this->totalRespondidoMesActual / $this->totalRecibidoMesActual)*100, 0);
        }else{
            $this->porcentajeRespondidoMesActual = 0;
        }
        
        $this->emailRecibidoUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                            ->groupBy(DB::Raw($StringSelectUser))
                                            ->get();

        $this->emailPendienteUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19])
                                            ->groupBy(DB::Raw($StringSelectUser))
                                            ->get();

        $this->emailPorDias = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectFecha AS fecha"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19, 20, 21])
                                            ->groupBy(DB::Raw($StringSelectFecha))
                                            ->get();

        $this->emailSubcategorias = Email::leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                                            ->select(DB::Raw("requerimiento_subcategorias.titulo AS subcategoria"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19, 20, 21])
                                            ->groupBy(DB::Raw("requerimiento_subcategorias.titulo"))
                                            ->get();
        
       return $this->render();

    }

    public function mount()
    {
        $StringFiltroMes = "DATE_FORMAT(emails.fecha, '%Y-%m-01')";
        $StringSelectFecha = "DATE_FORMAT(emails.fecha, '%Y-%m-%d')";
        $StringSelectUser = "CONCAT(CONCAT(UPPER(LEFT(users.name, 1)), LOWER(SUBSTRING(users.name, 2))),' ',CONCAT(UPPER(LEFT(users.lastname, 1)), LOWER(SUBSTRING(users.lastname, 2))))";

        $this->fecha_inicio = date("Y-m-01");
        //$periodoActual = date("Y-m-01", strtotime($this->fecha_inicio));
        $this->periodoActual = date("Y-m-01");
        $periodoActual = date("Y-m-01");
        $this->periodoAnterior = date("Y-m-01", strtotime($this->periodoActual . "- 1 month"));
        $this->periodos = Email::select(DB::Raw("DISTINCT DATE_FORMAT(fecha, '%Y-%m-%01') as periodo"))->groupBy(DB::Raw("DATE_FORMAT(fecha, '%Y-%m-%01')"))
                                    ->orderBy(DB::Raw("DATE_FORMAT(fecha, '%Y-%m-%01')"), "DESC")->get();

        $this->bandeja = EmailBandeja::find($this->idBandeja);
        $this->bandejas = EmailBandeja::where("visible", "=", 1)->where("estado_id", "=", 1)->get();

        $this->totalRecibidoMesActual = Email::where("email_bandeja_id", "=", $this->idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                                    ->whereIn("emails.estado_id", [4, 19, 20, 21])->count();

        $this->totalRespondidoMesActual = Email::where("email_bandeja_id", "=", $this->idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                                    ->whereIn("estado_id", [20, 21])->count();

        $this->totalPendienteMesActual = Email::where("email_bandeja_id", "=", $this->idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                                    ->whereIn("estado_id", [4, 19])->count();

        if($this->totalRecibidoMesActual > 0)
        {
            $this->porcentajeRespondidoMesActual = round(($this->totalRespondidoMesActual / $this->totalRecibidoMesActual)*100, 0);
        }else{
            $this->porcentajeRespondidoMesActual = 0;
        }
        
        $this->emailRecibidoUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->groupBy(DB::Raw($StringSelectUser))
                                            ->get();

        $this->emailPendienteUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19])
                                            ->groupBy(DB::Raw($StringSelectUser))
                                            ->get();

        $this->emailPorDias = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectFecha AS fecha"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19, 20, 21])
                                            ->groupBy(DB::Raw($StringSelectFecha))
                                            ->get();

        $this->emailSubcategorias = Email::leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                                            ->select(DB::Raw("requerimiento_subcategorias.titulo AS subcategoria"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19, 20, 21])
                                            ->groupBy(DB::Raw("requerimiento_subcategorias.titulo"))
                                            ->get();
       
    }

    public function render()
    {
        /*
        $StringFiltroMes = "DATE_FORMAT(emails.fecha, '%Y-%m-01')";
        $StringSelectFecha = "DATE_FORMAT(emails.fecha, '%Y-%m-%d')";
        $StringSelectUser = "CONCAT(CONCAT(UPPER(LEFT(users.name, 1)), LOWER(SUBSTRING(users.name, 2))),' ',CONCAT(UPPER(LEFT(users.lastname, 1)), LOWER(SUBSTRING(users.lastname, 2))))";

        $emailRecibidoUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                ->groupBy(DB::Raw($StringSelectUser))
                ->get();

        $emailPendienteUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                ->whereIn("emails.estado_id", [4, 19])
                ->groupBy(DB::Raw($StringSelectUser))
                ->get();

        $emailPorDias = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                ->select(DB::Raw("$StringSelectFecha AS fecha"), DB::Raw("COUNT(emails.id) AS cantidad"))
                ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                ->whereIn("emails.estado_id", [4, 19, 20, 21])
                ->groupBy(DB::Raw($StringSelectFecha))
                ->get();

        $emailSubcategorias = Email::leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                ->select(DB::Raw("requerimiento_subcategorias.titulo AS subcategoria"), DB::Raw("COUNT(emails.id) AS cantidad"))
                ->where("emails.email_bandeja_id", "=", $this->idBandeja)
                ->where(DB::Raw($StringFiltroMes), "=", $this->periodoActual)
                ->whereIn("emails.estado_id", [4, 19, 20, 21])
                ->groupBy(DB::Raw("requerimiento_subcategorias.titulo"))
                ->get();
        */
        return view('livewire.dashboard.requerimientos');
                //->with('emailRecibidoUsuarios', $emailRecibidoUsuarios)
                //->with('emailPendienteUsuarios', $emailPendienteUsuarios)
                //->with('emailPorDias', $emailPorDias)
                //->with('emailSubcategorias', $emailSubcategorias);
    }
}
