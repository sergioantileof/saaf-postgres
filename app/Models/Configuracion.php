<?php

namespace App\Models;

use App\Class\TipoDato;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Configuracion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'configuraciones';

    protected $fillable = [
        'grupo',
        'subgrupo',
        'tipo_dato',
        'titulo',
        'atributo',
        'valor',
        'proceso_id',
        'cobro_id',
        'nomina_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('configuraciones.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function proceso()
    {
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }
    
    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public static function getConfiguraciones(int|null $nominaId, array|null $procesoId)
    {
        $matrizConfiguraciones = [];

        if(!empty($nominaId) && !empty($procesoId))
        {
            $configuraciones = Configuracion::where("cobro_id", "=", $nominaId)->whereIn("proceso_id", $procesoId)
                                            ->orderBy("grupo", "asc")->orderBy("subgrupo", "asc")->orderBy("proceso_id", "asc")->orderBy("id", "asc")
                                            ->get();

            foreach($configuraciones as $configuracion)
            {
                $atributo = $configuracion->atributo;
                $valor = $configuracion->valor;
                $titulo = $configuracion->titulo;
                $tipoDato = $configuracion->tipo_dato;
                $matrizConfiguraciones[$atributo]["titulo"] = $titulo;
                $matrizConfiguraciones[$atributo]["tipoDato"] = $tipoDato;
                $matrizConfiguraciones[$atributo]["valor"] = TipoDato::getDatoTipado($valor, $tipoDato);
            }
        }

        return $matrizConfiguraciones;
    }

    public static function getConfiguracionAtributo(int|null $nominaId, array|null $procesoId, string $atributo)
    {
        $matrizConfiguraciones = [];

        if(!empty($nominaId) && !empty($procesoId) && !empty($atributo))
        {
            $configuracion = Configuracion::where("cobro_id", "=", $nominaId)->whereIn("proceso_id", $procesoId)->where("atributo", "=", $atributo)
                                            ->orderBy("grupo", "asc")->orderBy("subgrupo", "asc")->orderBy("proceso_id", "asc")->orderBy("id", "asc")
                                            ->first();
            
            if(!empty($configuracion))
            {
                $valor = $configuracion->valor;
                $tipoDato = $configuracion->tipo_dato;
                $matrizConfiguraciones = TipoDato::getDatoTipado($valor, $tipoDato);

            }else{
                $matrizConfiguraciones = NULL;
            }
        
        }elseif(empty($nominaId) && !empty($procesoId) && !empty($atributo))
        {
            $configuracion = Configuracion::whereIn("proceso_id", $procesoId)->where("atributo", "=", $atributo)
                                            ->orderBy("grupo", "asc")->orderBy("subgrupo", "asc")->orderBy("proceso_id", "asc")->orderBy("id", "asc")
                                            ->first();
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $matrizConfiguraciones = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        return $matrizConfiguraciones;
    }    

}
