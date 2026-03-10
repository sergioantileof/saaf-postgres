<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithConditionalSheets;

class DeudaMultipleImportarMain implements WithMultipleSheets 
{
    use WithConditionalSheets;


    public $IdAgenda;
    public $cobro_id;
    public $user_id;
    public $estado_id;
    public $empresa_id;
    public $periodo;
    public $fecha_entrega;
    public $plazo_sla;
    public $categoriaNomina;
    public $subnomina_id;
    public $categoriaAgenda;
    public $accion;
    public $generaBitacora;
    public $filaInicioLectura;
    public $columnaInicioLectura;
    public $archivoProceso;

    public function __construct($IdAgenda, $cobro_id, $user_id, $estado_id, $empresa_id, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora, $filaInicioLectura, $columnaInicioLectura, $archivoProceso)
    {

        $this->IdAgenda = $IdAgenda;
        $this->cobro_id = $cobro_id;
        $this->user_id = $user_id;
        $this->estado_id = $estado_id;
        $this->empresa_id = $empresa_id;
        $this->periodo = $periodo;
        $this->fecha_entrega = $fecha_entrega;
        $this->plazo_sla = $plazo_sla;
        $this->categoriaNomina = $categoriaNomina;
        $this->subnomina_id = $subnomina_id;
        $this->categoriaAgenda = $categoriaAgenda;
        $this->accion = $accion;
        $this->generaBitacora = $generaBitacora;
        $this->filaInicioLectura = $filaInicioLectura;
        $this->columnaInicioLectura = $columnaInicioLectura;
        $this->archivoProceso = $archivoProceso;
    }

    public function conditionalSheets(): array
    {

        return [
            'Resumen' => new DeudaMultipleImportar($this->IdAgenda, $this->cobro_id, $this->user_id, $this->estado_id, $this->empresa_id, $this->periodo, $this->fecha_entrega, $this->plazo_sla, $this->categoriaNomina, $this->subnomina_id, $this->categoriaAgenda, $this->accion, $this->generaBitacora, $this->filaInicioLectura, $this->columnaInicioLectura, $this->archivoProceso),
            'Cobranza' => new DeudaMultipleImportar($this->IdAgenda, $this->cobro_id, $this->user_id, $this->estado_id, $this->empresa_id, $this->periodo, $this->fecha_entrega, $this->plazo_sla, $this->categoriaNomina, $this->subnomina_id, $this->categoriaAgenda, $this->accion, $this->generaBitacora, $this->filaInicioLectura, $this->columnaInicioLectura, $this->archivoProceso),
            'Movimientos' => new DeudaMultipleImportar($this->IdAgenda, $this->cobro_id, $this->user_id, $this->estado_id, $this->empresa_id, $this->periodo, $this->fecha_entrega, $this->plazo_sla, $this->categoriaNomina, $this->subnomina_id, $this->categoriaAgenda, $this->accion, $this->generaBitacora, $this->filaInicioLectura, $this->columnaInicioLectura, $this->archivoProceso),
        ];
    }
}