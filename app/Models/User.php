<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Empresa;
use App\Models\Auditoria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'lastname',
        'email',
        'celular',
        'tipo_persona_id',
        'cargo_id',
        'empresa_id',
        'password',
        'requiere_filtro',
        'google2fa_secret',
        'codigo_acceso',
        'forzar_password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];
    /*
    protected function google2faSecret(): Attribute
    {

        return new Attribute(
            get: fn() =>  decrypt($this->google2fa_secret),
            set: fn() =>  encrypt($this->google2fa_secret)
        );

    }
    */

    protected $table = 'users';

    protected static function booted(): void
    {
        if(Auth::check()) {
    
            $empresaId = Auth::user()->empresa_id;
            $tipoPersonaId = Auth::user()->tipo_persona_id;

            if($tipoPersonaId !== 1){
               static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                    $builder->where('users.empresa_id', '=', $empresaId);
                });
            }

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn() => ucwords($this->name) . ' ' . ucwords($this->lastname)
        );
    }

    public function suscripcionMedioPago()
    {
        return $this->hasOne(SuscripcionesMediosPago::class, "user_id", "id");
    }

    public function chat()
    {
        return $this->hasOne(Chat::class, "user_id", "id")->orderBy("chats.id", "desc");
    }

    public function tipo_persona()
    {
        return $this->hasOne(TipoPersona::class, "id", "tipo_persona_id");
    }

    public function cargo()
    {
        return $this->hasOne(Cargo::class, "id", "cargo_id");
    }

    public function empresa()
    {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function acceso()
    {
        return $this->hasOne(UserAcceso::class);
    }

    //Relación uno a muchos
    public function nominas()
    {
        return $this->hasMany(UserCobro::class, "user_id", "id");
    }

    public function chatsMensajes()
    {
        return $this->hasMany(ChatsMensaje::class, "user_id", "id")->orderBy("chats_mensajes.id", "desc")->limit(1);
    }  

    public function cartolas()
    {
        return $this->hasMany(UserCartola::class, "user_id", "id");
    }

    public function bandejas()
    {
        return $this->hasMany(UserBandeja::class, "user_id", "id");
    }

    public function clientes()
    {
        return $this->hasMany(UserCliente::class, "user_id", "id");
    }

    public function importadores()
    {
        return $this->hasMany(UserImportador::class, "user_id", "id");
    }    

    //Relación uno a muchos
    public function codigos()
    {
        return $this->hasMany(UserCodigo::class);
    }

    public function alertas()
    {
        return $this->hasMany(BitacoraAlerta::class);
    }

    public function empresas()
    {
        return $this->belongsTo(Empresa::class, "empresa_id");
    }

    static public function actualizar(int $id, string $name, ?string $lastname, ?string $celular, ?int $rut, ?string $dv)
    {
        $est = User::where('id', $id)
                    ->update([		
                        'name' => $name,
                        'lastname' => $lastname,
                        'celular' => $celular,
                        'rut' => $rut,
                        'dv' => $dv,
                        'updated_at' => now()               
                    ]);
        
        return $est;
    }

    /**
     * doble_factor es ENUM('0','1'): debe guardarse como texto '0'/'1'. Si se envía un número
     * (bool false/true -> 0/1), MySQL lo interpreta como posición del ENUM (0 = valor vacío,
     * 1 = '0') y en modo estricto falla con "Data truncated for column 'doble_factor'".
     */
    static public function actualizarDobleFactor(int $id, bool|int|string $doble_factor, string $metodo_doble_factor)
    {
        $activo = in_array($doble_factor, [true, 1, '1'], true);

        $est = User::where('id', $id)
                    ->update([
                        'doble_factor' => $activo ? '1' : '0',
                        'metodo_doble_factor' => $metodo_doble_factor,
                        'updated_at' => NOW()
                    ]);
        
        return $est;
    }    

    static public function actualizarPassword(int $id, string $nueva)
    {
        $est = User::where('id', $id)
                    ->update([		
                        'password' => bcrypt($nueva),
                        'updated_at' => now()               
                    ]);
        
        return $est;
    }

    static public function actualizarForzarPassword(int $id, string $nueva, ?string $formar = '0')
    {
        $est = User::where('id', $id)
                    ->update([		
                        'password' => bcrypt($nueva),
                        'forzar_password' => $formar,
                        'updated_at' => NOW()
                    ]);
        
        return $est;
    }    

    static public function actualizarImagen(int $id, ?string $ruta)
    {
        $est = User::where('id', $id)
                    ->update([		
                        'profile_photo_path' => $ruta,
                        'updated_at' => now()               
                    ]);
        
        return $est;
    }

    static public function getNominasUser()
    {
        $user = Auth::user();
        $userNominas = $user->nominas;
        $nominasFiltro = [];
        foreach ($userNominas as $userNomina) {
            $nominasFiltro[] = $userNomina->cobro_id;
        }
        $sql = Cobro::whereIn("cobros.id", $nominasFiltro)->get();
        return $sql;
    }

    static public function getAuditoriasNominasUser()
    {
        $user = Auth::user();
        $userNominas = $user->nominas;
        $userAdmin = $user->tipo_persona_id;
        $nominasFiltro = [];
        foreach ($userNominas as $userNomina) {
            $nominasFiltro[] = $userNomina->cobro_id;
        }
        $sql = Auditoria::whereIn("auditorias.cobro_id", $nominasFiltro)
                            ->whereIn("auditorias.estado_id", [1, 2])
                            ->when($userAdmin !== 1, function($query){
                                $query->where("auditorias.visible", "=", "1");
                            })
                            ->get();
        return $sql;
    }    
}
