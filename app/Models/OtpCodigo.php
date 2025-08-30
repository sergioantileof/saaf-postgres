<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class OtpCodigo extends Model
{
    protected $fillable = [
        'codigo',
        'canal',
        'valor',
        'fecha_inicio',
        'fecha_expiracion',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_expiracion' => 'datetime',
        ];
    }

    protected function canal(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => strtoupper($value),
            set: fn(string $value) => strtolower($value),
        );
    }

    protected function valores(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes) => [
                $attributes['codigo'],
                $attributes['valor'],
            ]
        );
    }

    protected function concatenado(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes) => $attributes['codigo'] .'-'. $attributes['valor']
        );
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public static function createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion)
    {
        $insert['codigo'] = $codigo;
        $insert['canal'] = $canal;
        $insert['valor'] = $valor;
        $insert['fecha_inicio'] = $fechaInicio;
        $insert['fecha_expiracion'] = $fechaExpiracion;
        $insert['estado_id'] = 1;//1 = activo ; 2 = inactivo ; 28 = validado 
        $insert['created_at'] = NOW();
        $insert['updated_at'] = NOW();
        $otp = OtpCodigo::create($insert);
        return $otp;
    }


    public static function validaOtpCodigo($codigo, $email, $estadoId)
    {
        
        $update['estado_id'] = $estadoId;//1 = activo ; 2 = inactivo ; 28 = validado 
        $update['updated_at'] = NOW();
        $otp = OtpCodigo::where("codigo", "=", $codigo)->where("valor", "=", $email)->update($update);
        return $otp;
    }

}
