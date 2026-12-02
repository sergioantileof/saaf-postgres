<?php

namespace App\Livewire\Deuda;

use App\Helpers\Rut;
use App\Models\Banco;
use App\Models\Cliente;
use App\Models\Deuda;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\Locked;

class DeudaCreateMandatoBancario extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idDeuda;
    public $deuda;
    public $bancos;

    public $cuenta;
    public $banco;
    public $tipo_cuenta;
    public $existeArchivo = false;
    public $rutaGuardar = NULL;

    public function mount()
    {
        $this->deuda = Deuda::find($this->idDeuda);
        $this->bancos = Banco::all();
    }

    public function generarMandatoBancario()
    {

        $ruta = public_path('mandatos/');
        $deudas = Deuda::select("identificador")->where("rut", "=", $this->deuda->rut)->where("cobro_id", "=", $this->deuda->cobro_id)->get();

        $cuenta = $this->cuenta;
        $tipo_cuenta = $this->tipo_cuenta;
        $cliente = $this->deuda->razon_social;
        $rut = $this->deuda->rut;
        $dv = $this->deuda->dv;
        $banco = $this->banco;

        $archivo = 'Mandato-Bancario-Rut-'.$rut.'.pdf';
        $this->rutaGuardar = $ruta.$archivo;

        $datos['numero_cuenta'] = $cuenta;
        $datos['tipo_cuenta'] = $tipo_cuenta;
        $datos['cliente'] = $cliente;
        $datos['rut'] = $rut;
        $datos['dv'] = (empty($dv)) ? Rut::obtieneDv($rut) : $dv;
        $datos['banco'] = $banco;

        $datos['d'] = date("d");
        $datos['m'] = date("m");
        $datos['a'] = date("Y");
    
        $datos['identificador1'] = (isset($deudas[0]->identificador)) ? $deudas[0]->identificador : NULL;
        $datos['identificador2'] = (isset($deudas[1]->identificador)) ? $deudas[1]->identificador : NULL;
        $datos['identificador3'] = (isset($deudas[2]->identificador)) ? $deudas[2]->identificador : NULL;
    
        view()->share('datos', $datos);
        $pdf = Pdf::loadView("web.pdf.mandato_bancario");
        $pdf->setPaper('Letter');
        $pdf->save($this->rutaGuardar);

        $this->existeArchivo = file_exists($this->rutaGuardar);
        $this->render();
        
    }

    public function descargarMandatoBancarioPDF()
    {
        return response()->download($this->rutaGuardar);
    }

    public function render()
    {
        return view('livewire.deuda.deuda-create-mandato-bancario');
    }
}
