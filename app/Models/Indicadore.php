<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicadore extends Model
{
    use HasFactory;

    protected $table = 'indicadores';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'fecha',
        'valor',
    ];
    
    protected function casts(): array
    {
        return [
                'fecha' => 'datetime'
            ];
    } 

    public static function createIndicador(string $codigo, string $fecha, float $valor)
    {
        $estado = false;
        $existeEmail = Indicadore::where("codigo", "=", $codigo)->where("fecha", "=", $fecha)->first();

            if( empty($existeEmail) )
            {
                Indicadore::create(['codigo' => $codigo, 'fecha' => $fecha, 'valor' => $valor]);
                $estado = true;
            }

        return $estado;
    }
}
