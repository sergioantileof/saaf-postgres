<?php

namespace App\Livewire\Importacion;

use App\Models\UserImportador;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ImportacionTable extends Component
{

    public $user;
    public $datos;

    public function mount()
    {
        $this->user = Auth::user();

        $this->datos = UserImportador::select("importadors.*")
                                    ->leftJoin("importadors", "importadors.id", "=", "user_importadores.importador_id")
                                    ->where("user_importadores.user_id", "=", $this->user->id)
                                    ->get();        
    }
  
    public function render()
    {
        return view('livewire.importacion.importador-table');
    }    

}
