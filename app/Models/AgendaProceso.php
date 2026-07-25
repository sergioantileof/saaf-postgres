<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AgendaProceso extends Model
{
    use HasFactory;

    protected $table = 'agenda_procesos';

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
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('agenda_procesos.empresa_id', '=', $empresaId);
            });
        }
    }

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

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }
        
    public function agenda_detalles(){
        return $this->hasMany(AgendaProcesoDetalle::class, "agenda_id", "id");
    }

    public static function createAgenda(string $Proceso, int $UserId, int $EmpresaId, int $CobroId, int|null $SubnominaId, string|null $Fecha, string|null $Archivo, string|null $Periodo, string|null $FechaEntrega, int|null $UserAsignaId = NULL, string|null $Parametro1 = NULL, string|null $Parametro2 = NULL, string|null $Parametro3 = NULL, string|null $observacion = NULL, array|null $Matriz = NULL, string $Accion = 'ejecutar', string|null $Hora = NULL, int $Estado = 1, string|null $Salida = NULL)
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

    public static function updateAgenda(int $Id, int $EstadoId, string|null $Msj = NULL, string $Titulo = 'no definido', string $Categoria = 'no definido')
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

    public static function verificaAgendamiento(string $Proceso, int $CobroId, array $Estados)
    {
        $existeAgenda =  AgendaProceso::where("proceso", "=", $Proceso)->where("cobro_id", "=", $CobroId)->whereIn("estado_id", $Estados)->count();
        $respuesta = ($existeAgenda === 0 ) ? true : false; 
        return $respuesta;
    } 

    public static function getEmailUserAgendaId(int $AgendaId)
    {
        $resp = [];
        $agenda =  AgendaProceso::with(['user'])->where("id", "=", $AgendaId)->first();
        $resp["email"] = $agenda->user->email;
        $resp["nombre"] = ucwords($agenda->user->name . ' ' . $agenda->user->lastname);
        $resp["id"] = $agenda->user->id;
        $resp["empresa_id"] = $agenda->user->empresa_id;
        return $resp;
    }     
}