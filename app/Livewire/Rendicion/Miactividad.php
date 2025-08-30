<?php

namespace App\Livewire\Rendicion;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Miactividad extends Component
{
    public $user, $user_id, $username;

    public function mount()
    {
        $this->user = Auth::user();
        $this->user_id = $this->user->id;
        $this->username = $this->user->name .' '.$this->user->lastname;
    }

    public function render()
    {

        $codigosEntregas = DB::select(
            "SELECT 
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
            WHERE rendicion_encabezados.user_id = ".$this->user_id
        );

        return view('livewire.rendicion.miactividad')->with('codigosEntregas', $codigosEntregas);
    }
}
