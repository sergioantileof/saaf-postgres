<?php

namespace App\Http\Controllers;

use App\Models\Flujo;
use App\Models\SuscripcionesMediosPago;
use App\Models\SuscripcionesToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Transbank\Webpay\Oneclick\MallInscription;

class TransbankController extends Controller
{
    private $apiKey = "579B532A7440BB0C9079DED94D31EA1615BACEB56610332264630D42D0A36B1C";
    private $commerceCode = "597055555541";

    public function redireccionar($userId, $suscripcionId)
    {

        $user = User::find($userId);
        $empresaId = $user->empresa_id;


        $username = $empresaId . $userId . $suscripcionId;
        $email =  $user->email;
        $response_url = route('transbank.respuesta', [$userId, $suscripcionId]);

        $mallInscription = MallInscription::buildForIntegration($this->apiKey, $this->commerceCode);
        $response = $mallInscription->start($username, $email, $response_url);

        $token = $response->getToken();
        $urlWebpay = $response->getUrlWebpay();

        echo '<form method="post" id="formSuscripcion" action="'.$urlWebpay.'">';
        echo '<input type="hidden" name="TBK_TOKEN" value="'.$token.'" />';
        echo '<input type="submit" value="Ir a pagar" />';
        echo '</form>';
        echo '<script>';
        echo 'document.forms["formSuscripcion"].submit()';
        echo '</script>';

    }

    public function respuesta($userId, $suscripcionId, Request $request)
    {
        
        $user = User::find($userId);
        $empresaId = $user->empresa_id;

        $flujoUser = Flujo::select("id", "ciclo")->where("user_id", "=", $userId)->where("titulo", "=", "contratación")->first();
        $flujoId = (int) (!empty($flujoUser)) ? $flujoUser->id : 0;
        $flujoCiclo = (int) (!empty($flujoUser)) ? $flujoUser->ciclo : 0;

        $tbk_token = $request->input('TBK_TOKEN');

        $mallInscription = MallInscription::buildForIntegration($this->apiKey, $this->commerceCode);
        $response = $mallInscription->finish($tbk_token);

        $authorizationCode = $response->getAuthorizationCode();
        $cardType = $response->getCardType();
        $cardNumber = $response->getCardNumber();
        $responseCode = $response->getResponseCode();
        $tbkUser = $response->getTbkUser();


        $suscripcionesToken = SuscripcionesToken::create([
            'codigo_respuesta' => $responseCode,
            'user_tbk' => $tbkUser,
            'codigo_autorizacion' => $authorizationCode,
            'tarjeta_numero' => $cardNumber,
            'tarjeta_tipo' => $cardType,
            'token' => $tbk_token,
            'suscripcion_medio_pago_id' => $suscripcionId,
            'empresa_id' => $empresaId,
            'user_id' => $userId,
            'estado_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $suscripcionTokenId = (!empty($suscripcionesToken)) ? $suscripcionesToken->id : 0;

        Flujo::where("id", "=", $flujoId)->update(['ciclo' => 5, 'updated_at' => NOW()]);
        SuscripcionesMediosPago::where("id", "=", $suscripcionId)->update(["estado_id" => 1]);

        // SEGURIDAD (H-05): enlace firmado y con vencimiento; la ruta exige la firma (middleware "signed").
        return redirect()->to(URL::temporarySignedRoute(
            'transbank.comprobante',
            now()->addHours(2),
            [$userId, $suscripcionId, $suscripcionTokenId]
        ));

    }

    public function comprobante($userId, $suscripcionId, $suscripcionTokenId)
    {
        return view('web.transbank.comprobante', compact('userId', 'suscripcionId', 'suscripcionTokenId'));
    }    
}
