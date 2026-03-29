<?php

namespace App\Class;

use App\Jobs\RecibirEstadosMensajesWhatsappJob;
use App\Jobs\RecibirMensajeWhatsappJob;
use Illuminate\Support\Facades\Log;

class WhatsappRecepcionClass 
{

    static public function extensionesArchivos(): array
    {

        $extensiones =[
            'application/pdf' => 'pdf',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'text/plain' => 'txt',
            'image/jpeg' => 'jpg',
        ];

        return $extensiones;
    
    }

    static public function recibirWsp(array $respuesta, string|null $Meta_Token, int $bandejaId, int $cobroId, int $empresaId)
    {
        RecibirMensajeWhatsappJob::dispatch($respuesta, $Meta_Token, $bandejaId, $cobroId, $empresaId, self::extensionesArchivos());
    }

    static public function estadosMendajesWsp(array $respuesta)
    {
        RecibirEstadosMensajesWhatsappJob::dispatch($respuesta);
    }

}