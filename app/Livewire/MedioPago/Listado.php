<?php

namespace App\Livewire\MedioPago;

use App\Class\TipoDato;
use App\Models\ClienteMedioPago;
use App\Models\Configuracion;
use App\Traits\DiscoConexion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Listado extends Component
{
    use WithPagination;
    use DiscoConexion;

    #[Url(as: 'c', except: '')]
    public string $cliente = '';

    #[Url(as: 'r', except: '')]
    public string $rutDv = '';

    public int $registrosPagina = 20;
    public object $user;

    public string $urlVerQR;
    public object $clienteMedioPagoList;
    public object $clienteDetalle;

    public array $configuraciones;

    public function mount()
    {
        $this->user = Auth::user();
        $configuraciones = Configuracion::where("grupo", "=", "suscripcion_venta")->where("subgrupo", "=", "form_inicial")->get();

        foreach($configuraciones as $configuracion)
        {
            $atributo = $configuracion->atributo;
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $this->configuraciones[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
        }

    }

    public function verQR($medioPagoClienteId)
    {
        $clienteMedioPago = ClienteMedioPago::with(['cliente', 'estado', 'medio_pago', 'suscripcion', 'pagable'])->where("id", "=", $medioPagoClienteId)->first();

        if(!empty($clienteMedioPago))
        {

            $disk = Storage::class;
            $respuestaDisco = $this->getDiscoById($this->configuraciones['discoId']);
            $disk = $respuestaDisco['disk'];
            $rutaDisco = $respuestaDisco['ruta'];
            $estadoDisco = $respuestaDisco['estado'];
            $mensajeDisco = $respuestaDisco['mensaje'];
        
            $clienteId = $clienteMedioPago->cliente->id;
            $QrImagen = $rutaDisco.$medioPagoClienteId."-".$clienteId.".png";

            $QrImagenUrl = $disk->temporaryUrl($QrImagen, now()->addHour());    

            if($disk->exists($QrImagen))
            {

                $this->urlVerQR = $QrImagenUrl;
                $this->dispatch('modal', id: 'formVerQR', estado: 'show');
            }else
            {

                $this->dispatch('alerta', titulo: 'No se puede visualizar el código QR', icono: 'error');
            
            }

        }else
        {

            $this->dispatch('alerta', titulo: 'No se puede visualizar el código QR', icono: 'info');
        
        }

        $this->render();
    }

    public function verDetalle($medioPagoClienteId)
    {

        $clienteMedioPago = ClienteMedioPago::with(['cliente', 'estado', 'medio_pago', 'suscripcion', 'pagable'])->where("id", "=", $medioPagoClienteId)->first();

        if(!empty($clienteMedioPago))
        {

            $this->clienteMedioPagoList = $clienteMedioPago;
            $this->dispatch('modal', id: 'formVerDetalle', estado: 'show');

        }else
        {

            $this->dispatch('alerta', titulo: 'No se puede visualizar el detalle', icono: 'info');
        
        }

        $this->render();

    }

    public function verCliente($medioPagoClienteId)
    {
        $clienteMedioPago = ClienteMedioPago::with(['cliente', 'estado', 'medio_pago', 'suscripcion', 'pagable'])->where("id", "=", $medioPagoClienteId)->first();

        if(!empty($clienteMedioPago))
        {

            $this->clienteDetalle = $clienteMedioPago->cliente;
            $this->dispatch('modal', id: 'formVerCliente', estado: 'show');

        }else
        {

            $this->dispatch('alerta', titulo: 'No se puede visualizar el cliente', icono: 'info');
        
        }

        $this->render();
    }

    public function verCobros($medioPagoClienteId)
    {
        $clienteMedioPago = ClienteMedioPago::with(['cliente', 'estado', 'medio_pago', 'suscripcion', 'pagable'])->where("id", "=", $medioPagoClienteId)->first();

        if(!empty($clienteMedioPago))
        {

            $this->clienteDetalle = $clienteMedioPago->cliente;
            $this->dispatch('modal', id: 'formVerCliente', estado: 'show');

        }else
        {

            $this->dispatch('alerta', titulo: 'No se puede visualizar el cliente', icono: 'info');
        
        }

        $this->render();
    }

    public function generarBusqueda()
    {
        $this->rutDv = $this->rutDv;
        $this->cliente = $this->cliente;
        $this->render();
    }

    public function borrarBusqueda()
    {
        $this->reset('rutDv', 'cliente');
        $this->render();
    }    

    public function render()
    {
        
        $clientesMediosPagos = ClienteMedioPago::with(['cliente', 'estado'])
                                        ->select(
                                            "cliente_medio_pagos.id",
                                            "cliente_medio_pagos.identificador",
                                            "cliente_medio_pagos.dia_cobro",
                                            "cliente_medio_pagos.moneda",
                                            "cliente_medio_pagos.monto",
                                            "clientes.rut",
                                            "clientes.dv",
                                            "clientes.nombres",
                                            "clientes.apellidos",
                                            "clientes.apellido_materno",
                                            "medio_pagos.titulo",
                                            "estados.titulo as estadoTitulo",
                                            )
                                        ->leftJoin("clientes", "clientes.id", "=", "cliente_medio_pagos.cliente_id")
                                        ->leftJoin("medio_pagos", "medio_pagos.id", "=", "cliente_medio_pagos.medio_pago_id")
                                        ->leftJoin("estados", "estados.id", "=", "cliente_medio_pagos.estado_id")
                                        ->where("user_id", "=", $this->user->id)
                                        ->when(!empty($this->rutDv), fn($query) => 
                                            $query->where("clientes.rut", "=", $this->rutDv)
                                        )
                                        ->when(!empty($this->cliente), fn($query) => 
                                            $query->where("clientes.nombres", "LIKE", "%".$this->cliente."%")
                                        )
                                        ->paginate($this->registrosPagina);

        return view('livewire.medio-pago.listado', compact('clientesMediosPagos'));
    }
}
