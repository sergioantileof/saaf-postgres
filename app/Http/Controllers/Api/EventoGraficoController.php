<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlodeskLlamada;
use App\Models\Bitacora;
use App\Models\Deuda;
use App\Models\EnvioEmail;
use Illuminate\Http\Request;

class EventoGraficoController extends Controller
{
    public function detalleEventoLlamadas($label, $tipo_evento)
    {

        $periodo = date("Y-m-01", time());
        $evento = $label;
        $detalle = AlodeskLlamada::select(
                                    "callerId",
                                    "calldate",
                                    "agent",
                                    "estado"
                                    )
                                ->where("estado", "=", $evento)
                                //->where("envio_emails.periodo", "=", $periodo)
                                ->get();

        return response()->json($detalle);
    }

    public function detalleEventoCampaña($label, $tipo_evento)
    {

        $periodo = date("Y-m-01", time());
        $evento = $label;
        $detalle = Deuda::select(
                                    "poliza",
                                    "rut",
                                    "razon_social",
                                    "agrupador_1",
                                    "estado",
                                    "motivo"
                                    )
                                ->where("estado", "=", $evento)
                                //->where("envio_emails.periodo", "=", $periodo)
                                ->get();

        return response()->json($detalle);
    }

    public function detalleEventoBitacoras($label, $tipo_evento)
    {

        $periodo = date("Y-m-01", time());
        $evento = $label;
        $detalle = Bitacora::select(
                                    "categoria",
                                    "fecha",
                                    "glosa",
                                    "rut",
                                    "clasificacion"
                                    )
                                ->where("clasificacion", "=", $evento)
                                //->where("envio_emails.periodo", "=", $periodo)
                                ->get();

        return response()->json($detalle);
    }
}
