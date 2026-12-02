<?php

namespace App\Livewire\User;

use App\Models\Cobro;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Empresa;
use App\Models\EstadoModulo;
use App\Models\User;
use App\Models\UserAcceso;
use App\Models\UserCodigo;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Locked;

class UserCodigoAcceso extends Component
{

    use WithPagination;

    #[Url(as: 'i', except: '')]
    public $campoFiltro = '';

    public int $user_id;
    public $empresa_id;
    public $user;
    public $userAcceso;
    // public $userCodigos;
    public $estados;
    public $empresas;
    public $nominas;

    public $tipoAcceso;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $userAccesoId;
    public $nominaId;

    //public $campoCodigos;
    public array|null $codigo = [];

    public string $mostrando = 'config';
    public string $mostrar;

    public int $estadoId = 1;

    public function mount()
    {
        $this->user = User::find($this->user_id);
        $this->empresa_id = $this->user->empresa_id;
        $this->estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "users")->get();
        $this->empresas = Empresa::all();
        $this->nominas = Cobro::all();
    }

    public function aplicarFiltro()
    {
        $this->mount();
        $this->render();
    }

    public function resetearFiltro()
    {
        $this->reset(['campoFiltro']);
        $this->mount();
        $this->render();
    }

    public function updatedtipoAcceso($value)
    {
        $acceso = $this->userAcceso;
        $tipo = $value;
        $user_id = $this->user_id;
        $nominaId = $this->nominas[0]->id;
        $estadoId = 1;

        if(empty($acceso))
        {
        
            UserAcceso::userAccesoCreate($tipo, $user_id, $nominaId, $estadoId);
        
        }elseif(!empty($acceso)){
        
            $idAcceso = $acceso->id;
            UserAcceso::userAccesoUpdate($idAcceso, $tipo, $estadoId);
        
        }

        return $this->mount();

    }

    public function generarExcel()
    {
        $mostrando = $this->mostrando;
        $tipoAcceso = $this->tipoAcceso;
        $UserId = $this->user_id;

        return redirect()->route('exportar.descarga.archivo.user.codigos.filtros', [$mostrando, $tipoAcceso, $UserId]);

    }

    public function mostrarConfigurados()
    {
        $userAcceso = UserAcceso::where("user_id", "=", $this->user_id)->first();
        $this->tipoAcceso = $userAcceso->tipo;
        $this->userAccesoId = $userAcceso->id;
        $this->nominaId = $userAcceso->cobro_id;

        $tipo = $this->tipoAcceso;

        $matrizSelect = [
            "rut" => ["deudas.rut as campo", "deudas.razon_social"],
            "poliza" => ["deudas.poliza as campo", "deudas.razon_social"],
        ];
        $matrizGroupBy = [
            "rut" => ["deudas.rut", "deudas.razon_social"],
            "poliza" => ["deudas.poliza", "deudas.razon_social"],
        ];

        $campoCodigos = Deuda::select($matrizSelect[$tipo])
                                    ->where("deudas.cobro_id", "=", $this->nominaId)
                                    ->whereExists(function ($query) use($tipo) {
                                        $query->select(DB::raw(1))
                                            ->from('user_codigos')
                                            ->whereColumn(DB::raw(\App\Support\SqlCompat::decimal("user_codigos.codigo", 0)), DB::raw(\App\Support\SqlCompat::decimal("deudas.$tipo", 0)));
                                    })
                                    ->when(!empty($this->campoFiltro), fn ($query) => 
                                        $query->where("deudas.".$this->tipoAcceso, "=", $this->campoFiltro)
                                    )                                        
                                    ->groupBy($matrizGroupBy[$tipo])
                                    ->get();
                                   
        $this->mostrando = 'config';
        return $campoCodigos;

    }

    public function mostrarNoConfigurados()
    {

        $userAcceso = UserAcceso::where("user_id", "=", $this->user_id)->first();
        $this->tipoAcceso = $userAcceso->tipo;
        $this->userAccesoId = $userAcceso->id;
        $this->nominaId = $userAcceso->cobro_id;

        $tipo = $this->tipoAcceso;

        $matrizSelect = [
            "rut" => ["deudas.rut as campo", "deudas.razon_social"],
            "poliza" => ["deudas.poliza as campo", "deudas.razon_social"],
        ];
        $matrizGroupBy = [
            "rut" => ["deudas.rut", "deudas.razon_social"],
            "poliza" => ["deudas.poliza", "deudas.razon_social"],
        ];

        $campoCodigos = Deuda::select($matrizSelect[$tipo])
                                ->where("deudas.cobro_id", "=", 1)
                                ->whereNotExists(function ($query) use($tipo) {
                                    $query->from("user_codigos")
                                        ->whereColumn(DB::raw(\App\Support\SqlCompat::decimal("user_codigos.codigo", 0)), DB::raw(\App\Support\SqlCompat::decimal("deudas.$tipo", 0)));
                                })
                                ->when(!empty($this->campoFiltro), fn ($query) => 
                                    $query->where("deudas.".$this->tipoAcceso, "=", $this->campoFiltro)
                                )
                                ->groupBy($matrizGroupBy[$tipo])
                                ->get();
        $this->mostrando = 'no config';
        return $campoCodigos;
    }

    public function actualizarCodigo()
    {
        $creado = 0;
        $noCreado = 0;
        foreach($this->codigo as $codigo)
        {
            $UserCodigo = UserCodigo::firstOrNew(['codigo' => $codigo, 'user_acceso_id' => $this->userAccesoId, 'cobro_id' => $this->nominaId]);
            if (!$UserCodigo->exists) {

                $UserCodigo->rut = NULL;
                $UserCodigo->codigo = $codigo;
                $UserCodigo->user_acceso_id = $this->userAccesoId;
                $UserCodigo->user_id = $this->user_id;
                $UserCodigo->empresa_id = $this->empresa_id;
                $UserCodigo->cobro_id = $this->nominaId;
                $UserCodigo->estado_id = $this->estadoId;
                $UserCodigo->created_at = NOW();
                $UserCodigo->updated_at = NOW();
                $UserCodigo->save();
                $creado++;
            }else{
                $noCreado++;
            }
        }
        $this->codigo = [];
        $this->dispatch('alerta', titulo: "Asignación ejecutada con éxito, se crearon $creado y no se crearon $noCreado", icono:'success');
    }

    public function actualizarAgregar($codigo)
    {
        $UserCodigo = UserCodigo::firstOrNew(['codigo' => $codigo, 'user_acceso_id' => $this->userAccesoId, 'cobro_id' => $this->nominaId]);
        if(!$UserCodigo->exists)
        {
            $UserCodigo->rut = NULL;
            $UserCodigo->codigo = $codigo;
            $UserCodigo->user_acceso_id = $this->userAccesoId;
            $UserCodigo->user_id = $this->user_id;
            $UserCodigo->empresa_id = $this->empresa_id;
            $UserCodigo->cobro_id = $this->nominaId;
            $UserCodigo->estado_id = $this->estadoId;
            $UserCodigo->created_at = NOW();
            $UserCodigo->updated_at = NOW();
            $UserCodigo->save();
        }
        $this->dispatch('alerta', titulo: "Asignación ejecutada con éxito", icono:'success');
    }

    public function actualizarEstado($codigo)
    {

        $userCodigos = UserCodigo::where("user_id", "=", $this->user_id)->where("user_acceso_id", "=", $this->userAccesoId)->where("codigo", "=", $codigo)->where("cobro_id", "=", $this->nominaId)->delete();

        if($userCodigos)
        {
        
            $this->dispatch('alerta', titulo: "Se eliminó la asignación del código $codigo", icono:'success');

        }else
        {
            $this->dispatch('alerta', titulo: "No se pudo eliminar la asignación del código $codigo", icono:'error');
        }

    }

    public function mostrarQuery(string $estado)
    {
        $this->mostrar = $estado;
    }

    public function render()
    {

        $campoCodigos = [];
        $userAcceso = UserAcceso::where("user_id", "=", $this->user_id)->first();
        $userCodigos = UserCodigo::where("user_id", "=", $this->user_id)->get();
        $this->userAcceso = $userAcceso;

        if(!empty($userAcceso))
        {
       
            $this->tipoAcceso = $userAcceso->tipo;
            $this->userAccesoId = $userAcceso->id;
            $this->nominaId = $userAcceso->cobro_id;

            if(empty($this->mostrar))
            {

                $campoCodigos = $this->mostrarConfigurados();
                if($campoCodigos->count() == 0){
                    $campoCodigos = $this->mostrarNoConfigurados();
                }
            
            }elseif( $this->mostrar === 'config')
            {
            
                $campoCodigos = $this->mostrarConfigurados();
            
            }elseif( $this->mostrar === 'noconfig')
            {
                
                $campoCodigos = $this->mostrarNoConfigurados();

            }

            foreach($campoCodigos as $campoCodigo)
            {
                $this->codigo[] = $campoCodigo->campo;
            }
        }

        return view('livewire.user.user-codigo-acceso', compact('campoCodigos'));
    }
}
