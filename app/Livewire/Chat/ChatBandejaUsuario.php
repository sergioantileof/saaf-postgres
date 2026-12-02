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
use Illuminate\Support\Facades\DB;

class ChatBandejaUsuario extends Component
{
    public $getUsersChatsActivos;
    public $usersChatsTodos;

    public $userOnline;
    public $user;
    public $userId;
    public $getUsersChats;
    public $mensajeError;
    public $disabled = false;
    public $userChatsMensajes;
    public $chatActivo;
    public $textoMensaje;

    public function mount()
    {
        $this->userOnline = Auth::user();
        $this->userId = $this->userOnline->id;
        $this->getUsersChats();
        $this->getUsersChatsActivos();
        $this->getUsersChatsTodos();        
        $this->seleccionarUser();
    }

    //#[On("echo-private:ChatUser.{userId},Chat\ChatRespuesta")]    
    public function actualizar()
    {
        $this->getUsersChats();
        $this->getUsersChatsActivos();
        $this->getUsersChatsTodos();        
        $this->seleccionarUser();
    }

    public function getUsersChats()
    {
        $this->getUsersChats = User::with(['chat'])->whereExists(function ($query) {
                                $query->select(DB::raw(1))->from("chats")->whereRaw("chats.user_id = users.id")->whereRaw("chats.estado_id = '1'");
                            })
                            ->get();
    }

    public function getUsersChatsActivos()
    {
        $this->getUsersChatsActivos = User::with(['chat'])->whereExists(function ($query) {
                                $query->select(DB::raw(1))->from("chats")->whereRaw("chats.user_id = users.id")->whereRaw("chats.estado_id = '1'");
                            })
                            ->get();
    }

    public function getUsersChatsTodos()
    {
        $this->usersChatsTodos = User::with(['chat'])->whereExists(function ($query) {
                                $query->select(DB::raw(1))->from("chats")->whereRaw("chats.user_id = users.id")->whereRaw("chats.estado_id != '1'");
                            })
                            ->get();
    }    

    public function seleccionarUser()
    {
       $this->reset(['textoMensaje', 'mensajeError']);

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
                                            "chats_mensajes.texto",
                                            "chats_mensajes.chat_id",
                                            "chats_mensajes.user_id",
                                            "chats_mensajes.created_at",
                                            "users.id as user_asigna_id",
                                            "users.name",
                                            "users.lastname",
                                            $campoDependiente
                                        )
                                        ->leftJoin("chats", "chats.id", "=", "chats_mensajes.chat_id")
                                        ->leftJoin("users", "users.id", "=", "chats.user_asigna_id")
                                        ->where("chats.user_id", "=", $this->userId);
        $this->userChatsMensajes = $userChatsMensajes->get();
        $userChatsMensajesNoLeidos = $userChatsMensajes->where("chats_mensajes.leido", "=", '0')->get();
        foreach($userChatsMensajesNoLeidos as $userChatMensajeNoLeido)
        {
            ChatsMensaje::where("id", "=", $userChatMensajeNoLeido->id)->update(['leido' => '1']);
        }
        if($userChatsMensajesNoLeidos->count() > 0)
        {
            ChatNuevo::dispatch();
            ChatTotalMensajes::dispatch();
        }                                       
        $this->chatActivo = Chat::where("chats.user_id", "=", $this->userId)->where("chats.estado_id", "=", 1)->orderBy("chats.id", "desc")->first();
        $this->render();
    }

    public function guardarMensaje()
    {

        $user_asigna_id = 1;

        if(empty($this->textoMensaje))
        {
            $this->mensajeError = true;
            $this->dispatch('alertaMensaje');
        }else
        {
            $chatExiste = Chat::where("user_id", "=", $this->userId)->where("estado_id", "=", 1)->first();

            if(empty($chatExiste))
            {
                $chat = Chat::create(['origen' => 'web', 'user_id' => $this->userId, 'user_asigna_id' => $user_asigna_id, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);
                $chatId = $chat->id;
            }else
            {
                $chatId = $chatExiste->id;
            }

            ChatsMensaje::create([
                'texto' => $this->textoMensaje,
                'leido' => '0',
                'chat_id' => $chatId,
                'user_id' => $this->userOnline->id,
                'user_asigna_id' => $user_asigna_id,
                'estado_id' => 1,
                'created_at' => NOW(),
                'updated_at' => NOW(),
            ]);
            $this->reset(['textoMensaje']);
        
        }
        ChatNuevo::dispatch();
        ChatTotalMensajes::dispatch();
        $this->seleccionarUser();
    }
    
    public function render()
    {
        return view('livewire.chat.chat-bandeja-usuario');
    }
}
