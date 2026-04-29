<?php

namespace App\Jobs;

use App\Class\BrevoComunicacion;
use App\Models\EnvioEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnvioEmailComunicacion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $email;
    public $dato;
    public $envio_titulo;
    public $envio_nombre;
    public $respuesta_titulo;
    public $respuesta_nombre;
    public $template_id;
    public $variablesString;
    public $variableDatos;   
    public $asunto;
    public $variablesCampos;


    public $categoria;
    public $metodo;
    public $periodo;
    public $rut;
    public $proveedor;
    public $modulo;
    public $id;
    public $modulo_type;
    public $userId;
    public $comunicacionCobroId;
    public $comunicacionEmpresaId;
    public $comunicacionId;
    public $comunicacionCicloId;
    public $archivos_adjuntos;



    public function __construct($email, $dato, $envio_titulo, $envio_nombre, $respuesta_titulo, $respuesta_nombre, $template_id, $variablesString, $variableDatos, $asunto, $variablesCampos, $matrizEnvioEmail, $archivos_adjuntos = NULL)
    {
        $this->email = $email;
        $this->dato = $dato;
        $this->envio_titulo = $envio_titulo;
        $this->envio_nombre = $envio_nombre;
        $this->respuesta_titulo = $respuesta_titulo;
        $this->respuesta_nombre = $respuesta_nombre;
        $this->template_id = $template_id;
        $this->variablesString = $variablesString;
        $this->variableDatos = $variableDatos;
        $this->asunto = $asunto;
        $this->respuesta_nombre = $respuesta_nombre;
        $this->variablesCampos = $variablesCampos;
        $this->archivos_adjuntos = $archivos_adjuntos;

        $this->categoria = $matrizEnvioEmail['categoria'];
        $this->metodo = $matrizEnvioEmail['metodo'];
        $this->periodo = $matrizEnvioEmail['periodo'];
        $this->rut = $matrizEnvioEmail['rut'];
        $this->proveedor = $matrizEnvioEmail['proveedor'];
        $this->modulo = $matrizEnvioEmail['modulo'];
        $this->id = $matrizEnvioEmail['id'];
        $this->modulo_type = $matrizEnvioEmail['modulo_type'];
        $this->userId = $matrizEnvioEmail['userId'];
        $this->comunicacionCobroId = $matrizEnvioEmail['comunicacionCobroId'];
        $this->comunicacionEmpresaId = $matrizEnvioEmail['comunicacionEmpresaId'];
        $this->comunicacionId = $matrizEnvioEmail['comunicacionId'];
        $this->comunicacionCicloId = $matrizEnvioEmail['comunicacionCicloId'];
                
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $variableDatos[] = $this->email;
        foreach($this->variablesCampos as $campo)
        {
            $variableDatos[] = $this->dato->$campo;
        }

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setSender($this->envio_titulo, $this->envio_nombre);
        $emailProceso->setReplyTo($this->respuesta_titulo, $this->respuesta_nombre);
        $emailProceso->setTemplateHTML($this->template_id);
        $emailProceso->setContenidoVariable($this->variablesString);
        $emailProceso->setContenidoValores($variableDatos);
        $emailProceso->setTags(['tags']);
        $emailProceso->setAsunto(str_replace($this->variablesString, $variableDatos, $this->asunto));
        if( !empty($this->archivos_adjuntos) )
        {
            $archivosAdjuntos = $this->archivos_adjuntos;
            foreach($archivosAdjuntos as $archivo => $ruta)
            {
                $existeArchivo = file_exists($ruta);
                if($existeArchivo)
                {
                    $emailProceso->setAdjuntos($ruta, $archivo);
                }
            }        
        }
        $emailProceso->setTo($this->email);
        $emailProceso->enviarEmailBrevo();
        $mensaje_id = $emailProceso->getMensajeId();
        $cuerpo = $emailProceso->getContenidoCuerpo();
        $largo = strlen($mensaje_id);

        if($largo <= 50){

            EnvioEmail::create([
                'categoria' => $this->categoria,
                'canal' => $this->metodo,
                'periodo' => $this->periodo,
                'email' => $this->email,
                'asunto' => $this->asunto,
                'fecha' => NOW(),
                'cuerpo' => $cuerpo,
                'parametro1' => 'Template Id: ' . $this->template_id,
                'parametro2' => $this->periodo,
                'parametro3' => NULL,
                'parametro4' => NULL,
                'emails' => $this->email,
                'rut' => (empty($this->rut)) ? 99999999 : $this->rut,
                'mensaje_id' => $mensaje_id,
                'tipo_envio' => 'individual',
                'evento' => 'enviado',
                'evento_fecha' => NOW(),
                'proveedor' => $this->proveedor,
                'modulo' => $this->modulo,
                'modulo_id' => $this->id,
                'modulo_type' => $this->modulo_type,
                'user_id' => $this->userId,
                'cobro_id' => $this->comunicacionCobroId,
                'empresa_id' => $this->comunicacionEmpresaId,
                'deuda_id' => NULL,
                'comunicacion_id' => $this->comunicacionId,
                'comunicacion_ciclo_id' => $this->comunicacionCicloId,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

        }

    }
}
