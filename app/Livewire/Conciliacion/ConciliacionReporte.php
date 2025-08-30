<?php

namespace App\Livewire\Conciliacion;

use App\Class\BrevoComunicacion;
use App\Exports\CreditosExportar;
use App\Http\Controllers\ConciliacionController;
use App\Mail\EnvioDerivacionMasivaConciliacionMailable;
use App\Models\Banco;
use App\Models\BitacoraTipo;
use App\Models\Caja;
use App\Models\Cartola;
use App\Models\Cobro;
use App\Models\Credito;
use App\Models\Debito;
use App\Models\Estado;
use App\Models\GlosaHistorico;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class ConciliacionReporte extends Component
{
    use WithPagination;

    //Variables del form de búsqueda
    public $buscarAvanzado;
    public $formBusqueda = [];

    public $filtrarUsuario = true;
    public $glosaF;
    public $fecha_inicioF;
    public $fecha_finF;
    public $bancoF;
    public $cuentaF;
    public $rutF;
    public $estadoF;
    public $sucursalF;
    public $sucursal1F; 
    public $ctas_ctesF = []; 

    //Indica el proceso que se ejecutará para generar el Modal
    public $proceso;

    //Variables para las búsquedas de la tabla
    #[Url(as: 'r', except: '')]
    public $rut = '';
    
    #[Url(as: 'c', except: '')]
    public $cta_cte = '';
    
    #[Url(as: 'e', except: '')]
    public $estado = '4';
    
    #[Url(as: 'f', except: '')]
    public $fecha = '';
    
    #[Url(as: 'm', except: '')]
    public $monto = '';
    
    #[Url(as: 'g', except: '')]
    public $glosa = '';

    #[Url(as: 'b', except: '')]
    public $banco = '';
    
    #[Url(as: 'ba', except: '')]
    public $bancoAbreviado = '';
    
    #[Url(as: 'ff', except: '')]
    public $fecha_fin = '';
    
    #[Url(as: 's1', except: '')]
    public $sucursal1 = '';
    
    #[Url(as: 's', except: '')]
    public $sucursal = '';

    #[Url(as: 'ca', except: '')]
    public $cargo_abono = '';

    #[Url(as: 'cc', except: '')]
    public $ctas_ctes = [];    

    public $registrosPaginas = 25;
    public $caja;
    public $user;
    public $nominas;
    public $empresa_id;
    public $texto;

    public function mount()
    {

        $this->user = Auth::user();
        $this->nominas = Cobro::where("cobros.empresa_id", $this->user->empresa_id)->get();
        $this->caja = Caja::where("cajas.user_id", $this->user->id)->where("cajas.estado_id", 8)->first();
    }

    public function filtroAvanzado()
    {

        $this->banco = (!empty($this->bancoF)) ? $this->bancoF : '';
        $this->cta_cte = (!empty($this->cuentaF)) ? $this->cuentaF : '';
        $this->rut = (!empty($this->rutF)) ? $this->rutF : '';
        $this->glosa = (!empty($this->glosaF)) ? $this->glosaF : '';
        $this->fecha = (!empty($this->fecha_inicioF)) ? $this->fecha_inicioF : '';
        $this->fecha_fin = (!empty($this->fecha_finF)) ? $this->fecha_finF : '';
        if(!empty($this->fecha_finF) && empty($this->fecha_inicioF))
        {
            $this->fecha = $this->fecha_finF;
        }
        $this->estado = (!empty($this->estadoF)) ? $this->estadoF : $this->estado;
        $this->sucursal = (!empty($this->sucursalF)) ? $this->sucursalF : '';
        $this->sucursal1 = (!empty($this->sucursal1F)) ? $this->sucursal1F : '';
        $this->ctas_ctes = (!empty($this->ctas_ctesF)) ? $this->ctas_ctesF : '';
        $this->reset(['bancoF', 'cuentaF', 'rutF', 'glosaF', 'fecha_inicioF', 'fecha_finF', 'estadoF', 'sucursalF',  'sucursal1F', 'ctas_ctesF']);
        $this->dispatch('cerrarModalFiltros');
    }

    public function exportarExcel()
    {

        $nombreArchivo = 'Reporte_Créditos_'.date("YmdHis").'.xlsx';

        $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
                            ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
                            ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
                            ->leftJoin("rendiciones", "rendiciones.credito_id", "creditos.id")
                            ->select(
                                "creditos.*",
                                "estados.titulo",
                                "bancos.abreviado",
                                "rendiciones.fecha_rendicion",
                                "rendiciones.nro_deposito",
                            )
                            ->where("creditos.empresa_id", $this->empresa_id)
                            ->when(!empty($this->bancoAbreviado), fn ($query) => 
                                $query->where("bancos.abreviado", "=", $this->bancoAbreviado)
                            )
                            ->when(($this->filtrarUsuario), fn ($query) => 
                                $query->where("creditos.user_id", "=", $this->user->id)
                            )
                            ->when(!empty($this->cargo_abono), fn ($query) => 
                                $query->where("creditos.cargo_abono", "=", $this->cargo_abono)
                            )
                            ->when(!empty($this->rut), fn ($query) => 
                                $query->where("creditos.rut", "like", "%$this->rut%")
                            )
                            ->when(!empty($this->cta_cte), fn ($query) => 
                                $query->where("creditos.cta_cte", "=", $this->cta_cte)
                            )
                            ->when(!empty($this->ctas_ctes), fn ($query) => 
                                $query->whereIn("creditos.cta_cte", $this->ctas_ctes)
                            )
                            ->when(!empty($this->estado), fn ($query) => 
                                $query->where("creditos.estado_id", "=", $this->estado)
                            )
                            ->when(!empty($this->monto), fn ($query) => 
                                $query->where("creditos.monto", "=", $this->monto)
                            )
                            ->when(!empty($this->glosa), fn ($query) => 
                                $query->where("creditos.descripcion_movimiento", "like", "%$this->glosa%")
                            )
                            ->when(!empty($this->banco), fn ($query) => 
                                $query->where("bancos.id", "=", $this->banco)
                            )
                            ->when(!empty($this->sucursal), fn ($query) => 
                                $query->where("creditos.sucursal", "like", "%$this->sucursal%")
                            )
                            ->when(!empty($this->sucursal1F), fn ($query) => 
                                $query->where("creditos.sucursal_1", "like", "%$this->sucursal1F%")
                            )
                            ->when(!empty($this->fecha) && !empty($this->fecha_fin), fn ($query) => 
                                $query->where("creditos.fecha", ">=", $this->fecha)->where("creditos.fecha",  "<=", $this->fecha_fin)
                            )
                            ->when(!empty($this->fecha) && empty($this->fecha_fin), fn ($query) => 
                                $query->where("creditos.fecha", "=", $this->fecha)
                            )
                            ->get();
        
        return Excel::download(new CreditosExportar($creditos), $nombreArchivo);

    }

    public function render()
    {
        $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
                                ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
                                ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
                                ->select(
                                    "creditos.*",
                                    "estados.titulo",
                                    "bancos.abreviado",
                                    DB::Raw("
                                                (SELECT 
                                                    COUNT(c.id) 
                                                FROM creditos c 
                                                WHERE c.descripcion_movimiento = creditos.descripcion_movimiento 
                                                AND c.estado_id IN(4) 
                                                GROUP BY c.descripcion_movimiento) as cantidad
                                            "),
                                )
                                ->where("creditos.empresa_id", $this->empresa_id)
                                ->when(!empty($this->bancoAbreviado), fn ($query) => 
                                    $query->where("bancos.abreviado", "=", $this->bancoAbreviado)
                                )
                                ->when(($this->filtrarUsuario), fn ($query) => 
                                    $query->where("creditos.user_id", "=", $this->user->id)
                                )
                                ->when(!empty($this->cargo_abono), fn ($query) => 
                                    $query->where("creditos.cargo_abono", "=", $this->cargo_abono)
                                )
                                ->when(!empty($this->rut), fn ($query) => 
                                    $query->where("creditos.rut", "like", "%$this->rut%")
                                )
                                ->when(!empty($this->cta_cte), fn ($query) => 
                                    $query->where("creditos.cta_cte", "=", $this->cta_cte)
                                )
                                ->when(!empty($this->ctas_ctes), fn ($query) => 
                                    $query->whereIn("creditos.cta_cte", $this->ctas_ctes)
                                )
                                ->when(!empty($this->estado), fn ($query) => 
                                    $query->where("creditos.estado_id", "=", $this->estado)
                                )
                                ->when(!empty($this->monto), fn ($query) => 
                                    $query->where("creditos.monto", "=", $this->monto)
                                )
                                ->when(!empty($this->glosa), fn ($query) => 
                                    $query->where("creditos.descripcion_movimiento", "like", "%$this->glosa%")
                                )
                                ->when(!empty($this->banco), fn ($query) => 
                                    $query->where("bancos.id", "=", $this->banco)
                                )
                                ->when(!empty($this->sucursal), fn ($query) => 
                                    $query->where("creditos.sucursal", "like", "%$this->sucursal%")
                                )
                                ->when(!empty($this->sucursal1F), fn ($query) => 
                                    $query->where("creditos.sucursal_1", "like", "%$this->sucursal1F%")
                                )
                                ->when(!empty($this->fecha) && !empty($this->fecha_fin), fn ($query) => 
                                    $query->where("creditos.fecha", ">=", $this->fecha)->where("creditos.fecha",  "<=", $this->fecha_fin)
                                )
                                ->when(!empty($this->fecha) && empty($this->fecha_fin), fn ($query) => 
                                    $query->where("creditos.fecha", "=", $this->fecha)
                                )
                                //->latest()
                                //->toSql();
                                ->paginate($this->registrosPaginas);

        $infoBancos = Banco::all();
        $infoCuentas = Cartola::leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")->select("cartolas.cta_cte", "bancos.abreviado")->orderBy("bancos.abreviado", "ASC")->get();
        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "credito")
                                        ->get();
        $sucursales = Credito::select(DB::Raw("DISTINCT creditos.sucursal as sucursal"))
                                        ->get(); 
        $matrizSucursales = Credito::select(DB::Raw("DISTINCT creditos.sucursal_1 as sucursal_1"))
                                        ->get();

        return view('livewire.conciliacion.conciliacion-reporte')
                            ->with('infoBancos', $infoBancos)
                            ->with('infoCuentas', $infoCuentas)
                            ->with('creditos', $creditos)
                            ->with('infoEstados', $infoEstados)
                            ->with('sucursales', $sucursales)
                            ->with('matrizSucursales', $matrizSucursales);
    }
}
