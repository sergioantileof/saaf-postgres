<?php

namespace App\Livewire\Cliente;

use App\Models\ClienteMedioPago;
use App\Models\Suscripcion;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Transbank\Webpay\Oneclick\MallInscription;
use Livewire\Attributes\Locked;

class Informacion extends Component
{
    #[Url(as: 't', except: '')]
    public $tab = 'clientes';

    public $user;
    public $tbkToken;
    public $suscripcion;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idCMP;
    public $codigoRespuesta;

    public function mount()
    {

        $this->user = Auth::user();

        $this->tbkToken = request()->input('TBK_TOKEN');
        $this->idCMP = request()->input('idCMP');

        if(!empty($this->tbkToken) && !empty($this->idCMP))
        {
            $this->tab = 'medios-de-pagos';

            $suscripcionVerifica = Suscripcion::where("token", "=", $this->tbkToken)->count();

            if($suscripcionVerifica === 0)
            {
                $clienteMedioPago = ClienteMedioPago::with("cliente")->find($this->idCMP);
                $medioPagoId = $clienteMedioPago->id;
                $clienteId = $clienteMedioPago->cliente_id;
                $identificador = $clienteMedioPago->identificador;
                $rut = $clienteMedioPago->cliente->rut;
                $usuario = $medioPagoId . "-" . $clienteId . "-" . $identificador . "-" . $rut;

                $response = (new MallInscription)->finish($this->tbkToken);
                //$cliente_medio_pago_id = $this->idCMP;
                $codigo_autorizacion = $response->getAuthorizationCode();
                $tipo_tarjeta = $response->getCardType();
                $numero_tarjeta = $response->getCardNumber();
                $codigo_respuesta = $response->getResponseCode();//0 = APROBADO ; -1 = RECHAZADO
                $usuario_proveedor = $response->getTbkUser();
                $estado_id = ($codigo_respuesta === 0) ? '1' : '2';
                $this->codigoRespuesta = $codigo_respuesta;

                if($codigo_respuesta === 0)
                {

                    $insert['proveedor'] = 'transbank';
                    //$insert['cliente_medio_pago_id'] = $cliente_medio_pago_id;
                    $insert['codigo_autorizacion'] = $codigo_autorizacion;
                    $insert['tipo_tarjeta'] = $tipo_tarjeta;
                    $insert['numero_tarjeta'] = $numero_tarjeta;
                    $insert['codigo_respuesta'] = $codigo_respuesta;
                    $insert['usuario'] = $usuario;
                    $insert['usuario_proveedor'] = $usuario_proveedor;
                    $insert['token'] = $this->tbkToken;
                    $insert['user_id'] = $this->user->id;
                    $insert['estado_id'] = $estado_id;
                    $insert['created_at'] = NOW();
                    $insert['updated_at'] = NOW();
                    
                    $this->suscripcion = Suscripcion::create($insert);
                }else{
                    $this->suscripcion = NULL;
                }
            }
        }
    }

    public function verTabPage($tab)
    {
        $this->tab = $tab;
    }

    public function render()
    {
        return view('livewire.cliente.informacion');
    }
}
