<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cobro extends Model
{
    use HasFactory;

    protected $table = 'cobros';

    protected $fillable = [
        'uuid',
        'titulo',
        'desde',
        'hasta',
        'importar',
        'importar_formato',
        'importar_delimitador',
        'categoria',
        'respuesta',
        'respuesta_formato',
        'respuesta_delimitador',
        'disco_archivo',
        'disco_ruta',
        'disco_key',
        'disco_clave',
        'disco_nombre',
        'disco_region',
        'disco_url',
        'agrupa',
        'reintento',
        'agrupa_por',
        'panel',
        'email_empresa',
        'email_cliente',
        'email_intermediario',
        'actualiza_cartera',
        'plazo_sla',
        'plazo_vencimiento',
        'tipo_documento',
        'recauda',
        'imagenes',
        'imagenes_ruta',
        'empresa_id',
        'estado_id',
        'created_at',
        'updated_at',
        'user_id',
    ];

    //uno a uno
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function cobro_comprobante(){
        return $this->hasOne(CobroComprobante::class, "id", "cobro_id");
    }

    //Relación uno a muchos
    public function cobroLogicas(){
        return $this->hasMany(CobroLogica::class);
    }

    public function deudas(){
        return $this->hasMany(Deuda::class);
    }

    public function columnas_nominas(){
        return $this->hasMany(ColumnaNomina::class, "cobro_id", "id");
    }

    public function cobro()
    {
        return $this->morphOne(App::class, 'appsable');
    }

    public function nomina()
    {
        return $this->morphOne(ProcesoUser::class, 'procesousersable');
    } 

    public function parametro()
    {
        return $this->hasOne(CobrosParametro::class, "cobro_id", "id");
    }

    protected static function booted()
    {
        $user = Auth::user();
        static::addGlobalScope('filtroNominas', function($query) use ($user){
            if(!empty($user) && $user->tipo_persona_id != 1)
            {
                $userNominas = $user->nominas;
                if(!empty($userNominas))
                {
                    $nominasFiltro = [];
                    foreach ($userNominas as $userNomina) {
                        $nominasFiltro[] = $userNomina->cobro_id;
                    }
                    $query->whereIn('cobros.id', $nominasFiltro);
                }
            }
        });

        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            $userId = Auth::user()->id;

            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cobros.empresa_id', '=', $empresaId);
            });
            static::creating(function (Model $model) use($empresaId, $userId) {
                $model->empresa_id = $empresaId;
                $model->user_id = $userId;
            });
        }
    }
}
