<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlodeskLlamada extends Model
{
    use HasFactory;
    
    protected $table = 'alodesk_llamadas';

    public $timestamps = false;

    protected $fillable = [
        'type',
        'kind',
        'uniqueid',
        'timestamp',
        'calldate',
        'queue',
        'cs_agent',
        'pending',
        'descr',
        'callerId',
        'callerName',
        'organizacion',
        'count',
        'status',
        'originalPosition',
        'position',
        'clasification',
        'holdtime',
        'callduration',
        'record',
        'recordingfile',
        'agent',
        'id_usuario',
        'id_leads',
        'leadStatus',
        'leadOwner',
        'leadId',
        'hasData',
        'estado',
        'auditada',
        'auditada_fecha'
    ];

    public static function createAloDeskLlamada(array $matrizDatos)
    {
        $llamada = NULL;
        $idLlamada = $matrizDatos['uniqueid'];
        $existeLlamada = AlodeskLlamada::where('uniqueid', '=', $idLlamada)->count();

        if($existeLlamada == 0)
        {
            $llamada = AlodeskLlamada::create($matrizDatos);
        }
               
        return $llamada;
    }

}
