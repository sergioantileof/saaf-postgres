<?php

namespace App\Livewire\Digitacion;

use App\Models\Cobro;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Poliza;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DigitacionCreate extends Component
{

    //Variables para buscar 
    #[Url(as: 're', except: NULL)]
    public string|null $rutEmpresa = NULL;

    #[Url(as: 'pe', except: NULL)]
    public string|null $polizaEmpresa = NULL;

    #[Url(as: 'pols', except: [])]
    public array $selectedPolizas = [];

    public object $polizas;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $id;
    public string $proceso;
    public ?string $rut;

    public function mount(int $id, string $proceso, ?string $rut)
    {
        $this->id = $id;
        $this->proceso = $proceso;
        $this->rut = $rut;

        if( !empty($this->rutEmpresa) || !empty($this->polizaEmpresa) )
        {
            $this->buscarPoliza();
        }

    }

    public function buscarPoliza()
    {
        $rut = NULL;

        $polizaRut = Poliza::select("contratante_rut")->where("codigo", "=", $this->polizaEmpresa)->first();

        if(!empty($polizaRut))
        {
            $rut = $polizaRut->contratante_rut;
        }else
        {
            $rut = $this->rutEmpresa;
        }
        
        $this->polizas = Poliza::where("contratante_rut", "=", $rut)->get();
        $this->render();

    }

    public function render()
    {
        $modoImagen = "visualización";//descarga o visualización
        $user = Auth::user();

        $categorias = ["suscripcion"];

        $nominas = Cobro::whereIn("categoria", $categorias)->get();

        $nomina_id = $nominas[0]->id;
        $periodoActual = date("Y-m-01");
        $user_id = $user->id;
        $empresa_id = $user->empresa_id;

        $matrizCampos = [];
        $matrizTitulos = [];
        $matrizTipoDatos = [];
        $matrizNulos = [];
        $matrizMatrices = [];
        $matrizOrigenes = [];
        $matrizImagenes = [];

        $matrizNuloCol = [];
        $matrizTipoInput = [];
        $matrizEnlacesSQLs = [];
        $insertDeuda = [];
        $deudaNew = NULL;

        if(($this->id == 0) && ($this->proceso === 'titular') && (!empty($this->rut)))
        {

            //Selecciono si existe subnomina para el período
            $subnominaActual = Subnomina::where("cobro_id", $nomina_id)->where("periodo", $periodoActual)->first();
            if( !empty($subnominaActual) )
            {
                $subnomina_id = $subnominaActual->id;
            }else{
                //GENERA LA SUBNOMINA
                $subnomina = Subnomina::create([
                    'periodo' => $periodoActual,
                    'archivo' => "Digitación periodo " . $periodoActual,
                    'cantidad' => NULL,
                    'total' => NULL,
                    'asegurados' => NULL,
                    'empresas' => NULL,
                    'user_id' => $user_id,
                    'cobro_id' => $nomina_id,
                    'empresa_id' => $empresa_id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
                $subnomina_id = $subnomina->id;
            }//FIN if( !empty($subnominaActual) )

            $insertDeuda['key'] = $this->rut;
            $insertDeuda['rut'] = $this->rut;
            $insertDeuda['poliza'] = $this->rut;
            $insertDeuda['estado'] = "por digitar";
            $insertDeuda['estado_id'] = 1;
            $insertDeuda['user_id'] = $user_id;
            $insertDeuda['subnomina_id'] = $subnomina_id;
            $insertDeuda['cobro_id'] = $nomina_id;
            $insertDeuda['empresa_id'] = $empresa_id;
            $insertDeuda['cliente_id'] = NULL;
            $insertDeuda['created_at'] = NOW();
            $insertDeuda['updated_at'] = NOW();
            $deudaNew = Deuda::createDeuda($insertDeuda);
            $id = $deudaNew->id;
        }

        $deuda = Deuda::find($this->id);
        $digitados = Deuda::where("codigo_agrupa", "=", $this->id)->get();
        $cobro_id = $deuda->cobro_id;
        $digitacion = $deuda->digitacion;

        $cobro = Cobro::find($cobro_id);

        $tipoCampos = ["digitacion", "visualizacion"];
        $origen = ["digitacion", "visualizacion"];
        $tipo = "entrada";

        $estado = "por digitar";
        $categoria = $this->proceso;

        // titular, dependiente, beneficiario, baja-titular, baja-dependiente
        $columnasConfig = ColumnaNomina::where("cobro_id", "=", $cobro_id)->where("tipo", "=", $tipo)->whereIn("origen", $origen)->where("proceso", "LIKE", "%$categoria%" )->count();

        if($columnasConfig <= 0)
        {
            Session::flash('mensaje', 'Debe realizar la configuración de los campos a digitar, comuníquese con el administrador.');
            return Redirect()->route('digitacion');

        }

        $columnas = ColumnaNomina::getColunaNominaActivoProceso($cobro_id, "entrada", $tipoCampos, $this->proceso);

        foreach($columnas as $columna)
        {
            array_push($matrizCampos, $columna->nombre);
            array_push($matrizTitulos, $columna->titulo);
            array_push($matrizTipoDatos, $columna->tipo_dato);
            array_push($matrizNulos, $columna->nulo);
            array_push($matrizMatrices, $columna->valor_matriz);
            array_push($matrizOrigenes, $columna->origen);
            array_push($matrizNuloCol, ($columna->esnulo == 'no') ? true : false);
            array_push($matrizTipoInput, $columna->tipo_input);
            array_push($matrizEnlacesSQLs, $columna->enlace_sql);

        }
        
        $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $this->id)->first();

        if($digitacion === "1")
        {
            $detalle = Deuda::select("id", "rut_2", "dv_2", "poliza", "grupo", "cobro_id")->find($this->id);
        }

        if(!empty($deuda->imagen_1)){
            array_push($matrizImagenes, $deuda->imagen_1);
        }
        if(!empty($deuda->imagen_2)){
            array_push($matrizImagenes, $deuda->imagen_2);
        }
        if(!empty($deuda->imagen_3)){
            array_push($matrizImagenes, $deuda->imagen_3);
        }
        if(!empty($deuda->imagen_4)){
            array_push($matrizImagenes, $deuda->imagen_4);
        }

        return view('livewire.digitacion.digitacion-create', compact('modoImagen', 'cobro', 'deuda', 'detalle', 'matrizCampos', 'matrizTitulos', 'matrizTipoDatos', 'matrizNulos', 'matrizMatrices', 'matrizOrigenes', 'matrizImagenes', 'matrizNuloCol', 'matrizTipoInput', 'matrizEnlacesSQLs', 'estado', 'categoria', 'digitados'));
    }
}
