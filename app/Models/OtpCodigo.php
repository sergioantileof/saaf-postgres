<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class OtpCodigo extends Model
{

    use HasFactory;

    protected $table = 'otp_codigos';

    protected $fillable = [
        'codigo',
        'canal',
        'valor',
        'fecha_inicio',
        'fecha_expiracion',
        'estado_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('otp_codigos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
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

    public static function createOtpCodigo(int $codigo, string $canal, string $valor, string $fechaInicio, string $fechaExpiracion, int $empresaId)
    {
        $insert['codigo'] = $codigo;
        $insert['canal'] = $canal;
        $insert['valor'] = $valor;
        $insert['fecha_inicio'] = $fechaInicio;
        $insert['fecha_expiracion'] = $fechaExpiracion;
        $insert['estado_id'] = 1;//1 = activo ; 2 = inactivo ; 28 = validado 
        $insert['created_at'] = NOW();
        $insert['updated_at'] = NOW();
        $insert['empresa_id'] = $empresaId;
        $otp = OtpCodigo::create($insert);
        return $otp;
    }


    public static function validaOtpCodigo(int $codigo, string $email, int $estadoId)
    {
        
        $update['estado_id'] = $estadoId;//1 = activo ; 2 = inactivo ; 28 = validado 
        $update['updated_at'] = NOW();
        $otp = OtpCodigo::where("codigo", "=", $codigo)->where("valor", "=", $email)->update($update);
        return $otp;
    }

}
