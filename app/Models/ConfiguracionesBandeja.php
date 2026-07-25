<?php

namespace App\Models;

use App\Class\TipoDato;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ConfiguracionesBandeja extends Model
{

    protected $table = 'configuraciones_bandejas';

    public $timestamps = false;

    protected $fillable = [
        'grupo',
        'subgrupo',
        'tipo_dato',
        'titulo',
        'atributo',
        'valor',
        'valor_posible',
        'bandeja_id',
        'nomina_id',
        'empresa_id',
    ];
 
    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('configuraciones_bandejas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function bandeja()
    {
        return $this->hasOne(EmailBandeja::class, "id", "bandeja_id");
    }

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "nomina_id");
    }
    
    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function createConfiguracionBandeja($grupo, $subgrupo, $tipo_dato, $titulo, $atributo, $valor, $valor_posible, $bandejaId, $nominaId)
    {

        $config = ConfiguracionesGlobal::create([
            'grupo' => $grupo,
            'subgrupo' => $subgrupo,
            'tipo_dato' => $tipo_dato,
            'titulo' => $titulo,
            'atributo' => $atributo,
            'valor' => $valor,
            'valor_posible' => $valor_posible,
            'bandeja_id' => $bandejaId,
            'nomina_id' => $nominaId,
        ]);

        return $config;

    }

    public static function getAllConfiguraciones()
    {
        $matrizConfiguraciones = [];

            $configuracionesGlobales = ConfiguracionesBandeja::orderBy("bandeja_id", "asc")->orderBy("grupo", "asc")->orderBy("subgrupo", "asc")->orderBy("id", "asc")->get();

            foreach($configuracionesGlobales as $configuracion)
            {
                $bandejaId = $configuracion->bandeja_id;
                $atributo = $configuracion->atributo;
                $valor = $configuracion->valor;
                $titulo = $configuracion->titulo;
                $tipoDato = $configuracion->tipo_dato;
                $matrizConfiguraciones[$bandejaId][$atributo]["titulo"] = $titulo;
                $matrizConfiguraciones[$bandejaId][$atributo]["tipoDato"] = $tipoDato;
                $matrizConfiguraciones[$bandejaId][$atributo]["valor"] = TipoDato::getDatoTipado($valor, $tipoDato);
            }

        return $matrizConfiguraciones;
    }
    
    public static function getConfiguraciones(int $bandejaId)
    {
        $matrizConfiguraciones = [];

        if( !empty($bandejaId) )
        {
            $configuracionesGlobales = ConfiguracionesBandeja::where("bandeja_id", "=", $bandejaId)->orderBy("grupo", "asc")->orderBy("subgrupo", "asc")->orderBy("id", "asc")->get();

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

    public static function getConfiguracionAtributo(int $bandejaId, string $atributo) 
    {
        $matrizConfiguraciones = [];

        if( !empty($atributo) )
        {
            $configuracion = ConfiguracionesBandeja::where("bandeja_id", "=", $bandejaId)->where("atributo", "=", $atributo)->orderBy("grupo", "asc")->orderBy("subgrupo", "asc")->orderBy("id", "asc")->first();
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $matrizConfiguraciones = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        return $matrizConfiguraciones;
    }       

}
