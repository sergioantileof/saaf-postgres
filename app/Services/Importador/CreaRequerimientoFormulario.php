<?php

namespace App\Services\Importador;

use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Deuda;
use App\Models\Email;
use App\Models\EmailArchivo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CreaRequerimientoFormulario
{

    public array $matrizExtensiones;
    public array $matrizUsers;
    public int $defaultEstadoId;
    public int $empresaId;
    public int $cobroId;
    public object $disk;
    public object $diskPublic;
    public string $discoRuta;
    public string $discoRutaLocal;

    public function __construct(array $matrizUsers, array $matrizExtensiones, int $defaultEstadoId, int $empresaId, int $cobroId, object $disk, string $discoRuta, string $discoRutaLocal)
    {

        $this->matrizUsers = $matrizUsers;
        $this->matrizExtensiones = $matrizExtensiones;
        $this->defaultEstadoId = $defaultEstadoId;
        $this->empresaId = $empresaId;
        $this->cobroId = $cobroId;
        $this->disk = $disk;
        $this->diskPublic = Storage::disk('public');
        $this->discoRuta = $discoRuta;
        $this->discoRutaLocal = $discoRutaLocal;

    }

    public function crearRequerimiento(int $IdAgenda, string $key, string $asunto, string $cuerpo, string $fecha, string $usuario, int $bandejaId, int $userId)
    {
        $verificaKey = Deuda::where("key", "=", $key)->first();

        if( empty($verificaKey) )
        {

            try{

                $idEmail = 0;
                $id_rand = array_rand($this->matrizUsers);
                $userId = $this->matrizUsers[$id_rand];
                $msgn = NULL;
                $mensajeId = NULL; 
                $asunto = Str::limit(\App\Support\Rfc2047::decode($asunto), 255, NULL);
                $links = "0";
                $solicitudes = 1;
                $fecha = NOW();
                $uid = NULL;
                $size = NULL;
                $leido = 0;
                $empresaId = $this->empresaId;
                $cobroId = $this->cobroId;
                $respuesta_a = NULL;
                $estadoId = $this->defaultEstadoId;

                $existeEmail = Email::where("emails.mensaje_id", "=", $mensajeId)->where("emails.email_bandeja_id", "=", $bandejaId)->first();

                if( empty($existeEmail) )
                {

                    $idEmail = Email::createEmailHeader($usuario, $bandejaId, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $userId, $msgn, $estadoId, $solicitudes, $links);
                    
                    //INICIO Generar registro de bitácora
                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "requerimiento-nuevo")->where("cobro_id", "=", $this->cobroId)->first();
                    $datoBitacora = [
                        'bitacora_tipo_id' => $bitacoraTipo->id,
                        'categoria' => $bitacoraTipo->descripcion,
                        'fecha' => $fecha,
                        'glosa' => Str::limit($asunto, 200, NULL) . " ID Requerimiento: " . $idEmail,
                        'parametro1' => $idEmail,
                        'parametro2' => $respuesta_a,
                        'parametro3' => $uid,
                        'parametro4' => NULL,
                        'rut' => NULL,
                        'texto' => $asunto . " ID Requerimiento: " . $idEmail,
                        'clasificacion' => 'email',
                        'modulo' =>'requerimiento',
                        'modulo_id' => $idEmail,
                        'modulo_type' => 'App\Models\Emails',
                        'cobro_id' => $cobroId,
                        'empresa_id' => '1'
                    ];
                    Bitacora::createBitacora($datoBitacora);
                    //FIN Generar registro de bitácora

                    //Insertar los datos de los archivos adjuntos
                    $name = "";
                    $content_type = "";
                    $size = "";
                    $extension = substr($name, strripos($name, ".")+1, 10);
                    $nombreArchivo = $idEmail.'_'.\App\Support\Rfc2047::decode($name);
        
                    if( in_array(strtolower($extension), $this->matrizExtensiones) )
                    {
                        $est = $this->disk->put($this->discoRuta.$nombreArchivo, $this->diskPublic->get($this->discoRutaLocal.$nombreArchivo), 'public');

                        if($est)
                        {
                            $ruta = $this->discoRuta.$nombreArchivo;
                            $nombre = $nombreArchivo;
                            $extension = $extension;
                            $type = $content_type;
                            $size = filesize($this->discoRutaLocal.$nombreArchivo);
                            EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                            unlink($this->discoRutaLocal.$nombreArchivo);
                        }
                    }

                }else{

                    $idEmail = $existeEmail->id;
                }

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Id Procesado: ' . $idEmail, 'creación requerimiento', 'formularios');
                return $idEmail; 

            }catch(\Exception $e){
                
                AgendaProceso::updateAgenda($IdAgenda, 17, "Excepción Insert: " . $e->getMessage());

                return 0;

            }
        } 
            
        return 0;
    }

    public function crearDigitacion(int $IdAgenda, string $key, string $poliza, string $grupo, string $fecha, int $rutCliente, string $dvCliente, string $rutaLocal, string $estado, int $estadoId, int $userId, int $subnominaId)
    {
        $insert = [];
        $verificaKey = Deuda::where("key", "=", $key)->first();

        if( empty($verificaKey) )
        {

            try{

                $insert['key'] = $key;
                $insert['poliza'] = $poliza;
                $insert['grupo'] = $grupo;
                $insert['periodo'] = $fecha;
                $insert['tipo_documento'] = 'sd';//Sin documento
                $insert['fecha_emision'] = $fecha;
                $insert['rut_2'] = $rutCliente;
                $insert['dv_2'] = $dvCliente;
                $insert['tipo_cobro'] = 'sin definir';
                $insert['tipo_cobranza'] = 'sin definir';
                $insert['imagen_1'] = $rutaLocal;
                $insert['estado'] = $estado;
                $insert['estado_id'] = $estadoId;
                $insert['user_id'] = $userId;
                $insert['subnomina_id'] = $subnominaId;
                $insert['cobro_id'] = $this->cobroId;
                $insert['empresa_id'] = $this->empresaId;
                $insert['created_at'] = NOW();
                $insert['updated_at'] = NOW();

                $deuda = Deuda::createDeuda($insert);

                unset($insert);

                return $deuda->id; 

            }catch(\Exception $e){
                
                AgendaProceso::updateAgenda($IdAgenda, 17, "Excepción Insert: " . $e->getMessage());

                return 0;

            }
        } 
            
        return 0;
    }
    
}
