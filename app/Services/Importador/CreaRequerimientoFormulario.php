<?php

namespace App\Services\Importador;

use App\Helpers\ExcepcionHelpers;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Deuda;
use App\Models\Email;
use App\Models\EmailArchivo;
use App\Models\EmailMail;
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
    public string $metodoAlmacenamiento;
    public object $diskDestino;
    public string $rutaDiscoDestino;

    public function __construct(array $matrizUsers, array $matrizExtensiones, int $defaultEstadoId, int $empresaId, int $cobroId, object $disk, string $discoRuta, string $discoRutaLocal, object $diskDestino, string $rutaDiscoDestino)
    {

        $this->matrizUsers = $matrizUsers;
        $this->matrizExtensiones = $matrizExtensiones;
        $this->defaultEstadoId = $defaultEstadoId;
        $this->empresaId = $empresaId;
        $this->cobroId = $cobroId;
        $this->disk = $disk;
        $this->diskPublic = Storage::disk('raiz');
        $this->discoRuta = $discoRuta;
        $this->discoRutaLocal = $discoRutaLocal;
        $this->diskDestino = $diskDestino;
        $this->rutaDiscoDestino = $rutaDiscoDestino;
        $this->metodoAlmacenamiento = "destino";

    }

    public function crearRequerimiento(int $IdAgenda, string $key, string $asunto, string $cuerpo, string $discoRutaLocalFile, array $documentos, string $fecha, string $usuario, int $bandejaId, int $userId)
    {

        try{

            $verificaKey = Deuda::where("key", "=", $key)->first();

            if( empty($verificaKey) )
            {

                $idEmail = 0;
                $id_rand = array_rand($this->matrizUsers);
                $userId = $this->matrizUsers[$id_rand];
                $msgn = NULL;
                $mensajeId = $discoRutaLocalFile; 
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
                $rutaAlmacenamiento = NULL;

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
                        'empresa_id' => $this->empresaId,
                    ];
                    Bitacora::createBitacora($datoBitacora);
                    //FIN Generar registro de bitácora

                    $tipo = 'from';
                    list($usu, $dom) = explode("@", $usuario);
                    $nombre = $usu;
                    $usuario = $usuario;
                    $host = $dom;
                    $mail = $usuario;
                    EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);

                    foreach($documentos as $documento)
                    {

                        // Log::info($idEmail);
                        // Log::info($documentos);
                        //Insertar los datos de los archivos adjuntos
                        $name = basename(public_path($documento));
                        $size = filesize(public_path($documento));
                        $content_type = mime_content_type(public_path($documento));
                        $extension = substr($name, strripos($name, ".")+1, 10);
                        $nombreArchivo = $idEmail.'_'.\App\Support\Rfc2047::decode($name);

                        // echo "ID: " . $idEmail . " | archivos: " . count($documentos) . PHP_EOL;
                        // echo "ID: " . $idEmail . " | name: " . $name . PHP_EOL;
                        // echo "ID: " . $idEmail . " | content_type: " . $content_type . PHP_EOL;
                        // echo "ID: " . $idEmail . " | extension: " . $extension . PHP_EOL;

                        if( in_array(strtolower($extension), $this->matrizExtensiones) )
                        {

                            // echo "ID: " . $idEmail . " | extension válida: " . $extension . PHP_EOL;                        

                            if($this->metodoAlmacenamiento == "local")
                            {
                                $est = true;
                                $rutaAlmacenamiento = $documento;
                                
                            }elseif($this->metodoAlmacenamiento == "destino")
                            {
                                $existe = $this->diskPublic->exists($this->discoRutaLocal.$name);

                                if($existe)
                                {
                                    $est = $this->diskDestino->put($this->rutaDiscoDestino.$nombreArchivo, $this->diskPublic->get($this->discoRutaLocal.$name), 'public');
                                    $rutaAlmacenamiento = $this->rutaDiscoDestino.$nombreArchivo;

                                }else{
                                    $est = false;
                                }                            
                            }

                            // echo "ID: " . $idEmail . " | Origen: " . $this->discoRutaLocal.$name . PHP_EOL;
                            // echo "ID: " . $idEmail . " | Destino: " . $this->rutaDiscoDestino.$nombreArchivo . PHP_EOL;
                            // echo "ID: " . $idEmail . " | Var est: " . $est . PHP_EOL;

                            if($est)
                            {
                                $ruta = $rutaAlmacenamiento;
                                $nombre = $nombreArchivo;
                                $extension = $extension;
                                $type = $content_type;
                                $size = $size;
                                EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $idEmail, $empresaId, $cobroId);
                                unlink(public_path($documento));
                            }
                        }
                    }

                    // echo PHP_EOL.PHP_EOL;

                }else{

                    $idEmail = $existeEmail->id;
                }

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Id Procesado: ' . $idEmail, 'creación requerimiento', 'formularios');
                return $idEmail;

            }else{
                return 0;
            }

        }catch(\Exception $e){

            $error = ExcepcionHelpers::getExcepcion($e, "Key: " . $key);
            AgendaProceso::updateAgenda($IdAgenda, 17, $error);
            return 0;

        }
 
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