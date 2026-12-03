<?php

namespace App\Livewire\Conciliacion;

use App\Http\Controllers\ConciliacionController;
use App\Models\Caja;
use App\Models\ComprobanteDetalle;
use App\Models\ComprobanteEncabezado;
use App\Models\Credito;
use App\Models\Estado;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class ComprobanteTable extends Component
{

    use WithPagination, VerificaPermisos;

    public ?Caja $caja;
    public ?User $user;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $caja_id;
    public bool $forzarCierre = false;

    //Variables para las búsquedas de la tabla
    #[Url(as: 'r', except: '')]
    public string $rut = '';
    #[Url(as: 'c', except: '')]
    public string $cta_cte = '';
    #[Url(as: 'e', except: NULL)]
    public int $estado = 11;
    #[Url(as: 'f', except: '')]
    public string $fecha = '';
    #[Url(as: 'm', except: '')]
    public string $monto = '';
    #[Url(as: 'g', except: '')]
    public string $glosa = '';
    #[Url(as: 'b', except: '')]
    public string $banco = '';
    #[Url(as: 'ff', except: '')]
    public string $fecha_fin = '';
    #[Url(as: 's1', except: '')]
    public string $sucursal1 = '';
    #[Url(as: 's', except: '')]
    public string $sucursal = '';

    public int $registrosPaginas = 30;
    public array $selectedIds = [];
    public ?int $total_debito = 0;
    public ?int $total_credito = 0;
    public ?int $total_diferencia = 0;

    public $comprobanteEncabezado = ComprobanteEncabezado::class;
    public $comprobanteDetalles = ComprobanteDetalle::class;

    public function mount()
    {
        $this->comprobanteEncabezado = NULL;
        $this->comprobanteDetalles = NULL;

        $this->user = Auth::user();
        $this->caja = Caja::where("cajas.user_id", $this->user->id)->where("cajas.estado_id", 8)->first();
        $this->caja_id = (empty($this->caja)) ? 0 : $this->caja->id;

        $comprobantes = ComprobanteEncabezado::where("comprobante_encabezados.user_id", $this->user->id)
                                    ->when(!empty($this->estado), fn ($query) => 
                                        $query->where("comprobante_encabezados.estado_id", "=", $this->estado)
                                    )
                                    ->get();

        foreach($comprobantes as $comprobante)
        {
            if($comprobante->activo)
            {
                array_push($this->selectedIds, $comprobante->id); 
            }
        }

    }

    public function filtroAvanzado()
    {
        $this->dispatch('formModalFiltro');
        $this->render();
    }

    public function verDeralleComprobante(int $id)
    {
        $this->exigirPermiso('recaudacion.comprobante.ver'); // SEGURIDAD: permiso verificado en el servidor

        $this->comprobanteEncabezado = ComprobanteEncabezado::where("id", "=", $id)->first();
        $this->comprobanteDetalles = ComprobanteDetalle::where("encabezado_id", "=", $id)->get();

        $this->dispatch('abrirModalDetalle');

    }

    public function borrarUrl(string $var)
    {
        if($var == 'rut')
        {
            $this->rut = '';
        }elseif($var == 'cta_cte')
        {
            $this->cta_cte = '';
        }elseif($var == 'fecha')
        {
            $this->fecha = '';
        }elseif($var == 'monto')
        {
            $this->monto = '';
        }elseif($var == 'glosa')
        {
            $this->glosa = '';
        }elseif($var == 'estado')
        {
            $this->estado = '';
        }elseif($var == 'fecha_fin')
        {
            $this->fecha_fin = '';
        }elseif($var == 'sucursal')
        {
            $this->sucursal = '';
        }elseif($var == 'sucursal1')
        {
            $this->sucursal1 = '';
        }
    }
    
    public function activar(int $id, int $activo)
    {
        $est = ComprobanteEncabezado::updateActivo($id, $activo);
    }

    public function cerrarCaja(bool $estado)
    {
        $this->exigirPermiso('recaudacion.caja'); // SEGURIDAD: permiso verificado en el servidor

        if( $estado )
        {
            try {
                
                $e = ConciliacionController::storeCierreCaja($this->caja_id, $this->user->id, $this->forzarCierre);

                if( $e )
                {
                    $this->dispatch('eventoRespuesta', titulo: 'El cierre de caja se realizó correctamente');
                }else{
                    $this->dispatch('eventoRespuesta', titulo: 'El cierre de caja no se puedo realizar');
                }

            } catch(Exception $e) {
                
                $this->dispatch('eventoRespuesta', titulo: 'ERROR: ' . $e->getMessage() . ' Archivo: ' . $e->getFile() . ' Línea: ' . $e->getLine());

            }

        }else{
        
            $this->dispatch('eventoCerrarCaja', titulo: 'Estás seguro que quieres cerrar la caja ?');

        }

        return $estado;
    }

    public function reversarComprobante(bool $estado, int $id_encabezado)
    {

        if( $estado )
        {
            try {
                
                $e = ConciliacionController::storeReversaComprobante($id_encabezado);

                if( $e )
                {
                    $this->dispatch('eventoRespuesta', titulo: 'La reversa se realizó correctamente');
                }else{
                    $this->dispatch('eventoRespuesta', titulo: 'La reversa no se pudo ejectar con éxito');
                }

            } catch(Exception $e) {
                
                $this->dispatch('eventoRespuesta', titulo: 'ERROR: hubo un inconveniente.\n\n'.$e->getMessage());

            }

        }else{
        
            $this->dispatch('eventoReversaComprobante', titulo: 'Estás seguro que quieres reversar el comprobante '.$id_encabezado.'?', id: $id_encabezado);

        }

        return 1;
    }

    public function render()
    {

        $comprobantes = ComprobanteEncabezado::where("comprobante_encabezados.user_id", $this->user->id)
                            ->where("comprobante_encabezados.caja_id", $this->caja_id)
                            ->when(!empty($this->estado), fn ($query) => 
                                $query->where("comprobante_encabezados.estado_id", "=", $this->estado)
                            )
                            ->when(!empty($this->rut), fn ($query) => 
                                $query->where("comprobante_encabezados.rut_pagador", "=", $this->rut)
                            )
                            ->when(!empty($this->glosa), fn ($query) => 
                                $query->where("comprobante_encabezados.nombre_pagador", "LIKE", "%".$this->glosa."%")
                            )
                            ->when(!empty($this->monto), fn ($query) => 
                                $query->where("comprobante_encabezados.total_comprobante", "=", $this->monto)
                            )
                            ->paginate($this->registrosPaginas);

        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "credito")
                                        ->get();
        $sucursales = Credito::select(DB::Raw("DISTINCT creditos.sucursal as sucursal"))
                                        ->get(); 
        $matrizSucursales = Credito::select(DB::Raw("DISTINCT creditos.sucursal_1 as sucursal_1"))
                                        ->get();

        $totalComprobantes = ComprobanteEncabezado::select(
                                    DB::Raw("SUM(total_debito) as total_debito"),
                                    DB::Raw("SUM(total_credito) as total_credito")
                            )
                            ->where("comprobante_encabezados.user_id", $this->user->id)
                            ->where("comprobante_encabezados.caja_id", $this->caja_id)
                            ->where("comprobante_encabezados.activo", 1)
                            ->when(!empty($this->estado), fn ($query) => 
                                $query->where("comprobante_encabezados.estado_id", "=", $this->estado)
                            )
                            ->first();

        $this->total_debito = $totalComprobantes->total_debito;
        $this->total_credito = $totalComprobantes->total_credito;
        $this->total_diferencia = ($this->total_debito - $this->total_credito);

        return view('livewire.conciliacion.comprobante-table', compact('comprobantes', 'infoEstados', 'sucursales', 'matrizSucursales'));
    }
}
