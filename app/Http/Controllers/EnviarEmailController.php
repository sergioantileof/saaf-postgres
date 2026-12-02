<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Documento;
use Illuminate\Http\Request;

class EnviarEmailController extends Controller
{
    
    public function enviarComprobantePago()
    {

        $hoy = date("Y-m-d 00:00:00");
        $documentos = Documento::leftJoin("clientes", "clientes.rut", "=", "documentos.rut")
                                    ->leftJoin("contactos", "contactos.cliente_id", "=", "clientes.id")
                                    ->select(
                                        "documentos.id as idDocumento",
                                        "documentos.rut",
                                        "documentos.titulo",
                                        "documentos.ruta",
                                        "documentos.enviado",
                                        "documentos.modulo_id",
                                        "documentos.modulo_type",

                                        "clientes.id as idCliente",
                                        "clientes.nombres",
                                        "clientes.apellidos",
                                        "clientes.codigo",

                                        "contactos.id as idContacto",
                                        "contactos.nombre",
                                        "contactos.valor as email",
                                    )
                                    ->where("contactos.tipo", "=", "email")
                                    ->where("contactos.estado_id", "=", "1")
                                    ->where("documentos.created_at", ">=", $hoy)
                                    ->where("documentos.enviado", "=", "0")
                                    ->get();

        foreach($documentos as $i => $documento){
                                        
            $idDocumento = $documento->idDocumento;
            $rut = $documento->rut;
            $titulo = $documento->titulo;
            $ruta = $documento->ruta;
            $enviado = $documento->enviado;
            $modulo_id = $documento->modulo_id;
            $modulo_type = $documento->modulo_type;
            $idCliente = $documento->idCliente;
            $nombres = $documento->nombres;
            $apellidos = $documento->apellidos;
            $codigo = $documento->codigo;
            $idContacto = $documento->idContacto;
            $nombre = $documento->nombre;
            $email = $documento->email;


            
        }

        // Antes: dd($documentos) (depuración). Se devuelve una respuesta vacía.
        return response()->noContent();

    }
}
