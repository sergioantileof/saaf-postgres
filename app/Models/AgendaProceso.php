<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaProceso extends Model
{
    use HasFactory;

    protected $fillable = [
        'proceso',
        'accion',
        'empresa_id',
        'cobro_id',
        'subnomina_id',
        'fecha',
        'hora',
        'archivo',
        'periodo',
        'fecha_entrega',
        'parametro1',
        'parametro2',
        'parametro3',
        'user_asigna_id',
        'observacion',
        'matriz',
        'salida',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function subnomina(){
        return $this->hasOne(Subnomina::class, "id", "subnomina_id");
    }

    public function agenda_detalles(){
        return $this->hasMany(AgendaProcesoDetalle::class, "agenda_id", "id");
    }

    public static function createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId = NULL, $Parametro1 = NULL, $Parametro2 = NULL, $Parametro3 = NULL, $observacion = NULL, $Matriz = NULL, $Accion = 'ejecutar', $Hora = NULL, $Estado = 1, $Salida = NULL)
    {
        $Matriz = (!empty($Matriz)) ? json_encode($Matriz) : NULL;

            $agenda = AgendaProceso::create([
                    'proceso' => $Proceso,
                    'accion' => $Accion,
                    'empresa_id' => $EmpresaId,
                    'cobro_id' => $CobroId,
                    'subnomina_id' => $SubnominaId,
                    'fecha' => $Fecha,
                    'hora' => $Hora,
                    'archivo' => $Archivo,
                    'periodo' => $Periodo,
                    'fecha_entrega' => $FechaEntrega,
                    'parametro1' => $Parametro1,
                    'parametro2' => $Parametro2,
                    'parametro3' => $Parametro3,
                    'user_asigna_id' => $UserAsignaId,
                    'observacion' => $observacion,
                    'matriz' => $Matriz,
                    'salida' => $Salida,
                    'estado_id' => $Estado,
                    'user_id' => $UserId,
                    'created_at' => now(),
                    'updated_at' =>  now()
                ]);
                
        return $agenda;
    }

    public static function updateAgenda($Id, $EstadoId, $Msj = NULL, $Titulo = 'no definido', $Categoria = 'no definido')
    {
        $est = 0;
        $ejec = AgendaProceso::where('id', $Id)->update(['estado_id' => $EstadoId, 'observacion' => $Msj, 'updated_at' =>  now()]);
        if( $ejec )
        {
            AgendaProcesoDetalle::create([
                'agenda_id' => $Id,
                'estado_id' => $EstadoId,
                'titulo' => $Titulo,
                'mensaje' => $Msj,
                'categoria' => $Categoria,
                'created_at' => NOW(),
                'updated_at' => NOW(),
            ]);
            $est = true;
        }
        return $est;
    }

    public static function verificaAgendamiento($Proceso, $CobroId, $Estados)
    {
        $existeAgenda =  AgendaProceso::where("proceso", "=", $Proceso)->where("cobro_id", "=", $CobroId)->whereIn("estado_id", $Estados)->count();
        $respuesta = ($existeAgenda === 0 ) ? true : false; 
        return $respuesta;
    } 

}