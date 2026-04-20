<?php

namespace App\Exports;

class TxtAnchoFijoEmpresaExportar
{
    protected $detalles;
    protected $titulo;
    protected $filaInicio;
    protected $columnaInicio;

    public function __construct(array $detalle, $titulo = "", $filaInicio = 1, $columnaInicio = 'A')
    {
        $this->detalles = $detalle;
        $this->titulo = $titulo;
        $this->filaInicio = (int)$filaInicio;
        $this->columnaInicio = (string)strtoupper($columnaInicio);
    }

    public function generarArchivo($rutaAlmacenamiento)
    {

        $stringFile = NULL;

        $columnas = array_keys($this->detalles[0][0]);

        for($f = 0 ; $f < ($this->startCell()-1) ; $f++)
        {
            $stringFile .= PHP_EOL;        
        }

        foreach($this->detalles[0] as $fila)
        {
            foreach($columnas as $columna)
            {
                $stringFile .= $fila[$columna];
            }
            $stringFile .= PHP_EOL;
        }

        $this->guardarArchivo($rutaAlmacenamiento, $stringFile);

    }

    public function startCell(): int
    {
        return $this->filaInicio;
    }
    
    public function guardarArchivo($rutaAlmacenamiento, $datos)
    {
        file_put_contents($rutaAlmacenamiento, $datos);
    }

}