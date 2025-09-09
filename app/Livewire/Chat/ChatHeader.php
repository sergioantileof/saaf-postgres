<?php

namespace App\Livewire\Chat;

use App\Events\Chat\ChatNuevo;
use App\Events\Chat\ChatRespuesta;
use App\Events\Chat\ChatTotalMensajes;
use App\Models\Chat;
use App\Models\ChatsMensaje;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class ChatHeader extends Component
{
    public $userOnline;
    public $chatsMensajes;
    public $cantidadMensajes;

    //#[On('echo:ChatTotalMensaje,Chat\ChatTotalMensajes')]
    public function mount()
    {
        $this->userOnline = Auth::user(); 
        $this->chatsMensajes = ChatsMensaje::where("user_asigna_id", "=", $this->userOnline->id)->where("estado_id", "=", 1)->where("leido", "=", '0')->count();
        $this->cantidadMensajes = $this->chatsMensajes;
    }

    public function render()
    {
        return view('livewire.chat.chat-header');
    }
}
