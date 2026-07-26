<?php

namespace App\Http\Controllers;

use App\Mail\EnvioCampanaDinamicaMailable;
use App\Models\Bitacora;
use App\Models\BitacoraProceso;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\Deuda;
use App\Models\EnvioEmail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class ComunicacionSmsController extends Controller
{
    const API_KEY_BREVO = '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';

    public function smsCampana(Request $request)
    {
        $request = $request->all();
        $categoria = $request["categoria"];
        $email_cliente_tipo = $request["email_cliente_tipo"];
        $subnomina_id = $request["subnomina_id"];
        $cobro_id = $request["cobro_id"];
        $periodo = $request["periodo"];
        $user = Auth::user();
        $cobro = Cobro::where('id', $cobro_id)->first();
        $empresa_id = $cobro->empresa_id;
        $periodoArch = str_replace(array("/", "-"), "", $periodo);

        $clientesPeriodos = Deuda::leftJoin("clientes", "clientes.rut", "deudas.rut")
                                    ->select(
                                        DB::raw("DISTINCT deudas.poliza AS poliza"),
                                        DB::raw("deudas.rut as rut"),
                                        DB::raw("deudas.nombres as nombres"),
                                        DB::raw("deudas.apellidos_1 as apellidos_1"),
                                        DB::raw("deudas.apellidos_2 as apellidos_2"),
                                        DB::raw("deudas.template_id as template_id"),
                                        DB::raw("clientes.id as cliente_id"),
                                        DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE contactos.codigo = poliza AND contactos.cliente_id = cliente_id AND contactos.estado_id = 1) as contactos"),
                                    )
                                    ->where('deudas.cobro_id', $cobro_id)
                                    ->where('deudas.periodo', $periodo)
                                    ->whereNotNull('clientes.id')
                                    ->where(DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE contactos.codigo = poliza AND contactos.cliente_id = cliente_id AND contactos.estado_id = 1)"), ">", "0")
                                    ->get();

        foreach($clientesPeriodos as $clientePeriodo)
        {

            $poliza = $clientePeriodo->poliza;
            $rut = $clientePeriodo->rut;
            $nombres = strtolower($clientePeriodo->nombres);
            $apellidos_1 = strtolower($clientePeriodo->apellidos_1);
            $apellidos_2 = strtolower($clientePeriodo->apellidos_2);
            $cliente_id = $clientePeriodo->cliente_id;
            $contactos = $clientePeriodo->contactos;
            $template_id = $clientePeriodo->template_id;

            $contactos = Contacto::select(
                                            "contactos.nombre",
                                            "contactos.valor",
                                            "contactos.destino",
                                            "contactos.codigo"
                                            )
                                        ->where('contactos.cobro_id', $cobro_id)
                                        ->where('contactos.cliente_id', $cliente_id)
                                        ->where('contactos.codigo', $poliza)
                                        ->where('contactos.tipo', "celular")
                                        ->where('contactos.estado_id', 1)
                                        ->get();

                foreach($contactos as $contacto) {

                    $email = $contacto->valor;
                    $parametro1 = $poliza;
                    $parametro2 = $periodoArch;
                    $parametro3 = $contacto->valor;
                    $parametro4 = NULL;

                    //echo $email .' - '. $template_id.' - '.$poliza.' - '.$rut.' - '.$nombres.' - '.$cliente_id.' - '.$contactos . "<br />";

                    
                    $enviado = EnvioEmail::where('envio_emails.email', $email)
                                            ->where('envio_emails.parametro2', $periodoArch)
                                            ->where('envio_emails.parametro4', $poliza)
                                            ->where('envio_emails.rut', $rut)
                                            ->where('envio_emails.categoria', 'envío campaña')
                                            ->get()
                                            ->count();

                    if( $enviado == 0 )
                    {

                        $asunto = "Recaudación Coaniquem " . $nombres;
                        $datos["poliza"] = $poliza;
                        $datos["periodo"] = $periodo;
                        $cuerpomensaje = 'Coaniquem: '.$nombres. ', te invitamos a que continúes siendo parte de esta linda causa, para donar ingresa aquí.';

                        $envio = EnvioEmail::create([
                            'categoria' => 'envío campaña',
                            'canal' => 'sms',
                            'periodo' => $periodoArch,
                            'email' => $email,
                            'asunto' => $asunto,
                            'fecha' => now(),
                            'cuerpo' => $cuerpomensaje,
                            'parametro1' => $parametro1,
                            'parametro2' => $parametro2,
                            'parametro3' => $parametro3,
                            'parametro4' => $parametro4,
                            'emails' => $email,
                            'rut' => $rut,
                            'mensaje_id' => NULL,
                            'tipo_envio' => 'masivo',
                            'evento' => 'enviado',
                            'evento_fecha' => now(),
                            'modulo' => 'deuda',
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                            'user_id' => $user->id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id,
                            'deuda_id' => 1,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

                        $id_envio = $envio->id;
                        //$mensaje_id = $id_envio.'-'.$rut.'-'.$periodo.'@serviex.cl';

                            // Configure API key authorization: api-key
                            $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', API_KEY_BREVO);
                            $apiInstance = new \Brevo\Client\Api\TransactionalSMSApi(new \GuzzleHttp\Client(), $config);

                            $smsCuerpo['sender'] = '56961598728';
                            $smsCuerpo['recipient'] = '56'.$email; 
                            $smsCuerpo['content'] = $cuerpomensaje;
                            $smsCuerpo['type'] = 'marketing';//default to 'transactional'
                            $smsCuerpo['tag'] = 'wsm';
                            $smsCuerpo['webUrl'] = route('brevo.sms.respuesta');

                            $sendTransacSms = new \Brevo\Client\Model\SendTransacSms($smsCuerpo);

                            try {

                                $result = $apiInstance->sendTransacSms($sendTransacSms);

                                $reference = $result['reference'];//1rrv6aef9ghci34y38bd
                                $mensaje_id = $result['messageId'];//4956549799973161
                                $smsCount = $result['smsCount'];//1
                                $usedCredits = $result['usedCredits'];// 6.823
                                $remainingCredits = $result['remainingCredits'];// 359.06

                                //echo "Reference : " . $reference . "<br />";
                                //echo "Message Id : " . $messageId . "<br />";
                                //echo "Sms Count : " . $smsCount . "<br />";
                                //echo "Used Credits : " . $usedCredits . "<br />";
                                //echo "Remaining Credits : " . $remainingCredits . "<br />";
                            
                            } catch (Exception $e) {
                            
                                echo 'Exception when calling TransactionalSMSApi->sendTransacSms: ', $e->getMessage(), PHP_EOL;
                            
                            }

                            EnvioEmail::where('id', $id_envio)->update(['mensaje_id' => $mensaje_id]);

                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-sms-campaña-dinámica")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => "Período: $periodoArch A: $contacto->valor Rut: $poliza",
                                'parametro1' => $poliza,
                                'parametro2' => $periodoArch,
                                'parametro3' => $contacto->valor,
                                'parametro4' => $reference,
                                'rut' => $rut,
                                'texto' => "Período: $periodoArch A: $contacto->valor Rut: $poliza",
                                'clasificacion' => 'sms',
                                'modulo' => 'deuda',
                                'modulo_id' => $id_envio,
                                'modulo_type' => 'App\Models\EnvioEmail',
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora
                    }
                }
        }

        /*
        $registros = $clientesPeriodos->count();

        $datoBitacoraProceso = [
            'categoria' => 'envío archivo email',
            'fecha' => now(),
            'glosa' => 'Envío de Campaña Dinámica: Período  ' . $periodoArch . ' Registros '. $registros,
            'parametro1' => $periodoArch,
            'parametro2' => $registros,
            'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
            'parametro4' => NULL,
            'texto' => 'Envío de Campaña Dinámica: Período ' . $periodoArch . ' Registros '. $registros,
            'modulo' =>'deudas',
            'cobro_id' => $cobro_id
        ];

        BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

        $msj = 'Se procesaron ' .  $registros . ' registro(s)';
        Session::flash('mensaje', $msj);
        return redirect()->route('subnominas', $cobro_id);
        */
        
    }
}
