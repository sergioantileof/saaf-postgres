<?php

namespace App\Livewire\User;

use App\Http\Controllers\ExportarExcel;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Empresa;
use App\Models\EstadoModulo;
use App\Models\User;
use App\Models\UserAcceso;
use App\Models\UserCodigo;
use Livewire\Component;

class UserCodigoAcceso extends Component
{
    public int $user_id;
    public $empresa_id;
    public $user;
    public $userAcceso;
    public $userCodigos;
    public $estados;
    public $empresas;
    public $nominas;

    public $tipoAcceso;
    public $userAccesoId;
    public $nominaId;

    public $campoCodigos;
    public $codigo = [];

    public $mostrando = 'config';

    public function mount()
    {
        $this->user = User::find($this->user_id);
        $this->empresa_id = $this->user->empresa_id;
        $this->userAcceso = UserAcceso::where("user_id", "=", $this->user_id)->first();
        $this->userCodigos = UserCodigo::where("user_id", "=", $this->user_id)->get();
        $this->estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "users")->get();
        $this->empresas = Empresa::all();
        $this->nominas = Cobro::all();
        $this->campoCodigos = NULL;
       

        if(!empty($this->userAcceso))
        {
            $this->tipoAcceso = $this->userAcceso->tipo;
            $this->userAccesoId = $this->userAcceso->id;
            $this->nominaId = $this->userAcceso->cobro_id;

            $this->campoCodigos = Deuda::select("deudas.".$this->tipoAcceso." as campo")
                                        ->where("deudas.cobro_id", "=", 1)
                                        ->whereExists(function ($query) {
                                            $query->from("user_codigos")->whereColumn("user_codigos.codigo", "deudas.".$this->tipoAcceso);
                                        })
                                        ->groupBy("deudas.".$this->tipoAcceso)
                                        ->get();

                if($this->campoCodigos->count() == 0){

                    $this->campoCodigos = Deuda::select("deudas.".$this->tipoAcceso." as campo")
                                                ->where("deudas.cobro_id", "=", 1)
                                                ->whereNotExists(function ($query) {
                                                    $query->from("user_codigos")->whereColumn("user_codigos.codigo", "deudas.".$this->tipoAcceso);
                                                })
                                                ->groupBy("deudas.".$this->tipoAcceso)
                                                ->get();

                    $this->mostrando = 'no config';
                }

                foreach($this->campoCodigos as $campoCodigo)
                {
                    $this->codigo[] = $campoCodigo->campo;
                }

        }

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
        $this->campoCodigos = Deuda::select("deudas.".$this->tipoAcceso." as campo")
                            ->where("deudas.cobro_id", "=", 1)
                            ->whereExists(function ($query) {
                                $query->from("user_codigos")->whereColumn("user_codigos.codigo", "deudas.".$this->tipoAcceso);
                            })
                            ->groupBy("deudas.".$this->tipoAcceso)
                            //->limit(10)
                            ->get();
        
        foreach($this->campoCodigos as $campoCodigo)
        {
        $this->codigo[] = $campoCodigo->campo;
        }   
        
        $this->mostrando = 'config';

        return $this->render();

    }

    public function mostrarNoConfigurados()
    {
        $this->campoCodigos = Deuda::select("deudas.".$this->tipoAcceso." as campo")
                            ->where("deudas.cobro_id", "=", 1)
                            ->whereNotExists(function ($query) {
                                $query->from("user_codigos")->whereColumn("user_codigos.codigo", "deudas.".$this->tipoAcceso);
                            })
                            ->groupBy("deudas.".$this->tipoAcceso)
                            ->get();
        
        foreach($this->campoCodigos as $campoCodigo)
        {
        $this->codigo[] = $campoCodigo->campo;
        }
        
        $this->mostrando = 'no config';

        return $this->render();
    }

    public function actualizarCodigo()
    {

        foreach($this->codigo as $codigo)
        {
            UserCodigo::userCodigoCreate(NULL, $codigo, $this->userAccesoId, $this->user_id, $this->empresa_id, $this->nominaId, 1);
        }

        dd($this->codigo, $this->userAccesoId, $this->user_id, $this->empresa_id, $this->nominaId);

    }

    public function render()
    {
        return view('livewire.user.user-codigo-acceso');
    }
}
