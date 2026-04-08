<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Brevo;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Configuracion;
use App\Models\Contacto;
use App\Models\Subnomina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmailEnvioController extends Controller
{
    public function index($id)
    {
        $user = Auth::user();
        $cobro = Cobro::find($id);
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;
        $subnominas = Subnomina::where("subnominas.cobro_id", "=", $cobro_id)->orderBy("subnominas.periodo", "DESC")->get();

        return view('web.envio_emails.index')->with('cobro_id', $cobro_id)->with('empresa_id', $empresa_id)->with('subnominas', $subnominas);
    }

    public function anularSuscripcion($email)
    {
        $contactos = Contacto::where('contactos.valor', "=", $email)->get();

        foreach($contactos as $contacto)
        {

            $id = $contacto->id;
            $codigo = $contacto->codigo;
            $email = $contacto->valor;
            $cobro_id = $contacto->cobro_id;
            $cliente = Cliente::find($contacto->cliente_id);
            $clienteId = $cliente->id;
            $clienteRut = $cliente->rut;

            Contacto::where("contactos.id", $id)
                ->update([
                    'estado_id' => 2,
                    'updated_at' => now()
                ]);

            //INICIO Generar registro de bitácora
            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "anulacion-envio-email")->where("cobro_id", "=", $cobro_id)->first();
            $datoBitacora = [
                'bitacora_tipo_id' => $bitacoraTipo->id,
                'categoria' => $bitacoraTipo->descripcion,
                'fecha' => now(),
                'glosa' => "Email: $email Código: $codigo Id: $id Fecha Anulación: ".NOW(),
                'parametro1' => $email,
                'parametro2' => $codigo,
                'parametro3' => "Id Contacto: " . $id,
                'parametro4' =>  "Id Cliente: " . $clienteId,
                'rut' => $clienteRut,
                'texto' => "Email: $email Código: $codigo Id: $id Fecha Anulación: ".NOW(),
                'clasificacion' => 'proceso',
                'modulo' => 'contacto',
                'modulo_id' => $id,
                'modulo_type' => 'App\Models\Contacto',
            ];
            Bitacora::createBitacora($datoBitacora);
            //FIN Generar registro de bitácora

        }

        return view('web.envio_emails.anular-suscripcion')->with('contactos', $contactos);
    }

    public function respuestaEmailBrevo(Request $request)
    {

        $Estados = [
            'opened' => 'abierto',
            'unique_opened' => 'abierto',
            'clicks' => 'click',
            'requests' => 'enviado',
            'request' => 'enviado',
            'loadedByProxy' => 'enviado',
            'delivered' => 'entregado',
            'softBounces' => 'rebote suave', 
            'hardBounces' => 'rebote duro',
            'deferred' => 'diferido',
            'unsubscribed' => 'desuscrito',
            'blocked' => 'bloqueado',
            'click' => 'click'
        ];

        $arrayEstadosCierre = Configuracion::getConfiguracionAtributo(1, [10], "estadosRebotes");

        $id = $request->input('id');// 1276843;
        $email = $request->input('email');//'tfigueroa@comeduc.cl';
        $message_id = $request->input('message-id');//'<202504102001.79927301732@smtp-relay.mailin.fr>';
        $date = $request->input('date');//'2025-04-14 13:16:47';
        $tag = $request->input('tag');//'["Wsm","Planilla"]';
        $event = $request->input('event');//'opened';
        $subject = $request->input('subject');//'Nómina MetLife Seguro Póliza 138011435 periodo 2025-04-01';
        $sending_ip = $request->input('sending_ip');//'66.249.84.38';
        $ts = $request->input('ts');//1744651007;
        $ts_epoch = $request->input('ts_epoch');//1744651007853;
        $ts_event = $request->input('ts_event');//1744651007;
        $link = $request->input('link');//;
        $reason = $request->input('reason');//;
        $sender_email = $request->input('sender_email');//'metlifewsm@k-leu.cl';
        $user_agent = $request->input('user_agent');//'Mozilla/5.0 (Windows NT 5.1; rv:11.0) Gecko Firefox/11.0 (via ggpht.com GoogleImageProxy)';
        $device_used = $request->input('device_used');//'DESKTOP';
        $mirror_link = $request->input('mirror_link');//'https://icajhgj.r.af.d.sendibt2.com/tr/mr/_A0LoGlmELrjM6odHmcN5b5ThV5TSVt5KQjlIbM-B6BmGXP6P5awl9SiYdGlpO72SUaNtRM4oYGmoiL2V73rB3tZyPdSVZFSCRtFk43n5Agd57sixcC5nJKZ-1XMWRRxqOfchIaf85X3h1Y0zG4kQ_KkT1mDZjzKm_0TusW3hQOYqveTiWo5HpiIGc7yToIqL16xbIDhMjWKXgATEr_YWRJnmB4hhg0o2Glaxz8fG0-v2A';
        $string = $message_id.';'.$email.';'.$date.';'.$tag.';'.$event.';'.$subject.';'.$ts.';'.$ts_epoch.';'.$ts_event.';'.$sender_email.';'.$user_agent.';'.$device_used;

        $Estado = $Estados[$event];


        if( is_array($arrayEstadosCierre) && !empty($arrayEstadosCierre) )
        {
            if(in_array($Estado, $arrayEstadosCierre))
            {
                $valor = $email;
                $estadoId = 3;//Bloaqueado
                $observacion = date("Y-m-d") . " cambio automático por $Estado";
                Contacto::updateContactoEmail($valor, $estadoId, $observacion);
            }            
        }

        Log::build(['driver' => 'single', 'path' => storage_path('logs/brevo.log')])->info($string);
    }

    public function brevoRespuestas(Request $request)
    {

        $id = $request->input('id');// 1276843;
        $email = $request->input('email');//'tfigueroa@comeduc.cl';
        $message_id = $request->input('message-id');//'<202504102001.79927301732@smtp-relay.mailin.fr>';
        $date = $request->input('date');//'2025-04-14 13:16:47';
        $tag = $request->input('tag');//'["Wsm","Planilla"]';
        $event = $request->input('event');//'opened';
        $subject = $request->input('subject');//'Nómina MetLife Seguro Póliza 138011435 periodo 2025-04-01';
        $sending_ip = $request->input('sending_ip');//'66.249.84.38';
        $ts = $request->input('ts');//1744651007;
        $ts_epoch = $request->input('ts_epoch');//1744651007853;
        $ts_event = $request->input('ts_event');//1744651007;
        $link = $request->input('link');//;
        $reason = $request->input('reason');//;
        $sender_email = $request->input('sender_email');//'metlifewsm@k-leu.cl';
        $user_agent = $request->input('user_agent');//'Mozilla/5.0 (Windows NT 5.1; rv:11.0) Gecko Firefox/11.0 (via ggpht.com GoogleImageProxy)';
        $device_used = $request->input('device_used');//'DESKTOP';
        $mirror_link = $request->input('mirror_link');//'https://icajhgj.r.af.d.sendibt2.com/tr/mr/_A0LoGlmELrjM6odHmcN5b5ThV5TSVt5KQjlIbM-B6BmGXP6P5awl9SiYdGlpO72SUaNtRM4oYGmoiL2V73rB3tZyPdSVZFSCRtFk43n5Agd57sixcC5nJKZ-1XMWRRxqOfchIaf85X3h1Y0zG4kQ_KkT1mDZjzKm_0TusW3hQOYqveTiWo5HpiIGc7yToIqL16xbIDhMjWKXgATEr_YWRJnmB4hhg0o2Glaxz8fG0-v2A';

        $insert = [
            'id_webhook' => $id,
            'email' => $email,
            'mensaje_id' => $message_id,
            'date' => $date,
            'tag' => $tag,
            'evento' => $event,
            'asunto' => $subject,
            'ip_envio' => $sending_ip,
            'ts' => $ts,
            'ts_epoch' => $ts_epoch,
            'ts_event' => $ts_event,
            'link' => $link,
            'mirror_link' => $mirror_link,
            'reason' => $reason,
            'email_envio' => $sender_email,
            'navegador' => $user_agent,
            'dispositivo' => $device_used,
            'created_at' => NOW(),
            'updated_at' => NOW(),
        ];

        Brevo::create($insert);

    }
}
