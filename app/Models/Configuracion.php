<?php

namespace App\Models;

use App\Class\TipoDato;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'configuraciones';

    protected $fillable = [
        'tipo_dato',
        'grupo',
        'subgrupo',
        'atributo',
        'valor',
    ];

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

}