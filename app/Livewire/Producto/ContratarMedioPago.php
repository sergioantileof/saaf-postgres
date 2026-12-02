<?php

namespace App\Livewire\Producto;

use App\Models\Flujo;
use App\Models\MedioPago;
use App\Models\ProductosPlan;
use App\Models\ProductosPlanesDetalle;
use App\Models\SuscripcionesMediosPago;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ContratarMedioPago extends Component
{
    public $productoPlan;
    public $productosPlanesDetalles;
    public $mediosPagos;
    public $user;

    public $slug;
    public $userId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $planId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $empresaId;

    public $precio;
    public $dia_cobro;

    public $email;
    public $userNombre;

    public $medioPago;
    public $periodicidad;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $flujoId;
    public $flujoCiclo;

    public function mount()
    {

        $this->mediosPagos = MedioPago::where("estado_id", "=", 1)->where("flujo_producto", "=", "1")->get();

        $this->user = User::find($this->userId);
        $this->userId = $this->user->id;
        $this->empresaId = $this->user->empresa_id;
        $this->userNombre = $this->user->fullName;
        $this->email = $this->user->email;

        $this->productoPlan = ProductosPlan::where("slug", "=", $this->slug)->first();
        $this->planId = $this->productoPlan->id;
        $this->precio = $this->productoPlan->precio;

        $this->productosPlanesDetalles = ProductosPlanesDetalle::with(['productoDetalle'])->where("producto_plan_id", "=", $this->planId)->where("mostrar", "=", '1')->get();

        $flujoUser = Flujo::select("id", "ciclo")->where("user_id", "=", $this->userId)->where("titulo", "=", "contratación")->first();
        $this->flujoId = (int) (!empty($flujoUser)) ? $flujoUser->id : 0;
        $this->flujoCiclo = (int) (!empty($flujoUser)) ? $flujoUser->ciclo : 0;

    }

    public function registrarMedioPago()
    {

        $this->validate([
            'periodicidad' => ['required'],
            'dia_cobro' => ['required'],
            'medioPago' => ['required']
        ]);

        $suscripcion = SuscripcionesMediosPago::create([
            'periodicidad' => $this->periodicidad,
            'moneda' => 'uf',
            'monto' => $this->precio,
            'dia_cobro' => $this->dia_cobro,
            'fecha_inicio' => NOW(),
            'producto_plan_id' => $this->planId,
            'medio_pago_id' => $this->medioPago,
            'user_id' => $this->userId,
            'empresa_id' => $this->empresaId,
            'estado_id' => 2,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $suscripcionId = $suscripcion->id;

        Flujo::where("id", "=", $this->flujoId)->update(['ciclo' => 4, 'updated_at' => NOW()]);
        
        redirect()->route('transbank.redireccionar', [$this->userId, $suscripcionId]);

    }

    public function render()
    {
        return view('livewire.producto.contratar-medio-pago');
    }
}
