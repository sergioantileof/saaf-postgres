<?php

namespace App\Livewire\Producto;

use App\Helpers\Rut;
use App\Models\Empresa;
use App\Models\Flujo;
use App\Models\ProductosPlan;
use App\Models\User;
use App\Rules\ValidaRutRule;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ContratarEmpresa extends Component
{
    public ProductosPlan $productoPlan;
    public User $user;
    public Empresa $empresa;
    public string $slug;
    public int $userId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $empresaId;

    public string $razonSocial;
    public string $rutDv;
    public string $giro;
    public string $direccion;
    public string $comuna;
    public string $ciudad;

    public string $persona;
    public string $email;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $flujoId;
    public int $flujoCiclo;

    public function mount()
    {
        $this->user = User::find($this->userId);
        $this->productoPlan = ProductosPlan::where("slug", "=", $this->slug)->first();
        
        $this->userId = $this->user->id;
        $this->empresaId = $this->user->empresa_id;
        $this->persona = $this->user->fullName;
        $this->email = $this->user->email;

        $this->empresa = Empresa::find($this->empresaId);

        $flujoUser = Flujo::select("id", "ciclo")->where("user_id", "=", $this->userId)->where("titulo", "=", "contratación")->first();
        $this->flujoId = (int) (!empty($flujoUser)) ? $flujoUser->id : 0;
        $this->flujoCiclo = (int) (!empty($flujoUser)) ? $flujoUser->ciclo : 0;

    }

    public function createEmpresa()
    {
        
        $this->validate([
            'razonSocial' => 'required',
            'rutDv' => ['required', new ValidaRutRule],
            'giro' => 'required',
            'direccion' => 'required',
            'comuna' => 'required',
            'ciudad' => 'required'
        ]);

        $matrizRut = Rut::dividirRut($this->rutDv);
        $rut = $matrizRut['rut'];
        $dv = $matrizRut['dv'];

        $empresa = Empresa::where("id", "=", $this->empresaId)
            ->update([
                'razon_social' => $this->razonSocial,
                'rut' => $rut,
                'dv' => $dv,
                'persona' => $this->persona,
                'email' => $this->email,
                'telefono' => NULL,
                'giro' => $this->giro,
                'direccion' => $this->direccion,
                'ciudad' => $this->ciudad,
                'comuna' => $this->comuna,
                'estado_id' => 1,
                'created_at' => NOW(),
                'updated_at' => NOW(),
            ]);

        if($empresa)
        {
            Flujo::where("id", "=", $this->flujoId)->update(['ciclo' => 3, 'updated_at' => NOW()]);

            redirect()->route('productos.contratar.medio.pago', ['slug' => $this->slug, 'userId' => $this->userId]);

        }else
        {
            $this->dispatch('alerta', titulo: 'La empresa no se pudo registrar, favor intentelo nuevamente.', icono:'error');
        }

    }

    public function render()
    {
        return view('livewire.producto.contratar-empresa');
    }
}
