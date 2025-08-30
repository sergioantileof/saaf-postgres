<?php

namespace App\Console\Commands\Ejemplo;

use App\Class\ClienteClass;
use App\Models\Bitacora;
use App\Models\Palabra;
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

    /*
    curl -i -X POST `
    https://graph.facebook.com/v22.0/718158731387732/messages `
    -H 'Authorization: Bearer EAAJ1Rmyd6dYBPPxaXlc9bGZApZBuFapCZCfYZBpQ9cYAp39RJmcfVG07Uadu0CDGfZC3ShK5vMBEgOq7gq2hWMYR3V5wS3Q1UnkZC0KFl28hRNsLJtPFGDCjPPnOpy5rwqTMygA027kLoAk5VPWt8JcpKgIcnw2pVorR9rGZA8E1rawvG8evj3JEYOsNNtwMi34TFnYnjZCa1Ojr0ywNW2ZA6psnb6f1BqRbizFtZASTbZAawZDZD' `
    -H 'Content-Type: application/json' `
    -d '{ \"messaging_product\": \"whatsapp\", \"to\": \"56961598728\", \"type\": \"template\", \"template\": { \"name\": \"hello_world\", \"language\": { \"code\": \"en_US\" } } }'
    */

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

        /*
        $this->line("INICIO: " . NOW());

        $excepciones = ["es", "de", "la", "una", "en"];

        $bitacoras = Bitacora::select("bitacoras.texto")->where("bitacoras.bitacora_tipo_id", "=", 5)->where("bitacoras.id", ">=", 30000)->get();

        $p = 1;
        foreach($bitacoras as $bitacora)
        {
            $texto = $bitacora->texto;
            $palabras = explode(" ", $texto);
            foreach($palabras as $palabra)
            {
                if(!in_array($palabra, $excepciones))
                {
                
                    Palabra::create(['texto' => trim($palabra)]);

                    $this->line($p . ' | ' . trim($palabra));
                    
                    $p++;
                
                }
            }
        }
 
        $this->line("FIN: " . NOW());
        */
    }
}
