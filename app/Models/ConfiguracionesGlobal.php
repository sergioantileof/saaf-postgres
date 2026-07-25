<?php

namespace App\Models;

use App\Class\TipoDato;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ConfiguracionesGlobal extends Model
{

    protected $table = 'configuraciones_globales'; 

    public $timestamps = false;

    protected $fillable = [
        'grupo',
        'subgrupo',
        'tipo_dato',
        'titulo',
        'atributo',
        'valor',
        'valor_posible',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('configuraciones_globales.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function createConfiguracionGlobal($grupo, $subgrupo, $tipo_dato, $titulo, $atributo, $valor, $valor_posible)
    {

        $config = ConfiguracionesGlobal::create([
            'grupo' => $grupo,
            'subgrupo' => $subgrupo,
            'tipo_dato' => $tipo_dato,
            'titulo' => $titulo,
            'atributo' => $atributo,
            'valor' => $valor,
            'valor_posible' => $valor_posible,
        ]);

        return $config;

    }

    public static function getConfiguraciones(string $grupo, string $subgrupo = NULL)
    {
        $matrizConfiguraciones = [];

        if( !empty($grupo) )
        {
            $configuracionesGlobales = ConfiguracionesGlobal::where("grupo", "=", $grupo)
                                        ->when(!empty($subgrupo), fn($query) => 
                                            $query->where("subgrupo", "=", $subgrupo)
                                        )
                                        ->orderBy("grupo", "asc")
                                        ->orderBy("subgrupo", "asc")
                                        ->orderBy("id", "asc")
                                        ->get();

            foreach($configuracionesGlobales as $configuracion)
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

    public static function getConfiguracionAtributo(string $atributo)
    {
        $matrizConfiguraciones = [];

        if( !empty($atributo) )
        {
            $configuracion = ConfiguracionesGlobal::where("atributo", "=", $atributo)->first();
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $matrizConfiguraciones = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        return $matrizConfiguraciones;
    }       

}
