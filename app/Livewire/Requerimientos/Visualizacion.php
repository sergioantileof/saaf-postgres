<?php

namespace App\Livewire\Requerimientos;

use App\Class\BrevoComunicacion;
use App\Helpers\Fechas;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Email;
use App\Models\EmailArchivo;
use App\Models\EmailBandeja;
use App\Models\EmailMail;
use App\Models\RequerimientoCategoria;
use App\Models\RequerimientoSubcategoria;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use PHPMailer\PHPMailer\Exception;
use Livewire\Attributes\Locked;

class Visualizacion extends Component
{

    public $urlLogo;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idEmail;
    public $estadoId = 20;
    public $mensaje;
    public $totalPesoArchivos;
    
    //Objetos
    public $email;
    public $emailRespuestas;
    public $emailMailFrom = [];
    public $emailMailTo = [];
    public $emailMailCc = [];
    public $emailArchivos;
    public $bandeja;
    public $emailEnviarArchivos;

    public $categoriaId;
    public $subcategoriaId;
    public $categorias;
    public $subcategorias;

    public $parametro_1;
    public $parametro_2;
    public $parametro_3;
    public $parametro_4;
    public $parametro_5;
    public $parametro_6;
    public $parametro_7;
    public $parametro_8;

    public $label_parametro_1;
    public $label_parametro_2;
    public $label_parametro_3;
    public $label_parametro_4;
    public $label_parametro_5;
    public $label_parametro_6;
    public $label_parametro_7;
    public $label_parametro_8;
    
    public $valida_parametro_1;
    public $valida_parametro_2;
    public $valida_parametro_3;
    public $valida_parametro_4;
    public $valida_parametro_5;
    public $valida_parametro_6;
    public $valida_parametro_7;
    public $valida_parametro_8;

    public $emailMailToAdd;
    public $emailMailCCAdd;
    public $emailMailResponder = [];

    public function mount()
    {
        $this->urlLogo = env('APP_URL') . 'assets/images/brand-logos/' . env('LOGO_COMPROBANTE');
        $this->email = Email::where("emails.id", "=", $this->idEmail)->first();
        $this->emailRespuestas = Email::where("emails.respondido_mensaje_id", "=", $this->email->mensaje_id)->get();
        $emailsMailFrom = EmailMail::where("email_mails.email_id", "=", $this->idEmail)->where("email_mails.tipo", "=", "from")->get();
        $emailsMailTo = EmailMail::where("email_mails.email_id", "=", $this->idEmail)->where("email_mails.tipo", "=", "to")->get();
        $emailsMailCc = EmailMail::where("email_mails.email_id", "=", $this->idEmail)->where("email_mails.tipo", "=", "cc")->get();
        $this->emailArchivos = EmailArchivo::where("email_archivos.email_id", "=", $this->idEmail)->get();
        $this->emailEnviarArchivos = EmailArchivo::where("email_archivos.email_id", "=", $this->idEmail)->where("email_archivos.enviar", "=", "1")->get();

        $emailBandeja = EmailBandeja::find($this->email->email_bandeja_id);
        if(!empty($emailBandeja->label_parametro_1)){
            $param_1 = explode(":", $emailBandeja->label_parametro_1);
            $this->label_parametro_1 = $param_1[0];
            $this->valida_parametro_1 = $param_1[1];
        }

        if(!empty($emailBandeja->label_parametro_2)){
            $param_2 = explode(":", $emailBandeja->label_parametro_2);
            $this->label_parametro_2 = $param_2[0];
            $this->valida_parametro_2 = $param_2[1];
        }

        if(!empty($emailBandeja->label_parametro_3)){
            $param_3 = explode(":", $emailBandeja->label_parametro_3);
            $this->label_parametro_3 = $param_3[0];
            $this->valida_parametro_3 = $param_3[1];
        }

        if(!empty($emailBandeja->label_parametro_4)){
            $param_4 = explode(":", $emailBandeja->label_parametro_4);
            $this->label_parametro_4 = $param_4[0];
            $this->valida_parametro_4 = $param_4[1];
        }

        if(!empty($emailBandeja->label_parametro_5)){
            $param_5 = explode(":", $emailBandeja->label_parametro_5);
            $this->label_parametro_5 = $param_5[0];
            $this->valida_parametro_5 = $param_5[1];
        }

        if(!empty($emailBandeja->label_parametro_6)){
            $param_6 = explode(":", $emailBandeja->label_parametro_6);
            $this->label_parametro_6 = $param_6[0];
            $this->valida_parametro_6 = $param_6[1];
        }

        if(!empty($emailBandeja->label_parametro_7)){
            $param_7 = explode(":", $emailBandeja->label_parametro_7);
            $this->label_parametro_7 = $param_7[0];
            $this->valida_parametro_7 = $param_7[1];
        }

        if(!empty($emailBandeja->label_parametro_8)){
            $param_8 = explode(":", $emailBandeja->label_parametro_8);
            $this->label_parametro_8 = $param_8[0];
            $this->valida_parametro_8 = $param_8[1];
        }

        $this->parametro_1 = $this->email->parametro_1;
        $this->parametro_2 = $this->email->parametro_2;
        $this->parametro_3 = $this->email->parametro_3;
        $this->parametro_4 = $this->email->parametro_4;
        $this->parametro_5 = $this->email->parametro_5;
        $this->parametro_6 = $this->email->parametro_6;
        $this->parametro_7 = $this->email->parametro_7;
        $this->parametro_8 = $this->email->parametro_8;

        foreach($emailsMailFrom as $emailMailFrom)
        {
            array_push($this->emailMailFrom, $emailMailFrom->mail);
        }

        foreach($emailsMailTo as $emailMailTo)
        {
            array_push($this->emailMailTo, $emailMailTo->mail);
        }

        foreach($emailsMailCc as $emailMailCc)
        {
            array_push($this->emailMailCc, $emailMailCc->mail);
        }

        foreach($this->emailArchivos as $emailArchivo)
        {
            $this->totalPesoArchivos += $emailArchivo->size;
        }

        $this->totalPesoArchivos = round($this->totalPesoArchivos/1024);

        $email = Email::find($this->idEmail);
        $this->subcategoriaId = $email->requerimiento_subcategoria_id;
        $subcategoria = RequerimientoSubcategoria::find($this->subcategoriaId);
        $this->categoriaId = $subcategoria->requerimiento_categoria_id;
        $this->categorias = RequerimientoCategoria::all();
        $this->subcategorias = RequerimientoSubcategoria::where("requerimiento_categoria_id", "=", $this->categoriaId)->get();
        $this->bandeja = EmailBandeja::find($email->email_bandeja_id);

    }

    public function eliminarMail($origen, $email)
    {
    
        if( $origen == 'to' )
        {
            if (($key = array_search($email, $this->emailMailTo)) !== false) {
                unset($this->emailMailTo[$key]);
            }
        }

        if( $origen == 'from' )
        {
            if (($key = array_search($email, $this->emailMailFrom)) !== false) {
                unset($this->emailMailFrom[$key]);
            }
        }

        if( $origen == 'cc' )
        {
            if (($key = array_search($email, $this->emailMailCc)) !== false) {
                unset($this->emailMailCc[$key]);
            }
        }
        return $this->render();
    }

    public function descargarAdjunto($idArchivo)
    {
        redirect()->route('exportar.descarga.archivo.mail', $idArchivo);
    }

    public function procesarRespuesta()
    {

        if(!empty($this->emailMailToAdd))
        {
            $emailMailToAdd = str_replace([";", ","], [";", ";"], $this->emailMailToAdd);
            $emailMailToAdd = explode(";", $emailMailToAdd);

            foreach ($emailMailToAdd as $mailToAdd)
            {
                array_push($this->emailMailResponder, trim($mailToAdd));
            }
        }

        if(!empty($this->emailMailCCAdd))
        {
            $emailMailCCAdd = str_replace([";", ","], [";", ";"], $this->emailMailCCAdd);
            $emailMailCCAdd = explode(";", $emailMailCCAdd);

            foreach ($emailMailCCAdd as $mailCCAdd)
            {
                array_push($this->emailMailResponder, trim($mailCCAdd));
            }
        }

        foreach($this->emailMailFrom as $mailFrom)
        {
            array_push($this->emailMailResponder, trim($mailFrom));
        }

        foreach($this->emailMailTo as $mailTo)
        {
            array_push($this->emailMailResponder, trim($mailTo));
        }

        foreach($this->emailMailCc as $mailCc)
        {
            array_push($this->emailMailResponder, trim($mailCc));
        }

        try {

            if( (count($this->emailMailResponder) == 0) )
            {
                $this->dispatch('alerta', titulo: "Debes agregar a lo menos 1 correo electrónico.");

            }elseif(empty($this->mensaje))
            {
                $this->dispatch('alerta', titulo: "Debes escribir el mensaje de respuesta");

            }elseif(empty($this->categoriaId)){
                
                $this->dispatch('alerta', titulo: "Debes seleccionar una Categoría");
            
            }elseif(empty($this->subcategoriaId)){
                
                $this->dispatch('alerta', titulo: "Debes seleccionar una Subcategoría");

            }else{

                $feriados = Fechas::getFeriados();
                $idEmail = $this->idEmail;
                $estadoId = $this->estadoId;
                $smtp = $this->bandeja->smtp;

                $idReq = $idEmail;
                $mensaje = $this->mensaje;
                $emailMatriz = [];
                $emailBandeja = [];
                $email = Email::where("emails.id", "=", $idEmail)->first();
                $bandeja = EmailBandeja::find($email->email_bandeja_id);
                $usuario = $bandeja->usuario;
                $bandeja_id = $bandeja->id;
                $asuntoOriginal = $email->asunto;

                $emailEnviarArchivos = EmailArchivo::where("email_archivos.email_id", "=", $this->idEmail)->where("email_archivos.enviar", "=", "1")->get();

                //Asigno el email de la bandeja en gestión
                array_push($emailBandeja, $usuario);

                $asunto = 'Respuesta ID['.$idEmail.']: '.$asuntoOriginal;

                //ACTUALIZAR SUBCATEGORÍA
                Email::updateSubcategoria((int)$this->subcategoriaId, $this->idEmail);

                $emailProceso = new BrevoComunicacion();
                $emailProceso->setTemplateHTML(3);
                $emailProceso->setContenidoVariable(['{Logo}', '{ReqId}', '{Mensaje}']);
                $emailProceso->setContenidoValores([$this->urlLogo, $idEmail, $mensaje]);
                $emailProceso->setTags(['Requerimientos']);
                $emailProceso->setAsunto($asunto);

                foreach($this->emailMailResponder as $mailResponder)
                {
                    foreach($emailEnviarArchivos as $emailEnviarArchivo)
                    {
                        $emailProceso->setAdjuntos($emailEnviarArchivo->ruta.$emailEnviarArchivo->nombre, $emailEnviarArchivo->nombre);
                        EmailArchivo::updateEmailArchivoEnviado($emailEnviarArchivo->id, '1');
                    }

                    $emailProceso->setTo($mailResponder);
                    $emailProceso->enviarEmailBrevo();
                }

                //Actualizar parametros
                $update['parametro_1'] = (!empty($this->parametro_1)) ? $this->parametro_1 : NULL;
                $update['parametro_2'] = (!empty($this->parametro_2)) ? $this->parametro_2 : NULL;
                $update['parametro_3'] = (!empty($this->parametro_3)) ? $this->parametro_3 : NULL;
                $update['parametro_4'] = (!empty($this->parametro_4)) ? $this->parametro_4 : NULL;
                $update['parametro_5'] = (!empty($this->parametro_5)) ? $this->parametro_5 : NULL;
                $update['parametro_6'] = (!empty($this->parametro_6)) ? $this->parametro_6 : NULL;
                $update['parametro_7'] = (!empty($this->parametro_7)) ? $this->parametro_7 : NULL;
                $update['parametro_8'] = (!empty($this->parametro_8)) ? $this->parametro_8 : NULL;
                Email::updateParametros($update, $this->idEmail);

                //Actualizar tabla email con la respuesta, sla, etc.
                //Si el estado seleccionado corresponde al finalizado, entonces se genera al update del estado original
                $sla_tipo = $bandeja->sla_tipo;
                $sla_valor = $bandeja->sla_valor;
                $respuesta_a = $email->mensaje_id;
                $Msgn = NULL;
                $mensajeId = NULL;
                $cuerpo = $mensaje;
                $fecha = now();

                if( $estadoId == 20 || $estadoId == 27 )
                {
                    Email::updateEmailHeader($sla_tipo, $sla_valor, $respuesta_a, $mensajeId, $cuerpo, $fecha, $feriados, $estadoId);
                }

                //Crear registro en tabla de Emails para registrar la respuesta
                $uid = NULL;
                $size = NULL;
                $leido = 0;
                $empresaId = $bandeja->empresa_id;
                $cobroId = $bandeja->cobro_id;
                $idEmail = Email::createRespuesta($usuario, $bandeja_id, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $estadoId, $respuesta_a, $Msgn);

                //INICIO Generar registro de bitácora
                $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "requerimiento-respuesta")->where("cobro_id", "=", $cobroId)->first();
                $datoBitacora = [
                    'bitacora_tipo_id' => $bitacoraTipo->id,
                    'categoria' => $bitacoraTipo->descripcion,
                    'fecha' => $fecha,
                    'glosa' => $asunto . " ID Requerimiento: " . $idReq,
                    'parametro1' => $idReq,
                    'parametro2' => $respuesta_a,
                    'parametro3' => $uid,
                    'parametro4' => NULL,
                    'rut' => NULL,
                    'texto' => $asunto . " ID Requerimiento: " . $idReq,
                    'clasificacion' => 'email',
                    'modulo' =>'requerimiento',
                    'modulo_id' => $idReq,
                    'modulo_type' => 'App\Models\Emails',
                    'cobro_id' => $cobroId,
                    'empresa_id' => $empresaId,
                ];
                Bitacora::createBitacora($datoBitacora);
                //FIN Generar registro de bitácora

                $mensaje = 'Se registra respuesta a requerimiento: ' . $asuntoOriginal;

                Session::flash('mensaje', $mensaje);
                return redirect()->route('requerimientos.index');

            }

        } catch (Exception $e) {

            $mensaje = 'Se generó la siguiente excepción: ' . $e->getMessage();

            Session::flash('mensaje', $mensaje);
            return redirect()->route('requerimientos.index');
        }
    }

    public function render()
    {
        return view('livewire.requerimientos.visualizacion');
    }
}
