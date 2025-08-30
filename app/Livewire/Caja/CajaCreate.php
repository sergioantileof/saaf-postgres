<?php

namespace App\Livewire\Caja;

use App\Models\Caja;
use Exception;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CajaCreate extends Component
{

    public $user;


    public function mount()
    {
        $this->user = Auth::user();
    }

    public function abrirCaja($estado = false)
    {

        $caja = Caja::where("user_id", $this->user->id)->where("estado_id", 8)->first();

        if( empty($caja) )
        {
            if( $estado )
            {
                try {
                    $caja_id = Caja::aperturarCaja();

                    if( $caja_id )
                    {
                        $this->dispatch('actualizaCajaTable');
                        $this->dispatch('eventoRespuesta', titulo: 'La apertura de caja se realizó con éxito, Caja: ' . $caja_id);
                    }else{
                        $this->dispatch('eventoRespuesta', titulo: 'La apertura de caja no se realizó con éxito');
                    }
                } catch(Exception $e) {
                    $this->dispatch('eventoRespuesta', titulo: 'ERROR: hubo un inconveniente.\n\n'.$e->getMessage());
                }
            }else{
                $this->dispatch('eventoAbrirCaja', titulo: 'Estás seguro que quieres abrir caja?');
            }
        }else{
            $this->dispatch('eventoRespuesta', titulo: 'Ya tienes una caja abierta, Caja: '.$caja->id);
        }

        return 1;
    }

    public function render()
    {
        return view('livewire.caja.caja-create');
    }
}
