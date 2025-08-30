<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EnvioEmail;
use Illuminate\Http\Request;

class EnvioEmailDetalleController extends Controller
{
    public function detalleEvento($label, $tipo_evento)
    {
        $periodo = date("Y-m-01", time());
        $evento = $label;
        $detalle = EnvioEmail::select(
                                    "envio_emails.email",
                                    "envio_emails.fecha",
                                    "envio_emails.rut",
                                    "envio_emails.parametro4",
                                    "envio_emails.tipo_envio",
                                    "envio_emails.evento",
                                    "envio_emails.evento_2"
                                    )
                                ->where("envio_emails.".$tipo_evento, "=", $evento)->where("envio_emails.periodo", "=", $periodo)->get();
        return response()->json($detalle);
    }
}
