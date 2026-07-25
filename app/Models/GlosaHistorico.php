<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class GlosaHistorico extends Model
{
    use HasFactory;

    protected $table = 'glosa_historicos';

    protected $fillable = [
        'glosa',
        'accion',
        'rut',
        'dv',
        'poliza',
        'contrato',
        'agrupa',
        'cobro_ids',
        'cobro_agrupa',
        'deriva',
        'deriva_user_id',
        'cartola_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('glosa_historicos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function cartola(){
        return $this->hasOne(Cartola::class, "id", "cartola_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public static function createGlosaHistorico(array $matriz)
    {
        $user = Auth::user();

        $glosa = $matriz['glosa'];
        $procesar = ( !isset($matriz['accion']) ) ? 'procesar' : $matriz['accion'];
        $rut = ( !isset($matriz['rut']) ) ? NULL : $matriz['rut'];
        $dv = ( !isset($matriz['dv']) ) ? NULL : $matriz['dv'];
        $poliza = ( !isset($matriz['poliza']) ) ? NULL : $matriz['poliza'];
        $contrato = ( !isset($matriz['contrato']) ) ? NULL : $matriz['contrato'];
        $agrupa = ( !isset($matriz['agrupa']) ) ? NULL : $matriz['agrupa'];
        $cobro_ids = ( !isset($matriz['cobro_ids']) ) ? NULL : $matriz['cobro_ids'];
        $cobro_agrupa = ( !isset($matriz['cobro_agrupa']) ) ? NULL : $matriz['cobro_agrupa'];
        $deriva = ( !isset($matriz['deriva']) ) ? NULL : $matriz['deriva'];
        $deriva_user_id = ( !isset($matriz['deriva_user_id']) ) ? NULL : $matriz['deriva_user_id'];
        $cartola_id = ( !isset($matriz['cartola_id']) ) ? NULL : $matriz['cartola_id'];
        $user_id = ( !isset($matriz['user_id']) ) ? $user->id : $matriz['user_id'];
        $empresa_id = ( !isset($matriz['empresa_id']) ) ? $user->empresa_id : $matriz['empresa_id'];

        $glosa1 = GlosaHistorico::create([
            'glosa' => $glosa,
            'accion' => $procesar,
            'rut' => $rut, 
            'dv' => $dv,  
            'poliza' => $poliza, 
            'contrato' => $contrato, 
            'agrupa' => $agrupa, 
            'cobro_ids' => $cobro_ids, 
            'cobro_agrupa' => $cobro_agrupa, 
            'deriva' => $deriva, 
            'deriva_user_id' => $deriva_user_id, 
            'cartola_id' => $cartola_id, 
            'user_id' => $user_id, 
            'empresa_id' => $empresa_id, 
            'created_at' => now(), 
            'updated_at' => now(), 
        ]);

        return $glosa1->id;

    }

    public static function updateGlosaHistorico(array $matriz)
    {
        $user = Auth::user();

        $id = $matriz['id'];
        $procesar = ( !isset($matriz['accion']) ) ? 'procesar' : $matriz['accion'];
        $rut = ( !isset($matriz['rut']) ) ? NULL : $matriz['rut'];
        $dv = ( !isset($matriz['dv']) ) ? NULL : $matriz['dv'];
        $poliza = ( !isset($matriz['poliza']) ) ? NULL : $matriz['poliza'];
        $contrato = ( !isset($matriz['contrato']) ) ? NULL : $matriz['contrato'];
        $agrupa = ( !isset($matriz['agrupa']) ) ? NULL : $matriz['agrupa'];
        $cobro_ids = ( !isset($matriz['cobro_ids']) ) ? NULL : $matriz['cobro_ids'];
        $cobro_agrupa = ( !isset($matriz['cobro_agrupa']) ) ? NULL : $matriz['cobro_agrupa'];
        $deriva = ( !isset($matriz['deriva']) ) ? NULL : $matriz['deriva'];
        $deriva_user_id = ( !isset($matriz['deriva_user_id']) ) ? NULL : $matriz['deriva_user_id'];
        $cartola_id = ( !isset($matriz['cartola_id']) ) ? NULL : $matriz['cartola_id'];
        $user_id = ( !isset($matriz['user_id']) ) ? $user->id : $matriz['user_id'];
        $empresa_id = ( !isset($matriz['empresa_id']) ) ? $user->empresa_id : $matriz['empresa_id'];

        GlosaHistorico::where("id", $id)->update([
            'accion' => $procesar,
            'rut' => $rut, 
            'dv' => $dv,  
            'poliza' => $poliza, 
            'contrato' => $contrato, 
            'agrupa' => $agrupa, 
            'cobro_ids' => $cobro_ids, 
            'cobro_agrupa' => $cobro_agrupa, 
            'deriva' => $deriva, 
            'deriva_user_id' => $deriva_user_id, 
            'updated_at' => now(), 
        ]);

        return $id;

    }
}
