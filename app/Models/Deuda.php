<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Deuda extends Model
{
    use HasFactory;

    protected $table = 'deudas';

    protected $fillable = 
    [
        'key',
        'poliza',
        'grupo',
        'rut',
        'dv',
        'razon_social',
        'holding',
        'afavorde',
        'identificador',
        'banco_debitador',
        'cuenta',
        'banco_convenio',
        'fecha_cargo',
        'fecha_respuesta',
        'codigo_respuesta_1',
        'codigo_respuesta_2',
        'periodo',
        'tipo_documento',
        'folio_documento',
        'numero_documento',
        'fecha_emision',
        'rut_2',
        'dv_2',
        'nombres',
        'apellidos_1',
        'apellidos_2',
        'rut_3',
        'dv_3',
        'nombres_3',
        'apellidos_p_3',
        'apellidos_m_3',
        'neto',
        'exento',
        'afecto',
        'iva',
        'total',
        'abono',
        'tipo_cobro',
        'tipo_cobranza',
        'ejecutiva',
        'intermediario_rut',
        'intermediario_dv',
        'intermediario',
        'tramo',
        'facturado',
        'vigente',
        'personas',
        'observacion',
        'agrupador_1',
        'agrupador_2',
        'agrupador_3',
        'disponible_1',
        'disponible_2',
        'disponible_3',
        'disponible_4',
        'disponible_5',
        'disponible_6',
        'disponible_7',
        'contactos',
        'telefono',
        'email',
        'fecha_1',
        'fecha_2',
        'fecha_3',
        'fecha_4',
        'numero_1',
        'numero_2',
        'numero_3',
        'numero_4',
        'decimal_1',
        'decimal_2',
        'decimal_3',
        'decimal_4',
        'decimal_5',
        'decimal_6',
        'decimal_7',
        'sla',
        'sla_estado',
        'fecha_cierre',
        'imagen_1',
        'imagen_2',
        'imagen_3',
        'imagen_4',
        'rut_colaborador',
        'dv_colaborador',
        'rut_supervisor',
        'dv_supervisor',
        'estado',
        'motivo',
        'relacion',
        'tipo_persona',
        'categoria',
        'peso',
        'estatura',
        'digitacion',
        'codigo_agrupa',
        'fecha_recepcion',
        'requerimiento_id',
        'template_id',
        'estado_id',
        'user_id',
        'subnomina_id',
        'cobro_id',
        'empresa_id',
        'cliente_id',
        'created_at',
        'updated_at',
        'medio_pago_id'
    ];

    protected static function booted()
    {
        $user = Auth::user();
        static::addGlobalScope('filtroUsuario', function($query) use ($user){
            if(!empty($user))
            {
                $userId = $user->id;
                $userRequiereFiltro = $user->requiere_filtro;
                $user = User::find($userId);
                $acceso = $user->acceso;
                $codigos = UserCodigo::where('user_id', '=', $userId)->where('estado_id', '=', 1)->get();//$user->codigos;

                if($userRequiereFiltro == 1)
                {
                    if(!empty($acceso->id))
                    {
                        $acodigoFiltro = [];
                        foreach ($codigos as $codigo) {
                            $acodigoFiltro[] = $codigo->codigo;
                        }
                        $query->whereIn('deudas.'.$acceso->tipo, $acodigoFiltro);
                    }
                }
            }
        });
        
        static::addGlobalScope('filtroNominas', function($query) use ($user){
            if(!empty($user))
            {
                $userNominas = $user->nominas;
                if(!empty($userNominas))
                {
                    $nominasFiltro = [];
                    foreach ($userNominas as $userNomina) {
                        $nominasFiltro[] = $userNomina->cobro_id;
                    }
                    $query->whereIn('deudas.cobro_id', $nominasFiltro);
                }
            }
        });

        if(!empty($user))
        {
            $empresaId = $user->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('deudas.empresa_id', '=', $empresaId);
            });
        }
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function subnomina()
    {
        return $this->hasOne(Subnomina::class, "id", "subnomina_id");
    }

    public function user()
    {
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function cliente()
    {
        return $this->hasOne(Cliente::class, "id", "cliente_id");
    }
    
    public function templateScript()
    {
        return $this->hasOne(Template::class, "id", "template_id")->where("tipo", "=", "llamado");
    }

    public function medioPago()
    {
        return $this->hasOne(MedioPago::class, "id", "medio_pago_id");
    }

    public function clienteRut()
    {
        return $this->hasOne(Cliente::class, "rut", "rut");
    }

    //Relación uno a muchos
    public function bitacoras()
    {
        return $this->hasMany(Bitacora::class);
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class);
    }

    public function alertas()
    {
        return $this->hasMany(BitacoraAlerta::class, "deuda_id", "id");
    }

    public function contactosemails()
    {
        return $this->hasMany(Contacto::class, 'cliente_id', 'cliente_id')->where('contactos.tipo', '=', 'email');
    }

    public function contactoscelular()
    {
        return $this->hasMany(Contacto::class, 'cliente_id', 'cliente_id')->where('contactos.tipo', '=', 'celular');
    }    

    public function contactoscelularnuevos()
    {
        return $this->hasMany(Contacto::class, 'cliente_id', 'cliente_id')->where('contactos.tipo', '=', 'celular')->where('contactos.nuevo', '=', '1');
    }    

    // uno a muchos intervo
    public function cobro()
    {
        return $this->belongsTo(Cobro::class);
    }

    public function estadoTitulo()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public static function updateEstadoDebito(array $datoDebito)
    {

        $est = Deuda::where('id', $datoDebito['debito_id'])
                    ->update([		
                        'estado_id' => $datoDebito['estado_id'],
                        'updated_at' => now()
        ]);

        return $est;

    }

    public static function updateDatos(int $Id, array $datoDebito)
    {

        $est = Deuda::where('id', $Id)->update($datoDebito);

        return $est;

    }

    public static function updateEstadoConciliacion($debito_id, $estado_id, $abono)
    {

        $est = Deuda::where('id', $debito_id)
                    ->update([		
                        'abono' => $abono,
                        'estado_id' => $estado_id,
                        'updated_at' => now()
        ]);

        return $est;

    }

    public static function updateClienteId($deudaId, $clienteId)
    {
        $est = Deuda::where('id', $deudaId)->update(['cliente_id' => $clienteId, 'updated_at' => now()]);
        return $est;
    }

    public static function createDeuda(array $datos)
    {
        return Deuda::create($datos);
    }

    public static function getTotalBySubNomina(int $SubnominaId)
    {
        $cantidad = Deuda::where('subnomina_id', $SubnominaId)->count();
        return $cantidad;
    }    
}