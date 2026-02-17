<?php

namespace App\Clases;

use App\Models\AgendaProceso;
use App\Models\RendicionEncabezado;
use App\Models\RendicionRecaudador;
use App\Models\ColumnaNomina;
use App\Models\ColumnaInformeFiltro;
use App\Models\Rendicion;
use App\Models\Deuda;

class CuadraturaSinRendicion 
{
    public $agendaId;
    public $emailUser;
    public $userId;
    public $rendicionRecaudadorId;
    public $rendicionEncabezadoId;
    public $fecha;
    public $categoriaAgenda;

    public function __construct($agendaId, $emailUser, $periodo, $userId, $rendicionRecaudadorId, $rendicionEncabezadoId)
    {
        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->userId = $userId;
        $this->rendicionRecaudadorId = $rendicionRecaudadorId;
        $this->rendicionEncabezadoId = $rendicionEncabezadoId;
        $this->fecha = $periodo;
        $this->categoriaAgenda = 'cuadratura sin rendición';

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

    }

    public function ejecutarCuadratura()
    {

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Seleccionando rendición id ' . $this->rendicionEncabezadoId . ' de fecha ' . $this->fecha, 'transacciones', $this->categoriaAgenda);

        $datos = Deuda::leftJoin("auxiliares", "auxiliares.key", "=", "deudas.identificador")
            ->select("deudas.id")
            ->where("deudas.periodo", "=", $this->fecha)
            ->where("deudas.estado_id", "=", 1)
            ->where("auxiliares.valor_3", "=", "no")
            ->get();

        $totalRegistros = $datos->count();
        $ultimoRegistro = ($totalRegistros - 1);

        if($totalRegistros > 0)
        {
            foreach($datos as $k => $dato)
            {
                if($k == 0)
                {
                    AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de registros para cuadratura', 'transacciones', $this->categoriaAgenda);
                }
                
                $DeudaId = $dato->id;

                Deuda::where('id', '=', $DeudaId)->update(['estado_id' => 28, 'updated_at' => NOW()]);

                if($k == $ultimoRegistro)
                {
                    AgendaProceso::updateAgenda($this->agendaId, 16, 'Finaliza iteración de registros para cuadratura, registros procesados: ' . $totalRegistros, 'transacciones', $this->categoriaAgenda);
                }
            }

            AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado con éxito', 'termino', $this->categoriaAgenda);

        }else
        {
            AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado, no existen registros para procesar', 'termino', $this->categoriaAgenda);
        }
    }
}