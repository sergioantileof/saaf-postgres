<?php

namespace App\Livewire\MedioPago;

use App\Class\BrevoComunicacion;
use App\Class\EmailEnviosClass;
use App\Class\TipoDato;
use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Configuracion;
use App\Models\Suscripcion;
use App\Models\SuscripcionesDocumento;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Locked;

class EpacPaso3 extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $medioPagoClienteId;
    public object $medioPagoCliente;
    public string $appCliente;
    public string $appLogoCliente;
    public array $configuraciones;

    public function mount()
    {
        $this->appCliente = config('app.cliente');
        $this->appLogoCliente = asset('assets/images/brand-logos/'.config('app.logo_cliente'));
        $this->medioPagoCliente = ClienteMedioPago::with(['estado', 'medio_pago', 'cliente', 'suscripcion'])->where("id", "=", $this->medioPagoClienteId)->first();

        $configuraciones = Configuracion::where("grupo", "=", "suscripcion_venta")->where("subgrupo", "=", "form_termino")->get();

        foreach($configuraciones as $configuracion)
        {
            $atributo = $configuracion->atributo;
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $this->configuraciones[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        $estadoId = 16;//Iniciado
        $comentario = 'Inicializa ePAC paso 3';
        $medioPagoClienteId = $this->medioPagoCliente->id;
        $clienteId = $this->medioPagoCliente->cliente->id;
        $suscripcionId = $this->medioPagoCliente->suscripcion->id;
        Cliente::where("id", "=", $clienteId)->update(['estado_id' => $estadoId]);
        ClienteMedioPago::where("id", "=", $medioPagoClienteId)->update(['estado_id' => $estadoId, 'comentario' => $comentario]);
        Suscripcion::where("id", "=", $suscripcionId)->update(['estado_id' => $estadoId]);

    }

    public function enviarRespuestas()
    {
        $medioPagoClienteId = $this->medioPagoCliente->id;
        $clienteId = $this->medioPagoCliente->cliente->id;
        $suscripcionId = $this->medioPagoCliente->suscripcion->id;

        /****************** LÓGICA DEL PROCESO CUANDO FINALIZA EL EPAC ********************************/
        $estadoId = 7;//Finalizado
        $comentario = 'Finaliza proceso ePAC';
        $medioPagoClienteId = $this->medioPagoCliente->id;
        $clienteId = $this->medioPagoCliente->cliente->id;
        $suscripcionId = $this->medioPagoCliente->suscripcion->id;
        Cliente::where("id", "=", $clienteId)->update(['estado_id' => $estadoId]);
        ClienteMedioPago::where("id", "=", $medioPagoClienteId)->update(['estado_id' => $estadoId, 'comentario' => $comentario]);
        Suscripcion::where("id", "=", $suscripcionId)->update(['estado_id' => $estadoId]);

        $medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion', 'medio_pago'])->where("id", "=", $this->medioPagoClienteId)->first();
        $nombres = Str::ucfirst($medioPagoCliente->cliente->nombres);
        $paterno = Str::ucfirst($medioPagoCliente->cliente->apellidos);
        $materno = Str::ucfirst($medioPagoCliente->cliente->apellido_materno);
        $nombreCompleto = $nombres . ' ' . $paterno . ' ' . $materno;
        $medioPagoTitulo = $medioPagoCliente->medio_pago->titulo;
        $monto = $medioPagoCliente->monto;
        $email = $medioPagoCliente->cliente->contactosEmails[0]->valor;

        if(!empty($email) && preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email))
        {
            EmailEnviosClass::procesarEmailSuscripcionTerrmino($email, $nombreCompleto, $medioPagoTitulo, $monto, $this->configuraciones['templateIdTermino'], $this->configuraciones['emailAsuntoTermino'], $this->appLogoCliente, $this->appCliente);
        }

        return redirect()->route('mediopago.comprobante', [$medioPagoClienteId, $clienteId, $suscripcionId]);

    }

    public function render()
    {
        return view('livewire.medio-pago.epac-paso3');
    }
}
