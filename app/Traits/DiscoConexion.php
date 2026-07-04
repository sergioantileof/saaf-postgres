<?php

namespace App\Traits;

use App\Models\Disco;
use App\Models\ProcesoSeleccionado;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

trait DiscoConexion{

    public function getDisco(int $procesoId, int $nominaId)
    {
        try{

            $respuesta = [];

            $disk = Storage::class;
            $ruta = NULL;

            $estadoId = 1;

            $proceso = ProcesoSeleccionado::where("proceso_id", "=", $procesoId)->where("cobro_id", "=", $nominaId)->where("estado_id", "=", $estadoId)->first();

            $procesoId = $proceso->proceso_id;

            $disco = Disco::where("proceso_id", "=", $procesoId)->first();
            
            $ruta = ($disco->ruta == '/') ? '' : $disco->ruta;

            if( $disco->driver == 'sftp'){
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => Crypt::decryptString($disco->clave),
                    'port' => $disco->puerto,
                    'root' => $ruta,
                    'timeout' => $disco->tiempo,
                ]);
        
            }elseif( $disco->driver == 's3'){
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => Crypt::decryptString($disco->clave),
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url,
                    'options' => ['ACL' => 'private']
                ]);
        
            }
            
            $respuesta['disk'] = $disk;
            $respuesta['ruta'] = $ruta;
            $respuesta['estado'] = 'ok';
            $respuesta['mensaje'] = 'proceso exitoso';

            return $respuesta;

        }catch(\Exception $e)
        {

            $respuesta['disk'] = NULL;
            $respuesta['ruta'] = NULL;
            $respuesta['estado'] = 'error';
            $respuesta['mensaje'] = 'Excepción getDisco: ' . $e->getMessage();
            Log::info('Excepción getDisco: ' . $e->getMessage());
            return false;

        }


    }

    public function getDiscoById(int $Id)
    {
        try{

            $respuesta = [];

            $disk = Storage::class;
            $ruta = NULL;

            $estadoId = 1;

            $disco = Disco::where("id", "=", $Id)->where("estado_id", "=", $estadoId)->first();
            
            $ruta = $disco->ruta;

            if( $disco->driver == 'sftp')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => Crypt::decryptString($disco->clave),
                    'port' => $disco->puerto,
                    'root' => $disco->ruta,
                    'timeout' => $disco->tiempo,
                ]);
        
            }elseif( $disco->driver == 's3')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => Crypt::decryptString($disco->clave),
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url,
                    'options' => ['ACL' => 'private']
                ]);
        
            }
            
            $respuesta['disk'] = $disk;
            $respuesta['ruta'] = $ruta;
            $respuesta['estado'] = 'ok';
            $respuesta['mensaje'] = 'proceso exitoso';

            return $respuesta;

        }catch(\Exception $e)
        {

            Log::info('Excepción getDisco: ' . $e->getMessage());
            $respuesta['estado'] = 'error';
            $respuesta['mensaje'] = $e->getMessage();
            return $respuesta;

        }



    } 

    public function getDiscoByIdAndRuta(int $Id)
    {
        try{

            $respuesta = [];

            $disk = Storage::class;
            $ruta = NULL;

            $estadoId = 1;

            $disco = Disco::where("id", "=", $Id)->where("estado_id", "=", $estadoId)->first();
            
            $ruta = $disco->ruta;

            if( $disco->driver == 'sftp')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => Crypt::decryptString($disco->clave),
                    'port' => $disco->puerto,
                    'root' => $disco->ruta,
                    'timeout' => $disco->tiempo,
                ]);
        
            }elseif( $disco->driver == 's3')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => Crypt::decryptString($disco->clave),
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url,
                    'root' => $disco->ruta,
                    'options' => ['ACL' => 'private']
                ]);
        
            }
            
            $respuesta['disk'] = $disk;
            $respuesta['ruta'] = $ruta;
            $respuesta['estado'] = 'ok';
            $respuesta['mensaje'] = 'proceso exitoso';

            return $respuesta;

        }catch(\Exception $e)
        {

            Log::info('Excepción getDisco: ' . $e->getMessage());
            $respuesta['estado'] = 'error';
            $respuesta['mensaje'] = $e->getMessage();
            return $respuesta;

        }



    }     
}