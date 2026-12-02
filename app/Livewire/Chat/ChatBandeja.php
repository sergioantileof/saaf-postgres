<?php

namespace App\Livewire\Chat;

use App\Events\Chat\ChatNuevo;
use App\Events\Chat\ChatRespuesta;
use App\Events\Chat\ChatTotalMensajes;
use App\Models\Chat;
use App\Models\ChatsMensaje;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\DB;

class ChatBandeja extends Component
{
    public $getUsersOnlineChatsActivos;
    public $getUsersChatsActivos;
    public $usersChatsTodos;
    public $chats;

    public $userOnline;

    public int $userId;
    public $chatActivo;
    public $user;
    public $userChatsMensajes;

    public $textoMensaje;
    public $mensajeError = false;

    public $disabled = true;

    public string $stringBuscar;

    public $chatsBusquedas;

    public function mount()
    {
        $this->userOnline = Auth::user();
        $this->getUsersChatsActivos();
        $this->getUsersChatsTodos();
        $this->getUsersOnlineChatsActivos();
        $this->getUsersChatsBusquedas();
    }

    //#[On('echo:ChatNuevoSoporte,Chat\ChatNuevo')]
    public function actualizar()
    {
        $this->getUsersChatsActivos();
        $this->getUsersChatsTodos();
        $this->getUsersOnlineChatsActivos();
        $this->seleccionarUser($this->userId);
    }

    public function getUsersChatsBusquedas()
    {
        if(!empty($this->stringBuscar))
        {
            $this->chatsBusquedas = ChatsMensaje::with(['chat'])->where("chats_mensajes.texto", "LIKE", "%".$this->stringBuscar."%")->get();
        }
    }

    public function getUsersChatsActivos()
    {
        $this->getUsersChatsActivos = User::with(['chat', 'chatsMensajes'])->whereExists(function ($query) {
                                $query->select(DB::raw(1))->from("chats")->whereRaw("chats.user_id = users.id")->whereRaw("chats.user_asigna_id != {$this->userOnline->id}")->whereRaw("chats.estado_id = '1'");
                            })
                            ->get();
    }

    public function getUsersOnlineChatsActivos()
    {
        $this->getUsersOnlineChatsActivos = User::with(['chat', 'chatsMensajes'])
                                        ->whereExists(function ($query) {
                                            $query->select(DB::raw(1))->from("chats")->whereRaw("chats.user_id = users.id")->whereRaw("chats.user_asigna_id = {$this->userOnline->id}")->whereRaw("chats.estado_id = '1'");
                                        })
                                        ->get();
    }

    public function getUsersChatsTodos()
    {
        $this->usersChatsTodos = User::with(['chat', 'chatsMensajes'])
                    //->whereExists(function($query) {
                    //    $query->select(DB::raw(1))->from("chats")->whereRaw("chats.user_id = users.id");
                    //})
                    ->where(function($query){
                        $query->selectRaw("COALESCE(COUNT(*), 0)")->from('chats')->whereRaw("chats.user_id = users.id")->whereRaw("chats.estado_id = '1'");
                    }, '=', 0)
                    ->where(function($query){
                        $query->selectRaw("COALESCE(COUNT(*), 0)")->from('chats')->whereRaw("chats.user_id = users.id")->whereRaw("chats.estado_id = '7'");
                    }, '>=', 1)
                    ->get();
    }    

    public function seleccionarUser($userId)
    {
        $this->reset(['textoMensaje', 'mensajeError']);
        $this->disabled = false;
        $this->userId = $userId;
        $this->user = User::find($userId);

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $campoDependiente = DB::Raw("DATE_FORMAT(chats_mensajes.created_at, '%d-%m-%Y') AS fecha_creacion");
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $campoDependiente = DB::Raw("to_char(chats_mensajes.created_at, 'DD-MM-YYYY') AS fecha_creacion");            
        }else{
            $campoDependiente = DB::Raw("to_char(chats_mensajes.created_at, 'DD-MM-YYYY') AS fecha_creacion");
        }

        $userChatsMensajes = ChatsMensaje::with(['user'])
                                        ->select(
                                            "chats_mensajes.id",
                                            "chats_mensajes.leido",                                            
                                            "chats_mensajes.id",
                                            "chats_mensajes.texto",
                                            "chats_mensajes.chat_id",
                                            "chats_mensajes.user_id",
                                            "chats_mensajes.created_at",
                                            "chats.user_id as user_creador_id",
                                            "users.id as user_asigna_id",
                                            "users.name as user_asigna_name",
                                            "users.name as user_asigna_lastname",
                                            $campoDependiente
                                        )
                                        ->leftJoin("chats", "chats.id", "=", "chats_mensajes.chat_id")
                                        ->leftJoin("users", "users.id", "=", "chats_mensajes.user_asigna_id")
                                        ->where("chats.user_id", "=", $userId);
        $this->userChatsMensajes = $userChatsMensajes->get();

        $userChatsMensajesNoLeidos = $userChatsMensajes->where("chats_mensajes.leido", "=", '0')->where("chats_mensajes.user_asigna_id", "=", $this->userOnline->id)->get();
        foreach($userChatsMensajesNoLeidos as $userChatMensajeNoLeido)
        {
            ChatsMensaje::where("id", "=", $userChatMensajeNoLeido->id)->update(['leido' => '1']);
        }
        if($userChatsMensajesNoLeidos->count() > 0)
        {
            ChatRespuesta::dispatch($this->userId);
            ChatTotalMensajes::dispatch();
        }
        $this->chatActivo = Chat::where("chats.user_id", "=", $userId)->where("chats.estado_id", "=", 1)->orderBy("chats.id", "desc")->first();

        $this->render();
    }

    public function guardarMensaje()
    {

        if(empty($this->textoMensaje))
        {
            $this->mensajeError = true;
            $this->dispatch('alertaMensaje');
        }else
        {
            ChatsMensaje::create([
                'texto' => $this->textoMensaje,
                'leido' => '0',
                'chat_id' => $this->chatActivo->id,
                'user_id' => $this->userOnline->id,
                'user_asigna_id' => $this->userId,
                'estado_id' => 1,
                'created_at' => NOW(),
                'updated_at' => NOW(),
            ]);
            $this->reset(['textoMensaje']);
            ChatRespuesta::dispatch($this->userId);
            ChatTotalMensajes::dispatch();
        
        }

        $this->seleccionarUser($this->userId);
    }

    public function cerrarChat()
    {
        Chat::where("id", "=", $this->chatActivo->id)->update(['estado_id' => 7, 'updated_at' => NOW()]);
        ChatsMensaje::where("chat_id", "=", $this->chatActivo->id)->update(['estado_id' => 7, 'updated_at' => NOW()]);

        ChatNuevo::dispatch();
        ChatRespuesta::dispatch($this->userId);
        $this->mount();
        $this->seleccionarUser($this->userId);
    }

    public function iniciarChat()
    {
        // Funcionalidad pendiente de implementar (antes: dd()).
        $this->dispatch('alerta', titulo: 'Iniciar un chat nuevo aún no está disponible.', icono: 'info');
    }
    
    public function render()
    {
        return view('livewire.chat.chat-bandeja');
    }
}
