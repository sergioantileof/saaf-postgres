<?php

namespace App\Traits;

use App\Class\BrevoComunicacion;
use App\Models\ApisAcceso;
use App\Models\Boveda;
use App\Models\Configuracion;
use App\Models\ConfiguracionesBandeja;
use App\Models\ConfiguracionesGlobal;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait CreateTokenApi
{

    public function getToken(string $cliente, string $nombreApi, int $nominaId = NULL)
    {

        if( !empty($nominaId) && (int)$nominaId > 0 )
        {
            
            $idBovedaSolicitudToken = Configuracion::getConfiguracionAtributo($nominaId, [38], "idBovedaSolicitudToken");

        }elseif( empty($nominaId) )
        {

            $idBovedaSolicitudToken = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaSolicitudToken");
        
        }

        if(empty($idBovedaSolicitudToken))
        {
            Log::error("ID Boveda Solicitud Token no esta definido, debe ser configurado en configuraciones");
            return false;
        }

        $boveda = Boveda::getBovedaById($idBovedaSolicitudToken);

        if(empty($boveda))
        {
            Log::error("ID Boveda Solicitud Token $idBovedaSolicitudToken no existe en la tabla bovedas");            
            return false;
        }

        $SecretKey = $boveda["secret_key"];
        $ApiExternaUrl = $boveda["url_externa"];
        $ClienteKey = $boveda["cliente_key"];
        //$datos = array("grant_type" => "client_credentials", "scope" => "5e790eb0-06a0-4e1e-8080-85a15a848545/.default");
        $datos = array(
                    "grant_type" => "client_credentials", 
                    "scope" => "https://segurossuraclb2c.ciamlogin.com/e8a61c57-3771-4bcb-a546-1c26bc6b42a5/.default",
                    "client_secret" => $SecretKey,
                    "client_id" => $ClienteKey
                );


        $apiAcceso = ApisAcceso::where("cliente", "=", $cliente)->where("nombre", "=", $nombreApi)->first();
        $expired_at = (!empty($apiAcceso)) ? $apiAcceso->expired_at : NULL;
        $access_token = (!empty($apiAcceso)) ? $apiAcceso->access_token : NULL;
        $expired_at = (!empty($apiAcceso)) ? \Carbon\Carbon::parse($apiAcceso->expired_at) : NULL;
        $access_token = (!empty($apiAcceso)) ? $apiAcceso->access_token : NULL;
        $fechaActual = NOW();        

        if( (empty($apiAcceso)) || ($expired_at->isBefore($fechaActual)) )
        {

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $ApiExternaUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $datos,
                CURLOPT_HTTPHEADER => array('Cookie: fpc=Aj3UPwGQz6pJuWp0UsWR-u_wu0wiAQAAACaEcOAOAAAA'),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $info = json_decode($response);

            if( isset($info->error) )
            {

                $emailProceso = new BrevoComunicacion();
                $emailProceso->setTemplateHTML(1);
                $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
                $emailProceso->setTags(['Debitos']);
                $emailProceso->setAsunto('Error Solicitud Token Cliente: ' . $cliente . ' Nombre API: ' . $nombreApi);
                $emailProceso->setContenidoValores(['Error: ', 'Solicitud Token Cliente', 'Cliente: ', $cliente, 'Nombre API: ', $nombreApi, 'Error: ', $info->error, 'Descripción: ', $info->error_description, 'Cliente: ', env('APP_CLIENTE')]);
                $emailProceso->setTo("sergioantileo@k-leu.cl");
                $emailProceso->enviarEmailBrevo();
                return false;

            }else{

                $token_type = $info->token_type;//"Bearer"
                $expires_in = $info->expires_in-60;//3599
                $ext_expires_in = $info->ext_expires_in;//3599
                $access_token = $info->access_token;//eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsIng1dCI6IkhTMjNiN0RvN1RjYVUxUm9MSHdwSXEyNFZZZyIsImtpZCI6IkhTMjNiN0RvN1RjYVUxUm9MSHdwSXEyNFZZZyJ9.eyJhdWQiOiI1ZTc5MGViMC0wNmEwLTRlMWUtODA4MC04NWExNWE4NDg1NDUiLCJpc3MiOiJodHRwczovL3N0cy53aW5kb3dzLm5ldC82NzFhYWNiMy04ZmVlLTRlNjUtODYyMC1jNWQ2NDcxMTFiZTcvIiwiaWF0IjoxNzU5NDk1NTI5LCJuYmYiOjE3NTk0OTU1MjksImV4cCI6MTc1OTQ5OTQyOSwiYWlvIjoiazJKZ1lGRExzYnFsc3ZyZTVOZk02MHllYkZ6WUJ3QT0iLCJhcHBpZCI6IjVlNzkwZWIwLTA2YTAtNGUxZS04MDgwLTg1YTE1YTg0ODU0NSIsImFwcGlkYWNyIjoiMSIsImlkcCI6Imh0dHBzOi8vc3RzLndpbmRvd3MubmV0LzY3MWFhY2IzLThmZWUtNGU2NS04NjIwLWM1ZDY0NzExMWJlNy8iLCJvaWQiOiJmNjg3NmMwZi00MmY4LTQ0YTgtOWYxZi1jNThjMWE5NWUxMmIiLCJyaCI6IjEuQWNnQXM2d2FaLTZQWlU2R0lNWFdSeEViNTdBT2VWNmdCaDVPZ0lDRm9WcUVoVVVmQVFESUFBLiIsInN1YiI6ImY2ODc2YzBmLTQyZjgtNDRhOC05ZjFmLWM1OGMxYTk1ZTEyYiIsInRpZCI6IjY3MWFhY2IzLThmZWUtNGU2NS04NjIwLWM1ZDY0NzExMWJlNyIsInV0aSI6IkNUTFRacnp3X1VxUXdKLWthck0yQUEiLCJ2ZXIiOiIxLjAiLCJ4bXNfZnRkIjoicHVOZVFTcDZKcDBfZWkzTU0zZG5mcU5jd0xNeVlqWFVfV05VN3ZvaHdtZ0JkWE5sWVhOMExXUnpiWE0ifQ.fXyu11Ljl3UpO3bxIo-hKbir25dYUanrOe0IhfbnBe2DtrSLBFwM9s5pZP-o0f9HfTmmBm4-K8xppuifq2tK1GQKIsfDMo0NH_apbnr8F9oYSXGkEyK0VlqM9ZROZ63YG24L3N0yIpufzRYGPrvSqMBh_eSLWgXqH1YIA1Og0yhjERi-R__hWrAwURTITdAiESLsM3RQ9iDT8mYrrllDE1-6DaWaKW_JQd0OvXx3is4XGBGf4DtbWFHGYO6Qy7_Td4l3j4msoc-cvZ7rY22xAHEfkj9H2hUUT4byvtjEQLgYm2d-U7GIyxuv9Oo-IhgNcxPa9eQmoc59vV_wHNP0HQ
                $expired_at = NOW()->addSecond($info->expires_in);

                if(empty($apiAcceso))
                {
                    $apiAcceso = ApisAcceso::create([
                        'cliente' => $cliente,
                        'nombre' => $nombreApi,
                        'token_type' => $token_type,
                        'expires_in' => $expires_in,
                        'ext_expires_in' => $ext_expires_in,
                        'access_token' => $access_token,
                        'expired_at' => $expired_at
                    ]);
                }else
                {
                    ApisAcceso::where("id", "=", $apiAcceso->id)->update([
                        'token_type' => $token_type,
                        'expires_in' => $expires_in,
                        'ext_expires_in' => $ext_expires_in,
                        'access_token' => $access_token,
                        'expired_at' => $expired_at
                    ]);
                }

            }

        }

        return $access_token;

    }

    public function getTokenGraphApi(string $cliente, string $nombreApi, int $bandejaId)
    {

        $config = ConfiguracionesBandeja::getConfiguraciones($bandejaId);

        $tenantId = (isset($config["tenantId"])) ? $config["tenantId"]["valor"] : NULL;
        $clienteId = (isset($config["clienteId"])) ? $config["clienteId"]["valor"] : NULL;
        $bovedaSecretId = (isset($config["bovedaSecretId"])) ? $config["bovedaSecretId"]["valor"] : NULL;
        $accesoApiId = (isset($config["accesoApiId"])) ? $config["accesoApiId"]["valor"] : NULL;
        $accesoApiCliente = (isset($config["accesoApiCliente"])) ? $config["accesoApiCliente"]["valor"] : NULL;
        $accesoApiNombre = (isset($config["accesoApiNombre"])) ? $config["accesoApiNombre"]["valor"] : NULL;
        

        if(empty($bovedaSecretId))
        {
            Log::error("ID Boveda Solicitud Token no esta definido, debe ser configurado en configuraciones");
            return false;
        }

        $boveda = Boveda::getBovedaById($bovedaSecretId);

        if(empty($boveda))
        {
            Log::error("ID Boveda Solicitud Token $bovedaSecretId no existe en la tabla bovedas");            
            return false;
        }

        $basic = $boveda["secret_key"];
        $ApiExternaUrl = $boveda["url_externa"];
        $datos = array(
            "client_id" => $clienteId,
            "client_secret" => $basic,
            "grant_type" => "client_credentials", 
            "scope" => "https://graph.microsoft.com/.default"
            );

        //$apiAcceso = ApisAcceso::where("cliente", "=", $cliente)->where("nombre", "=", $nombreApi)->first();
        $apiAcceso = ApisAcceso::find($accesoApiId);
        $expired_at = (!empty($apiAcceso)) ? $apiAcceso->expired_at : NULL;
        $access_token = (!empty($apiAcceso)) ? $apiAcceso->access_token : NULL;
        $expired_at = (!empty($apiAcceso)) ? \Carbon\Carbon::parse($apiAcceso->expired_at) : NULL;
        $access_token = (!empty($apiAcceso)) ? $apiAcceso->access_token : NULL;
        $fechaActual = NOW();        

        if( (empty($apiAcceso)) || ($expired_at->isBefore($fechaActual)) )
        {

            $response = Http::asForm()->post($ApiExternaUrl, $datos);

            $info = json_decode($response);
            $token_type = $info->token_type;//"Bearer"
            $expires_in = $info->expires_in-120;//3599
            $ext_expires_in = $info->ext_expires_in;//3599
            $access_token = $info->access_token; 
            $expired_at = NOW()->addSecond($expires_in);

            if(empty($apiAcceso))
            {
                $apiAcceso = ApisAcceso::create([
                    'cliente' => $cliente,
                    'nombre' => $nombreApi,
                    'token_type' => $token_type,
                    'expires_in' => $expires_in,
                    'ext_expires_in' => $ext_expires_in,
                    'access_token' => $access_token,
                    'expired_at' => $expired_at
                ]);
            }else
            {
                ApisAcceso::where("id", "=", $apiAcceso->id)->update([
                    'token_type' => $token_type,
                    'expires_in' => $expires_in,
                    'ext_expires_in' => $ext_expires_in,
                    'access_token' => $access_token,
                    'expired_at' => $expired_at
                ]);
            }
        }

        return $access_token;

    }    

}
