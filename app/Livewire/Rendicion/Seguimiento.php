<?php

namespace App\Livewire\Rendicion;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Seguimiento extends Component
{
    public $user;
    public $user_id;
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
        $this->idEncabRend = $idEncabRend;
        $this->dashboardFechasHoras = DB::select(
                                "SELECT 
                                    DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d - %H') AS fechahora,
                                    COUNT(rendiciones.id) AS cantidad
                                FROM rendiciones 
                                WHERE rendiciones.rendicion_encabezado_id = $idEncabRend
                                GROUP BY DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d - %H')
                                ");

        $this->dashboardFechasHorasTodos = DB::select(
                                "SELECT 
                                    users.name AS usuario,
                                    DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d') AS fecha,
                                        DATE_FORMAT(rendiciones.fecha_conciliacion, '%H') AS hora,
                                    COUNT(*) AS cantidad
                                FROM rendiciones 
                                LEFT JOIN users ON users.id = rendiciones.user_id
                                WHERE rendiciones.fecha_rendicion >= '".$this->periodo."'
                                AND rendiciones.fecha_conciliacion IS NOT NULL 
                                GROUP BY users.name, DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d'), DATE_FORMAT(rendiciones.fecha_conciliacion, '%H') 
                                ORDER BY users.name ASC, rendiciones.fecha_conciliacion ASC
                                ");

        $this->dashboardSLAPromedios = DB::select(
                                "SELECT 
                                    DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d - %H') AS fechahora,
                                    COUNT(rendiciones.id) AS cantidad,
                                    ROUND(AVG(rendiciones.sla), 1) AS promediosla
                                FROM rendiciones 
                                WHERE rendiciones.rendicion_encabezado_id = $idEncabRend
                                GROUP BY DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d - %H')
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

        $this->dashboardFechasHorasTodos = DB::select(
                                "SELECT 
                                    users.name AS usuario,
                                    DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d') AS fecha,
                                        DATE_FORMAT(rendiciones.fecha_conciliacion, '%H') AS hora,
                                    COUNT(*) AS cantidad,
                                    ROUND(AVG(rendiciones.sla), 1) AS promediosla
                                FROM rendiciones 
                                LEFT JOIN users ON users.id = rendiciones.user_id
                                WHERE rendiciones.fecha_rendicion >= '".$this->periodo."'
                                AND rendiciones.fecha_conciliacion >= '".$this->fechaCierre."' 
                                GROUP BY users.name, DATE_FORMAT(rendiciones.fecha_conciliacion, '%Y-%m-%d'), DATE_FORMAT(rendiciones.fecha_conciliacion, '%H') 
                                ORDER BY users.name ASC, rendiciones.fecha_conciliacion ASC
                                ");


        $this->dashboardDistribucionEstadosTodos = DB::select(
                                "SELECT 
                                    rendiciones.estado_id,
                                    estados.titulo,
                                    COUNT(rendiciones.id) AS cantidad
                                FROM rendiciones 
                                LEFT JOIN estados ON estados.id = rendiciones.estado_id
                                WHERE DATE_FORMAT(rendiciones.fecha_rendicion, '%Y-%m-01') = '".$this->periodo."'
                                GROUP BY estados.titulo, rendiciones.estado_id
                                ");

        $this->dispatch('modal', id:'formProduccionModal', estado:'show');

    }

    public function render()
    {

        $codigosEntregas = DB::select(
                                    "SELECT 
                                        rendicion_encabezados.id,
                                        rendicion_encabezados.archivo,
                                        rendicion_encabezados.cantidad,
                                        rendicion_encabezados.total,
                                        DATE_FORMAT(rendicion_encabezados.created_at, '%d-%m-%Y') AS 'fechacarga',
                                        DATE_FORMAT(rendicion_encabezados.fecha_cierre, '%d-%m-%Y') AS 'fechacierre',
                                        CONCAT(users.name, ' ',users.lastname) AS 'usuario',
                                        estados.titulo AS estado,
                                        (SELECT COUNT(*) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id AND r2.estado_id = 4) AS 'pendientes',
                                        (SELECT COUNT(*) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id AND r2.estado_id IN(5,6,7,11,18,22,24)) AS 'gestionados',
                                        (SELECT COUNT(*) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id AND r2.estado_id = 23) AS 'duplicados',
                                        (SELECT ROUND(AVG(r2.sla), 1) FROM rendiciones r2 WHERE r2.rendicion_encabezado_id = rendicion_encabezados.id) AS 'promedio'
                                    FROM rendicion_encabezados
                                    LEFT JOIN users ON users.id = rendicion_encabezados.user_id
                                    LEFT JOIN estados ON estados.id = rendicion_encabezados.estado_id
                                    WHERE DATE_FORMAT(rendicion_encabezados.fecha, '%Y-%m-01') = '".$this->periodo."' 
                                    "
                                );

        return view('livewire.rendicion.seguimiento')->with('codigosEntregas', $codigosEntregas);
    }
}
