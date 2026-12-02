<?php

namespace App\Livewire\Subnomina;

use App\Models\ColumnaNomina;
use App\Models\Deuda;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DebitoDetalle extends Component
{
    public int $cobro_id;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $subnomina_id;

    public ?string $rut;
    public string $contrato;
    public string $periodo;

    protected $listeners = [
        'actualizaDeudaTable' => 'mount'
    ];

    public function mount()
    {

    }

    public function render()
    {

        $columnaNominas = ColumnaNomina::getColunaNominaGrilla($this->cobro_id);

        $matrizTitulos = [];
        $matrizColumnas = [];

        foreach($columnaNominas as $columnaNomina)
        {
            $matrizTitulos[] = $columnaNomina->titulo;
            $matrizColumnas[] = $columnaNomina->nombre;
        }

        $deudas = Deuda::where('cobro_id', '=', $this->cobro_id)
                                ->where('rut', '=', $this->rut)
                                ->where('poliza', '=', $this->contrato)
                                ->where('periodo', '=', $this->periodo)
                                ->where('subnomina_id', '=', $this->subnomina_id)
                                ->get();

        return view('livewire.subnomina.debito-detalle-table', compact('deudas', 'matrizTitulos', 'matrizColumnas'));
    }    

}
