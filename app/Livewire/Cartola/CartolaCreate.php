<?php

namespace App\Livewire\Cartola;

use App\Models\Banco;
use Livewire\Component;
use App\Models\Cartola;
use App\Models\CartolaUser;
use App\Models\Cobro;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CartolaCreate extends Component
{
    public $bancos = Banco::class;
    public $cobros = Cobro::class;
    public $banco_id;
    public $cta_cte;
    public $cargo_abono;
    public $frecuencia;
    public $moneda;
    public $ejecucion;
    public $formato;
    public $descripcion;
    public $tolerancia_porcentaje;
    public $tolerancia_pesos;
    public $user_id;
    public $usersCartola = [];
    public $estado_id;
    public $user_cajero_id;
    public $empresa_id;
    public $users;
    public $cobro_id = '';
    public $retroactivo = 0;

    protected $rules = [
            'banco_id' => 'required',
            'cta_cte' => 'required',
            'cargo_abono' => 'required',
            'frecuencia' => 'required',
            'moneda' => 'required',
            'ejecucion' => 'required',
            'formato' => 'required',
            'descripcion' => 'required',
            'tolerancia_porcentaje' => 'required',
            'tolerancia_pesos' => 'required',
            'retroactivo' => 'required',
            'user_cajero_id' => 'required',
            'user_id' => 'required',
            'cobro_id' => 'required',
            'empresa_id' => 'required',
            'usersCartola' => 'required'
        ];

    public function render()
    {
        $this->bancos = Banco::get();
        $this->users = User::where("empresa_id", $this->empresa_id)->get();
        $this->cobros = Cobro::where("empresa_id", $this->empresa_id)->get();

        return view('livewire.cartola.cartola-create')
                                ->with('user_id', $this->user_id)
                                ->with('empresa_id', $this->empresa_id)
                                ->with('bancos', $this->bancos)
                                ->with('users', $this->users)
                                ->with('cobros', $this->cobros);
    }

    public function updated()
    {

    }

    public function createCartola()
    {

        //dd([$this->usersCartola, $this->cta_cte, $this->banco_id]);
        $this->validate($this->rules);

        $this->estado_id = "1";
        $this->user_id = Auth::user()->id;
        $this->empresa_id = Auth::user()->empresa_id;

        $cartola = Cartola::create([
            'banco_id' => $this->banco_id,
            'cta_cte' => $this->cta_cte,
            'cargo_abono' => $this->cargo_abono,
            'frecuencia' => $this->frecuencia,
            'moneda' => $this->moneda,
            'ejecucion' => $this->ejecucion,
            'formato' => $this->formato,
            'descripcion' => $this->descripcion,
            'tolerancia_porcentaje' => $this->tolerancia_porcentaje,
            'tolerancia_pesos' => $this->tolerancia_pesos,
            'retroactivo' => $this->retroactivo,
            'estado_id' => $this->estado_id,
            'user_cajero_id' => $this->user_cajero_id,
            'user_id' => $this->user_id,
            'empresa_id' => $this->empresa_id,
            'cobro_id' => $this->cobro_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        if( !empty($this->usersCartola) )
        {
            for($i = 0 ; $i < count($this->usersCartola) ; $i++)
            {
                CartolaUser::create([
                    'metodo' => NULL,
                    'cartola_id' => $cartola->id,
                    'user_id' => $this->usersCartola[$i],
                    'empresa_id' => $this->empresa_id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
            }
    
        }else{
            CartolaUser::create([
                'metodo' => NULL,
                'cartola_id' => $cartola->id,
                'user_id' => $this->user_id,
                'empresa_id' => $this->empresa_id,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);
        }


        $this->reset([         
                        'banco_id',
                        'cta_cte',
                        'cargo_abono',
                        'frecuencia',
                        'moneda',
                        'ejecucion',
                        'formato',
                        'descripcion',
                        'retroactivo',
                        'user_cajero_id',
                        'usersCartola'
                    ]);

        $this->dispatch('actualizaCartolaTable');
        $this->dispatch('alert', titulo: 'La cartola se agregó correctamente');

    }
}
