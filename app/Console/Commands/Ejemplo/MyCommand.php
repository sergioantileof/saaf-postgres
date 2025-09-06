<?php

namespace App\Console\Commands\Ejemplo;

use App\Class\ClienteClass;
use App\Events\Requerimiento\NuevoRequerimientoEvent;
use App\Events\AgendaEvent;
use App\Events\Chat\ChatNuevo;
use App\Models\Bitacora;
use App\Models\Chat;
use App\Models\ChatsMensaje;
use App\Models\Palabra;
use App\Models\User;
use Illuminate\Console\Command;

class MyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:my-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $user_id = 7;
        $user_asigna_id = 1;

        $texto = "nececsito que me contacten por favor";

        $chatExiste = Chat::where("user_id", "=", $user_id)->where("estado_id", "=", 1)->first();

        if(empty($chatExiste))
        {
            $chat = Chat::create(['origen' => 'web', 'user_id' => $user_id, 'user_asigna_id' => $user_asigna_id, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);
            $chatId = $chat->id;
        }else
        {
            $chatId = $chatExiste->id;
        }

        ChatsMensaje::create(['texto' => $texto, 'chat_id' => $chatId, 'user_id' => $user_id, 'user_asigna_id' => $user_asigna_id, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);

        ChatNuevo::dispatch();

        /*
        NuevoRequerimientoEvent::dispatch();
        AgendaEvent::dispatch(3);
        */

        /*
        $phoneNumberId = "718158731387732";
        $accessToken = "EAAJ1Rmyd6dYBPGK2yPTld7GDtSZCCuZCfhFywrToZByJ3eEF984JXIZAlNuobkBVHaQJlI7IwS2ZA18IigcZABVbZAvXfgj4JSvYQ1C4yydVpJZBinHetCSTRZBkEtAuZA6ZCA7qoPXXxdzHJvY2kmiljBvWQOPrIlIz3gAn5JXZADhFz9OtayAcJSmPtPEkvzY6CjdC1xEnzFDrMzcqoRfZBGZCIp12cqkqCtnbJPjuGuUgxBEQZDZD";
        $recipientNumber = "56961598728";
        $messageText = "Hola desde PHP con cURL!";
        $url = "https://graph.facebook.com/v22.0/$phoneNumberId/messages";

        $data = [
            'messaging_product' => 'whatsapp',
            'to' => $recipientNumber,
            'type' => 'text',
            'text' => [
                'body' => $messageText
            ]
        ];

        $payload = json_encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Authorization: Bearer ' . $accessToken));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = json_decode(curl_exec($ch), true);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch))
        {
        
            echo 'Error:' . curl_error($ch);
        
        }else
        {
            $this->line('httpcode');
            $this->line($httpcode);
            $this->line('result');
            echo ($result);
        }

        curl_close($ch);
        */

    }
}
