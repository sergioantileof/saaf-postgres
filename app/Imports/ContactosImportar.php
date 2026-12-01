<?php

namespace App\Imports;

use Exception;
use App\Helpers\ExcepcionHelpers;
use App\Helpers\Rut;
use App\Models\AgendaProceso;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\Deuda;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ContactosImportar implements ToCollection
{
    use Importable;

    public $agendaId;
    public $cobroId;
    public $tratamiento;
    public $indiceRut;
    public $formatoRut;
    public $indiceContactos;
    public $importarCelulares;
    public $importarFijos;
    public $importarEmails;
    public $nivelAlacenamiento;

    public $empresaId;
    public $estadoId;

    public $patronEmail;
    public $patronCelular;
    public $patronFijo;
    
    public $contarEmail = 0;
    public $contarCelular = 0;
    public $contarFijo = 0;

    public $categoriaAgendaProceso;

    public function __construct($agendaId, $cobroId, $tratamiento, $indiceRut, $formatoRut, $indiceContactos, $importarCelulares, $importarFijos, $importarEmails, $nivelAlacenamiento, $categoriaAgendaProceso)
    {

        $this->agendaId = $agendaId;
        $this->cobroId = $cobroId;
        $this->tratamiento = $tratamiento;
        $this->indiceRut = ($tratamiento == 'columnas') ? ($indiceRut - 1) : 0;
        $this->formatoRut = $formatoRut;
        $this->indiceContactos = ($tratamiento == 'columnas') ? ($indiceContactos - 1) : 1;
        $this->importarCelulares = $importarCelulares;
        $this->importarFijos = $importarFijos;
        $this->importarEmails = $importarEmails;
        $this->nivelAlacenamiento = $nivelAlacenamiento;
        $this->categoriaAgendaProceso = $categoriaAgendaProceso;

        $this->patronEmail = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        $this->patronCelular = "/^(\+?56)?(\s?)(0?9)(\s?)[98765432]\d{7}$/";
        $this->patronFijo = "/^[2-9]\d{8}$/";

        $cobro = Cobro::find($this->cobroId);
        $this->empresaId = $cobro->empresa_id;
        $this->estadoId = 1;

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia proceso de importación', 'importación', $this->categoriaAgendaProceso);
    }

    public function collection(Collection $filas): void
    {
        ini_set('memory_limit', '3096M');
        
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de filas del archivo', 'importación', $this->categoriaAgendaProceso);

        try{

            $Rut = NULL;
            $contarEmails = 0;
            $contarCelulares = 0;
            $contarFijos = 0;

            foreach($filas as $f => $fila)
            {
                
                $contarFilas = ($this->tratamiento == 'columnas') ? count($fila) : 2;
                $cliente = NULL;

                if($f > 0)
                {
                    $RutObtenido = Rut::getRutFormato($fila[$this->indiceRut], $this->formatoRut);
                    $Rut = $RutObtenido['rut'];
                    $cliente = Cliente::where("rut", "=", $Rut)->first();

                    if(!empty($cliente))
                    {
                        if($this->nivelAlacenamiento == 'codigos')
                        {
                            $codigos = Deuda::leftJoin("subnominas", "subnominas.id", "=", "deudas.subnomina_id")
                                                    ->select("deudas.poliza")
                                                    ->where("deudas.rut", "=", $Rut)
                                                    ->where("subnominas.estado_id", "=", 1)
                                                    ->groupBy("deudas.poliza")
                                                    ->get();

                        }else
                        {
                            $codigos = [["poliza" => $cliente->codigo]];
                        }

                        for($c = $this->indiceContactos ; $c < $contarFilas ; $c++)
                        {
                            $valorColumna = trim($fila[$c]);

                            if(empty($valorColumna))
                            {
                                $tipo = NULL;
                            }elseif(!empty($valorColumna) && preg_match($this->patronEmail, $valorColumna))
                            {
                                $tipo = 'email';
                            }elseif(!empty($valorColumna) && preg_match($this->patronCelular, $valorColumna))
                            {
                                $tipo = 'celular';
                            }elseif(!empty($valorColumna) && preg_match($this->patronFijo, $valorColumna))
                            {
                                $tipo = 'telefono';
                            }
                            
                            if(($this->importarCelulares == 'si' && $tipo == 'celular') || ($this->importarFijos == 'si' && $tipo == 'telefono') || ($this->importarEmails == 'si' && $tipo == 'email'))
                            {

                                $nombre  = (!empty($cliente->nombres)) ? $cliente->nombres : NULL;
                                $nombre .= ' ';
                                $nombre .= (!empty($cliente->apellidos)) ? $cliente->apellidos : NULL;
                                $valor = $valorColumna;
                                $destino = 'para';
                                $clienteId = $cliente->id;

                                foreach($codigos as $codigo)
                                {

                                    $codigo = ($this->nivelAlacenamiento == 'codigos') ? $codigo->poliza : $codigo['poliza'];
                                    $observacion = 'Poblamiento de datos ' . date("Y-m-d");
                                    $nuevos_contactos = '1';
                                    $newContacto = Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $this->estadoId, $this->empresaId, $this->cobroId, $observacion, $nuevos_contactos);

                                    if($newContacto > 0)
                                    {
                                        if($tipo == 'email')
                                        {
                                            $contarEmails++;
                                        }elseif($tipo == 'celular')
                                        {
                                            $contarCelulares++;
                                        }elseif($tipo == 'telefono')
                                        {
                                            $contarFijos++;
                                        }
                                    }
                                }
                            }
                        }

                        if($newContacto > 0)
                        {
                            $idCliente = $cliente->id;
                            Cliente::where("id", "=", $idCliente)->update(['nuevos_contactos' => '1', 'updated_at' => NOW()]);
                        }
                    }
                }
            }

            $this->contarEmail = $contarEmails;
            $this->contarCelular = $contarCelulares;
            $this->contarFijo = $contarFijos;

            AgendaProceso::updateAgenda($this->agendaId, 16, 'Termino iteración de filas del archivo', 'importación', $this->categoriaAgendaProceso);

        }catch(Exception $e)
        {
            
            $msj = 'Contactos: ' . ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($this->agendaId, 17, $msj, 'error', $this->categoriaAgendaProceso);

        }


    }

    public function getContarEmail()
    {
        return $this->contarEmail;
    }

    public function getContarCelular()
    {
        return $this->contarCelular;
    }

    public function getContarFijo()
    {
        return $this->contarFijo;
    }
}
