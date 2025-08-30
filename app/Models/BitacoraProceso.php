<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BitacoraProceso extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria',
        'fecha',
        'glosa',
        'parametro1',
        'parametro2',
        'parametro3',
        'parametro4',
        'texto',
        'modulo',
        'user_id',
        'cobro_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];

    public static function createBitacoraProceso(array $matrizBitacora)
    {

        $user_id = ( !isset(Auth::user()->id) ) ? 1 : Auth::user()->id;
        $empresa_id = ( !isset(Auth::user()->empresa_id) ) ? 1 : Auth::user()->empresa_id;

        $bitacora = BitacoraProceso::create([
                'categoria' => $matrizBitacora['categoria'],
                'fecha' => $matrizBitacora['fecha'],
                'glosa' => $matrizBitacora['glosa'],
                'parametro1' => $matrizBitacora['parametro1'],
                'parametro2' => $matrizBitacora['parametro2'],
                'parametro3' => $matrizBitacora['parametro3'],
                'parametro4' => $matrizBitacora['parametro4'],
                'texto' => $matrizBitacora['texto'],
                'modulo' => $matrizBitacora['modulo'],
                'cobro_id' => $matrizBitacora['cobro_id'],
                'user_id' => $user_id,
                'empresa_id' => $empresa_id,
                'created_at' => now(),
                'updated_at' => now()
        ]);

        return $bitacora->id;

    }
}
