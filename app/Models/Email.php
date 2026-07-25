<?php

namespace App\Models;

use App\Helpers\Fechas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Email extends Model
{
    use HasFactory;

    protected $table = 'emails';

    protected $fillable = [
        'origen',
        'email',
        'email_bandeja_id',
        'mensaje_id',	
        'asunto',
        'to',
        'to_usuario',
        'to_host',
        'from',
        'from_usuario',
        'from_host',
        'cuerpo',
        'fecha',
        'uid',
        'msgn',
        'size',
        'leido',
        'respondido',
        'respondido_fecha',
        'respondido_mensaje_id',
        'respondido_cuerpo',	
        'adjuntos',
        'sla',
        'sla_estado',
        'parametro_1',
        'parametro_2',
        'parametro_3',
        'parametro_4',
        'parametro_5',
        'parametro_6',
        'parametro_7',
        'parametro_8',
        'tipo',
        'solicitudes',
        'links',
        'proveedor',
        'estado_id',
        'empresa_id',
        'user_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];


    protected function casts(): array
    {
        return [
                'fecha' => 'datetime',
                'respondido_fecha' => 'datetime',
            ];
    } 

    protected static function booted()
    {
        $user = Auth::user();
        static::addGlobalScope('filtroUsers', function($query) use ($user){
            if(!empty($user))
            {
                $userBandejas = $user->bandejas;
                if(!empty($userBandejas))
                {
                    $bandejaFiltros = [];
                    foreach ($userBandejas as $userBandeja) {
                        $bandejaFiltros[] = $userBandeja->bandeja_id;
                    }
                    $query->whereIn('emails.email_bandeja_id', $bandejaFiltros);
                }
            }
        });

        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $columnas = array_column($builder->getQuery()->wheres, 'column');
                if(!in_array("emails.empresa_id", $columnas))
                {
                    $builder->where('emails.empresa_id', '=', $empresaId);
                }
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }        
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    

    public function bandeja(){
        return $this->hasOne(EmailBandeja::class, "id", "email_bandeja_id");
    }

    public function subcategoria(){
        return $this->hasOne(RequerimientoSubcategoria::class, "id", "requerimiento_subcategoria_id");
    }

    //Relación uno a muchos
    public function archivos(){
        return $this->hasMany(EmailArchivo::class, "email_id", "id");
    }

    public function archivosPdfs(){
        return $this->hasMany(EmailArchivo::class, "email_id", "id")->where("email_archivos.extension", "=", "pdf");
    }
        
    //Relación uno a muchos
    public function mails(){
        return $this->hasMany(EmailMail::class, "id", "email_id");
    }

    public static function createRespuesta($email, $bandejaId, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $estadoId, $respuesta_a, $Msgn, $idSubcategoria = NULL)
    {
        $origen = 'plataforma';
        $user_id = Auth::user()->id;
        
        $nuevoEmail = Email::create([
            'origen' => $origen,
            'email' => $email,
            'email_bandeja_id' => $bandejaId,
            'mensaje_id' => $mensajeId,
            'asunto' => $asunto,
            'cuerpo' => $cuerpo,
            'fecha' => $fecha,
            'uid' => $uid,
            'msgn' => $Msgn,
            'size' => $size,
            'leido' => $leido,
            'respondido_mensaje_id' => $respuesta_a,
            'estado_id' => $estadoId,
            'requerimiento_subcategoria_id' => $idSubcategoria,
            'user_id' => $user_id,
            'empresa_id' => $empresaId,
            'cobro_id' => $cobroId,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        $nuevoId = $nuevoEmail->id;

        return $nuevoId;
    }

    public static function createEmailHeader($email, $bandejaId, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $userId, $Msgn, $estadoId = 4, $solicitudes = 1, $links = '0', $tipo = 'email', $origen = 'email')
    {
        $nuevoId = 0;
        $existeEmail = Email::where("emails.mensaje_id", "=", $mensajeId)->where("emails.email_bandeja_id", "=", $bandejaId)->first();

            if( empty($existeEmail) )
            {
                $nuevoEmail = Email::create([
                    'origen' => $origen,
                    'email' => $email,
                    'email_bandeja_id' => $bandejaId,
                    'mensaje_id' => $mensajeId,
                    'asunto' => $asunto,
                    'cuerpo' => $cuerpo,
                    'fecha' => $fecha,
                    'uid' => $uid,
                    'msgn' => $Msgn,
                    'size' => $size,
                    'leido' => $leido,
                    'solicitudes' => $solicitudes,
                    'links' => $links,
                    'tipo' => $tipo,
                    'empresa_id' => $empresaId,
                    'user_id' => $userId,
                    'cobro_id' => $cobroId,
                    'estado_id' => $estadoId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $nuevoId = $nuevoEmail->id;

            }elseif( !empty($existeEmail) ){

                $nuevoId = $existeEmail->id;

            }

        return $nuevoId;
    }

    public static function updateEmailHeader($sla_tipo, $sla_valor, $respuesta_a, $mensajeId, $cuerpo, $fecha, $feriados, $estadoId)
    {
        $nuevoId = 0;

        $emailVerificacion = Email::where("emails.mensaje_id", "=", $respuesta_a)->whereNull("emails.respondido_fecha")->first();

        if( !empty($emailVerificacion) )
        {

            $fecha_fin = $fecha;
            if($sla_tipo == 'días')
            {
                $sla = Fechas::getDiasHabiles($emailVerificacion->fecha, $fecha_fin, $feriados);
            }elseif($sla_tipo == 'horas'){
                $sla = Fechas::getHorasHabiles($emailVerificacion->fecha, $fecha_fin, $feriados);
            }
            $sla_estado = ($sla <= $sla_valor) ? 'cumple' : 'no cumple';
            
            Email::where("emails.id", $emailVerificacion->id)->update([
                'leido' => 1,
                'respondido' => 1,
                'respondido_fecha' => $fecha_fin,
                'respondido_mensaje_id' => $mensajeId,
                'respondido_cuerpo' => $cuerpo,
                'sla' => $sla,
                'sla_estado' => $sla_estado,
                'estado_id' => $estadoId,
                'updated_at' => now(),
            ]);
        }

        return $nuevoId;
    }

    public static function updateEmailHeaderIdEmail($idEmail, $sla_tipo, $sla_valor, $mensajeId, $cuerpo, $fecha, $feriados, $estadoId)
    {
        $nuevoId = 0;

        $emailVerificacion = Email::where("emails.id", "=", $idEmail)->whereNull("emails.respondido_fecha")->first();

        if( !empty($emailVerificacion) )
        {

            $fecha_fin = $fecha;
            if($sla_tipo == 'días')
            {
                $sla = Fechas::getDiasHabiles($emailVerificacion->fecha, $fecha_fin, $feriados);
            }elseif($sla_tipo == 'horas'){
                $sla = Fechas::getHorasHabiles($emailVerificacion->fecha, $fecha_fin, $feriados);
            }
            $sla_estado = ($sla <= $sla_valor) ? 'cumple' : 'no cumple';
            
            Email::where("emails.id", $emailVerificacion->id)->update([
                'leido' => 1,
                'respondido' => 1,
                'respondido_fecha' => $fecha_fin,
                'respondido_mensaje_id' => $mensajeId,
                'respondido_cuerpo' => $cuerpo,
                'sla' => $sla,
                'sla_estado' => $sla_estado,
                'estado_id' => $estadoId,
                'updated_at' => now(),
            ]);
        }

        return $nuevoId;
    }

    public static function updateEstado($estadoId, $idEmail)
    {
        if($estadoId == 21 || $estadoId == 20)
        {
            $emailVerificacion = Email::where("emails.id", "=", $idEmail)->first();

            if( !empty($emailVerificacion) )
            {
                $feriados = Fechas::getFeriados();
                $fecha_fin = now();

                if($emailVerificacion->subcategoria->sla_tipo == 'días'){
                
                    $sla = Fechas::getDiasHabiles($emailVerificacion->fecha, $fecha_fin, $feriados);
                
                }elseif($emailVerificacion->subcategoria->sla_tipo == 'horas'){

                    $sla = Fechas::getHorasHabiles($emailVerificacion->fecha, $fecha_fin, $feriados);
                
                }
                $sla = ($sla <= 0) ? 0 : $sla;
                $sla_estado = ($sla <= $emailVerificacion->subcategoria->sla_valor) ? 'cumple' : 'no cumple';

                Email::where("emails.id", $idEmail)->update(['sla' => $sla, 'sla_estado' => $sla_estado, 'estado_id' => $estadoId, 'updated_at' => now()]);
            }

        }else{

            Email::where("emails.id", $idEmail)->update(['sla' => 0, 'sla_estado' => "cumple", 'estado_id' => $estadoId, 'updated_at' => now()]);
        
        }

        return true;
    }

    public static function updateSubcategoria($subcategoriaId, $idEmail)
    {
        Email::where("emails.id", $idEmail)->update(['requerimiento_subcategoria_id' => $subcategoriaId]);
        return true;
    }

    public static function updateParametros(array $parametros, $idEmail)
    {
        Email::where("emails.id", $idEmail)->update($parametros);
        return true;
    }

}
