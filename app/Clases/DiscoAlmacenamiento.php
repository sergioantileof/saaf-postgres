<?php

namespace App\Clases;

use Exception;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class DiscoAlmacenamiento 
{

    public $disco;

    public function __construct($disco)
    {
        $this->disco = $disco;
    }

    public function getDisco()
    {

        $disk = NULL;

        if( $this->disco->driver == 'sftp'){
    
            $disk = Storage::build([
                'driver' => $this->disco->driver,
                'host' => $this->disco->url,
                'username' => $this->disco->nombre,
                'password' => Crypt::decryptString($this->disco->clave),
                'port' => $this->disco->puerto,
                'root' => '',
                'timeout' => $this->disco->tiempo,
            ]);
    
        }elseif( $this->disco->driver == 's3'){
    
            $disk = Storage::build([
                'driver' => $this->disco->driver,
                'key' => $this->disco->key,
                'secret' => Crypt::decryptString($this->disco->clave),
                'region' => $this->disco->region,
                'bucket' => $this->disco->nombre,
                'url' => $this->disco->url,
                'options' => ['ACL' => 'private']
            ]);
    
        }

        return $disk;

    }

}