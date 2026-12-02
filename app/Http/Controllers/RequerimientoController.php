<?php

namespace App\Http\Controllers;

use App\Models\Email;
use App\Models\EmailArchivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Support\ArchivoSeguro;

class RequerimientoController extends Controller
{
    public function index()
    {
        return view('web.requerimientos.index');
    }

    public function responder(int $idEmail)
    {
        return view('web.requerimientos.responder')->with('idEmail', $idEmail);
    }

    public function procesarArchivos(Request $request)
    {

        $idEmail = $request->input('idEmail');

        $email = Email::find($idEmail);

        $contar = 0;
        $ruta = 'archivos/emails/';
        $uid = $email->uid;
        $mensajeId = $email->mensaje_id;
        $empresaId = $email->empresa_id;
        $cobroId = $email->cobro_id;
        $origen = 'plataforma';

        if(!empty($request->file('archivoNuevo1')))
        {
            $archivo1 = $request->file('archivoNuevo1');
            $archivoNombreOriginal1 = ArchivoSeguro::nombre($archivo1); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo1 = $idEmail.'_'.$archivoNombreOriginal1;
            $upload1 = $archivo1->storeAs($ruta, $archivoNombreNuevo1, 'raiz');
            $enviar1 = (empty($request->input('enviar1'))) ? '0' : '1';

            $nombre = $archivoNombreNuevo1;
            $extension = $archivo1->extension();
            $size = $archivo1->getsize();
            $type = $archivo1->getMimeType();
            if($upload1)
            {
                EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar1);
                $contar++;
            }
        }

        if(!empty($request->file('archivoNuevo2')))
        {
            $archivo2 = $request->file('archivoNuevo2');
            $archivoNombreOriginal2 = ArchivoSeguro::nombre($archivo2); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo2 = $idEmail.'_'.$archivoNombreOriginal2;
            $upload2 = $archivo2->storeAs($ruta, $archivoNombreNuevo2, 'raiz');
            $enviar2 = (empty($request->input('enviar2'))) ? '0' : '1';

            $nombre = $archivoNombreNuevo2;
            $extension = $archivo2->extension();
            $size = $archivo2->getsize();
            $type = $archivo2->getMimeType();
            if($upload2)
            {
                EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar2);
                $contar++;
            }
        }

        if(!empty($request->file('archivoNuevo3')))
        {
            $archivo3 = $request->file('archivoNuevo3');
            $archivoNombreOriginal3 = ArchivoSeguro::nombre($archivo3); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo3 = $idEmail.'_'.$archivoNombreOriginal3;
            $upload3 = $archivo3->storeAs($ruta, $archivoNombreNuevo3, 'raiz');
            $enviar3 = (empty($request->input('enviar3'))) ? '0' : '1';

            $nombre = $archivoNombreNuevo3;
            $extension = $archivo3->extension();
            $size = $archivo3->getsize();
            $type = $archivo3->getMimeType();
            if($upload3)
            {
                EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar3);
                $contar++;
            }
        }

        $mensaje = 'Se cargaron '.$contar.' archivos.';
        Session::flash('mensaje', $mensaje);
        return redirect()->back();

    }

    public function visualizacionRequerimiento(int $idEmail)
    {
        return view('web.requerimientos.visualizacion', compact('idEmail'));
    }    
}
