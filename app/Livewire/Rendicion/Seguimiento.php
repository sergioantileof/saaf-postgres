<?php

namespace App\Livewire\Rendicion;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Seguimiento extends Component
{
    public $user;
    public $user_id;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idEncabRend;
    public $dashboardFechasHoras;
    public $dashboardSLAPromedios;
    public $dashboardDistribucionEstados;

    public $dashboardFechasHorasTodos;
    public $dashboardDistribucionEstadosTodos;

    public $periodo;
    public $fechaCierre;

    public function mount()
    {
        $this->user = Auth::user();
        $this->user_id = $this->user->id;
        $this->periodo = date('Y-m-01');
        $this->fechaCierre = date('Y-m-01');
    }

    public function verDashboard($idEncabRend)
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-%d %H:%i";
            $formato2 = "%Y-%m-%d";
            $formato3 = "%H:%i";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD HH24:MI";
            $formato2 = "YYYY-MM-DD";
            $formato3 = "HH24:MI";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD HH24:MI";
            $formato2 = "YYYY-MM-DD";
            $formato3 = "HH24:MI";            
        }

        $this->idEncabRend = $idEncabRend;
        $this->dashboardFechasHoras = DB::select(
                                "SELECT 
                                    $funcion1(rendiciones.fecha_conciliacion, '$formato1') AS fechahora,
                                    COUNT(rendiciones.id) AS cantidad
                                FROM rendiciones 
                                WHERE rendiciones.rendicion_encabezado_id = $idEncabRend
                                GROUP BY $funcion1(rendiciones.fecha_conciliacion, '$formato1')
                                ");

        $this->dashboardFechasHorasTodos = DB::select(
                                "SELECT 
                                    users.name AS usuario,
                                    $funcion1(rendiciones.fecha_conciliacion, '$formato2') AS fecha,
                                    $funcion1(rendiciones.fecha_conciliacion, '$formato3') AS hora,
                                    COUNT(*) AS cantidad
                                FROM rendiciones 
                                LEFT JOIN users ON users.id = rendiciones.user_id
                                WHERE rendiciones.fecha_rendicion >= '".$this->periodo."'
                                AND rendiciones.fecha_conciliacion IS NOT NULL 
                                GROUP BY users.name, $funcion1(rendiciones.fecha_conciliacion, '$formato2'), $funcion1(rendiciones.fecha_conciliacion, '$formato3') 
                                ORDER BY users.name ASC, rendiciones.fecha_conciliacion ASC
                                ");

        $this->dashboardSLAPromedios = DB::select(
                                "SELECT 
                                    $funcion1(rendiciones.fecha_conciliacion, '$formato1') AS fechahora,
                                    COUNT(rendiciones.id) AS cantidad,
                                    ROUND(AVG(rendiciones.sla), 1) AS promediosla
                                FROM rendiciones 
                                WHERE rendiciones.rendicion_encabezado_id = $idEncabRend
                                GROUP BY $funcion1(rendiciones.fecha_conciliacion, '$formato1')
                                ");

        $this->dashboardDistribucionEstados = DB::select(
                                "SELECT 
                                    rendiciones.estado_id,
                                    estados.titulo,
                                    COUNT(rendiciones.id) AS cantidad
                                FROM rendiciones 
                                LEFT JOIN estados ON estados.id = rendiciones.estado_id
                                WHERE rendiciones.rendicion_encabezado_id = $idEncabRend
                                GROUP BY estados.titulo, rendiciones.estado_id
                                ");

        $this->dispatch('modal', id:'formDashboardModal', estado:'show');

    }

    public function formProduccion()
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m-%d";
            $formato3 = "%H:%i";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM-DD";
            $formato3 = "HH24:MI";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM-DD";
            $formato3 = "HH24:MI";            
        }

        $this->dashboardFechasHorasTodos = DB::select(
                                "SELECT 
                                    users.name AS usuario,
                                    $funcion1(rendiciones.fecha_conciliacion, '$formato2') AS fecha,
                                        $funcion1(rendiciones.fecha_conciliacion, '$formato3') AS hora,
                                    COUNT(*) AS cantidad,
                                    ROUND(AVG(rendiciones.sla), 1) AS promediosla
                                FROM rendiciones 
                                LEFT JOIN users ON users.id = rendiciones.user_id
                                WHERE rendiciones.fecha_rendicion >= '".$this->periodo."'
                                AND rendiciones.fecha_conciliacion >= '".$this->fechaCierre."' 
                                GROUP BY users.name, $funcion1(rendiciones.fecha_conciliacion, '$formato2'), $funcion1(rendiciones.fecha_conciliacion, '$formato3') 
                                ORDER BY users.name ASC, rendiciones.fecha_conciliacion ASC
                                ");


        $this->dashboardDistribucionEstadosTodos = DB::select(
                                "SELECT 
                                    rendiciones.estado_id,
                                    estados.titulo,
                                    COUNT(rendiciones.id) AS cantidad
                                FROM rendiciones 
                                LEFT JOIN estados ON estados.id = rendiciones.estado_id
                                WHERE $funcion1(rendiciones.fecha_rendicion, '$formato1') = '".$this->periodo."'
                                GROUP BY estados.titulo, rendiciones.estado_id
                                ");

        $this->dispatch('modal', id:'formProduccionModal', estado:'show');

    }

    public function render()
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato2 = "%Y-%m-%d";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-DD";
        }else{
            $funcion1 = "TO_CHAR";
            $formato2 = "YYYY-MM-DD";         
        }

        $codigosEntregas = DB::select(
                                    "SELECT 
                                        rendicion_encabezados.id,
                                        rendicion_encabezados.archivo,
                                        rendicion_encabezados.cantidad,
                                        rendicion_encabezados.total,
                                        $funcion1(rendicion_encabezados.created_at, '$formato2') AS fechacarga,
                                        $funcion1(rendicion_encabezados.fecha_cierre, '$formato2') AS fechacierre,
                                        CONCAT(users.name, ' ',users.lastname) AS usuario,
                                        estados.titulo AS estado,
                                        (SELECT COUNT(*) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id AND r2.estado_id = 4) AS pendientes,
                                        (SELECT COUNT(*) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id AND r2.estado_id IN(5,6,7,11,18,22,24)) AS gestionados,
                                        (SELECT COUNT(*) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id AND r2.estado_id = 23) AS duplicados,
                                        (SELECT ROUND(AVG(r2.sla), 1) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id) AS promedio
                                    FROM rendicion_encabezados
                                    LEFT JOIN users ON users.id = rendicion_encabezados.user_id
                                    LEFT JOIN estados ON estados.id = rendicion_encabezados.estado_id
                                    WHERE $funcion1(rendicion_encabezados.fecha, 'YYYY-MM-01') = '".$this->periodo."' 
                                    "
                                );

        return view('livewire.rendicion.seguimiento')->with('codigosEntregas', $codigosEntregas);
    }
}
