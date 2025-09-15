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
use Illuminate\Support\Facades\Http;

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

        $rut = 15427727;
        $dv = "7";

        $apiExternaUrl = "https://hub-qa.segurossura.cl/sura-transversales/persona/api/personas/$rut/$dv";

        $response = Http::withHeaders([ // Incluye tus encabezados aquí
            'Accept' => 'application/json',
            'debug' => true,
            'verifiy_host' => false,
            'Api-Version' => '1.0',
            'Cache-Control' => 'no-cache',
            'Authorization' => 'Bearer eyJhbGciOiJSUzI1NiIsImtpZCI6Ilg1ZVhrNHh5b2pORnVtMWtsMll0djhkbE5QNC1jNTdkTzZRR1RWQndhTmsiLCJ0eXAiOiJKV1QifQ.eyJhdWQiOiI0YThiYmFkZC0wMmM4LTRjNDMtYjQ1MS01OWIxNzQwY2NiZTUiLCJpc3MiOiJodHRwczovL3NlZ3Vyb3NzdXJhYjJjZGV2LmIyY2xvZ2luLmNvbS82MWE2MTRmZC03MGI3LTRlNTQtYmI1My0xMGRiOGUxMzhhODgvdjIuMC8iLCJleHAiOjE3NTc5Njc0MzcsIm5iZiI6MTc1Nzk2MzgzNywib2lkIjoiMDMxYWM0YWItMmM1Ny00MWYyLThjMDctZDU3M2UzMTAwZWYyIiwic3ViIjoiMDMxYWM0YWItMmM1Ny00MWYyLThjMDctZDU3M2UzMTAwZWYyIiwibmFtZSI6IlJhbcOzbiBSb21lcm8iLCJmYW1pbHlfbmFtZSI6IlJvbWVybyIsImdpdmVuX25hbWUiOiJSYW1vbiIsImpvYlRpdGxlIjoiUGFydG5lciIsImVtYWlscyI6WyJyYW1vbi5yb21lcm9AZ3J1cG9kaWdpdGFsYmFuay5jb20iXSwidGZwIjoiQjJDXzFfQVBJTV9FeHRlcm5hbCIsInNjcCI6IkFwaW0ucmVhZCIsImF6cCI6ImQzN2M4YmY2LTY5ZTktNGI4NC1hNWMyLWVhZmVkZjUwZjEzMyIsInZlciI6IjEuMCIsImlhdCI6MTc1Nzk2MzgzN30.Zxeu5VY-o4owPxQBB5CChBtQz906NxtjbHBBdaU4tyAC1WsLmicOVYOQsNQphGwPAn_YAJM8Ug8pzeJu-Pvly2YOPq8BfNHgmorZPWmwD-ySL4FoCSjL0Af5dQNkdK--2xev4IuTpRGTBROQgCIotI-PUgxKTd0O6Qc_SqgKTKTotcWo3lbtnb1l-rOo4pdY8e_PKo2jwbCkNDIWKcTl-TrDsLsFgXktLbAZvAuyfkHQW6o1wxvn75T1CmOCLPT8zS0VNPzIlwN3rGhCxaF3aXYkDo8nkLtqfzfWadKPynk32Q8b-V3ZtSQBoXxxK3gXCG-RYhc9KKX-EoLzhYxv3g',
            'Ocp-Apim-Subscription-Key' => '0abfdce094274ebda641be5a387886f6'
        ])->get($apiExternaUrl);

        $datos = $response->json(); 

        dd($response->status(), $datos);

        /*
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
        */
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
