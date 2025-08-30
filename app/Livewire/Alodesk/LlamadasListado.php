<?php

namespace App\Livewire\Alodesk;

use App\Exports\AloDeskExportar;
use App\Models\AlodeskLlamada;
use App\Models\Auditoria;
use App\Models\AuditoriasConcepto;
use App\Models\AuditoriasDetalle;
use App\Models\Cliente;
use App\Models\Contacto;
use App\Models\Deuda;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class LlamadasListado extends Component
{
    use WithPagination;

    #[Url(as: 'sentido', except: '')]
    public $sentido = '';
    #[Url(as: 'estado', except: '')]
    public $estado = '';
    #[Url(as: 'numero', except: '')]
    public $numero = '';
    #[Url(as: 'fecha', except: '')]
    public $fecha = '';
    #[Url(as: 'fecha_fin', except: '')]
    public $fecha_fin = '';
    #[Url(as: 'agente', except: '')]
    public $agenteCall = '';
    #[Url(as: 'efectiva', except: '')]
    public $llamadaEfectiva = '';
    #[Url(as: 'regPag', except: '')]
    public $registrosPaginas = 20;

    public $contacto;
    public $cliente;
    public $deudas;
    public $numeroBuscado;
    public $idLlamada;
    public $resultadoBase64;
    public $audioResultadoBase64;
    public $uniqueId;
    public $number;
    public $type;
    public $calldate;

    public $idde;

    public $urlPublic;

    public $auditoria;
    public $auditorias;
    public $auditoriasConceptos;

    public $idConcepto = [];
    public $valor = [];
    public $observacion = [];
 
    public $errorMensaje;

    public $cobroId;
    public $user;

    public function mount()
    {
        $this->user = Auth::user();
        $request = Request();
        $this->sentido = (!empty($request->input('sentido'))) ? $request->input('sentido') : '';
        $this->estado = (!empty($request->input('estado'))) ? $request->input('estado') : '';
        $this->idde = !empty($request->input('idde')) ? $request->input('idde') : '';
        $this->numero = !empty($request->input('numero')) ? $request->input('numero') : '';
        $this->fecha = !empty($request->input('fecha')) ? $request->input('fecha') : '';
        $this->agenteCall = !empty($request->input('agente')) ? $request->input('agente') : '';
        $this->fecha_fin = !empty($request->input('fecha_fin')) ? $request->input('fecha_fin') : '';
        $this->llamadaEfectiva = !empty($request->input('efectiva')) ? $request->input('efectiva') : '';
        $this->urlPublic = "https://18.alodesk.io:28080/api/cdr/record/";
        $this->auditorias = Auditoria::where("estado_id", "=", 1)->get();

    }

    public function updating($property, $value)
    {
        $propiedadesFiltros = [
            'sentido',
            'estado',
            'idde',
            'numero',
            'fecha',
            'fecha_fin',
            'registrosPaginas',
        ];

        if( in_array($property, $propiedadesFiltros) ) {
            $this->resetPage();
        }
    }

    public function exportarExcel()
    {
        $nombreArchivo = 'Llamadas';
        $nombreArchivo .= (!empty($this->sentido)) ? '_'.ucwords($this->sentido) : NULL;
        $nombreArchivo .= (!empty($this->estado)) ? '_'.ucwords($this->estado) : NULL;
        $nombreArchivo .= (!empty($this->numero)) ? '_'.ucwords($this->numero) : NULL;
        $nombreArchivo .= (!empty($this->fecha)) ? '_'.ucwords($this->fecha) : NULL;
        $nombreArchivo .= (!empty($this->fecha_fin)) ? '_'.ucwords($this->fecha_fin) : NULL;
        $nombreArchivo .= (!empty($this->agenteCall)) ? '_'.ucwords($this->agenteCall) : NULL;
        $nombreArchivo .= '.xlsx';

        $llamadas = AlodeskLlamada::when(!empty($this->sentido), fn ($query) => 
                                        $query->where("type", "=", $this->sentido)
                                    )
                                    ->when(!empty($this->estado), fn ($query) => 
                                        $query->where("estado", "=", $this->estado)
                                    )
                                    ->when(!empty($this->numero), fn ($query) => 
                                        $query->where("callerId", "LIKE", "%".$this->numero."%")
                                    )
                                    ->when(!empty($this->fecha) && empty($this->fecha_fin), fn ($query) => 
                                        $query->whereBetween("calldate", [$this->fecha.' 00:00:00', $this->fecha.' 23:59:59'])
                                    )
                                    ->when(!empty($this->fecha) && !empty($this->fecha_fin), fn ($query) => 
                                        $query->whereBetween("calldate", [$this->fecha.' 00:00:00', $this->fecha_fin.' 23:59:59'])
                                    )
                                    ->when(!empty($this->agenteCall), fn ($query) => 
                                        $query->where("cs_agent", "=", $this->agenteCall)
                                    )
                                    ->get();
        
        return Excel::download(new AloDeskExportar($llamadas), $nombreArchivo);

    }

    public function formBuscarCliente($numero)
    {
        $this->numeroBuscado = $numero;
        $this->contacto = Contacto::where("valor", "=", $numero)->whereIn("tipo", ["celular", "telefono"])->first();

        if(!empty($this->contacto))
        {
            $this->cliente = Cliente::where("id", "=", $this->contacto->cliente_id)->first();
            $this->deudas = Deuda::where("cliente_id", "=", $this->contacto->cliente_id)->get();

            $this->dispatch('modal', id:'formBuscarClienteModal', estado:'show');
            
        }elseif(empty($this->contacto)){

            $this->cliente = NULL;
            $this->deudas = [];

            $this->dispatch('alerta', titulo:'No existe información de contacto y cliente asociada al número: ' . $this->numeroBuscado);
        }

    }

    public function formReproducirAudio($idLlamada)
    {
        $this->dispatch('removerGrabacion');
        $this->resultadoBase64 = NULL;
        $this->idLlamada = $idLlamada;

        $llamado = AlodeskLlamada::find($idLlamada);

        $this->uniqueId = $llamado->uniqueid;
        //$this->number = $llamado->callerId;
        $this->number = (strlen($llamado->callerId) == 11) ? substr($llamado->callerId, 2, 9) : $llamado->callerId;
        $this->type = $llamado->type;
        $this->calldate = $llamado->calldate;

        $url = $this->urlPublic.$this->uniqueId."/".$this->number;
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        /* set the content type json */
        $headers = [];
        $headers[] = 'Content-Type:application/json';
        $token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzaWQiOjExMTU2LCJlbXByZXNhc0lkIjoxMCwicHJpdmlsZWdpb3MiOlsiY2Fzb3MiLCJzdXBlcnZpc2lvbiIsImxsYW1hZGFzIiwibGxhbWFyIiwiYWxlcnRhcyIsImNvbnRhY3RvcyIsImF1ZGlvcyIsInJlcG9ydGRvd25sb2FkIiwiY2hlY2tiYW4iXSwiaWQiOjE2NiwiaWF0IjoxNzM5NDU5NDM0fQ.mjRa_HXDOOl1GPD7B0vfv3k3zvvzky_eQO5vNjfZ8U0';
        $headers[] = "Authorization: Bearer ".$token;
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($curl);

        if(!empty($result))
        {
            $this->resultadoBase64 .= '<div id="grabacion"><audio controls>';
            $this->resultadoBase64 .= '<source src="data:audio/ogg;base64,'.base64_encode($result).'" type="audio/ogg">';
            $this->resultadoBase64 .= 'Su navegador no soporta este tipo de audio.';
            $this->resultadoBase64 .= '</audio></div>';
            $this->dispatch('modal', id:'formReproducirAudioModal', estado:'show');
            
        }elseif(empty($result)){

            $this->dispatch('alerta', titulo:'No existe información para reproducir el audio solicitado.');
        }

    }

    public function formAuditoriaLlamado($idLlamada)
    {
        $this->reset(['audioResultadoBase64']);
        $this->dispatch('removerGrabacion');

        $this->audioResultadoBase64 = NULL;
        $this->idLlamada = $idLlamada;
        $this->uniqueId = NULL;
        $this->number = NULL;

        $llamado = AlodeskLlamada::find($idLlamada);

        $this->uniqueId = $llamado->uniqueid;
        $this->number = (strlen($llamado->callerId) == 11) ? substr($llamado->callerId, 2, 9) : $llamado->callerId;
        $this->type = $llamado->type;
        $this->calldate = $llamado->calldate;

        $contacto = Contacto::where("valor", "=", $this->number)->first();

        if(!empty($contacto))
        {
            $this->cobroId = $contacto->cobro_id;
            $this->auditoria = Auditoria::where("cobro_id", "=", $this->cobroId)->first();
            $this->auditoriasConceptos = AuditoriasConcepto::where("auditoria_id", "=", $this->auditoria->id)->get();
        }

        $url = $this->urlPublic.$this->uniqueId."/".$this->number;


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        $headers = [];
        $headers[] = 'Content-Type:application/json';
        $token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzaWQiOjExMTU2LCJlbXByZXNhc0lkIjoxMCwicHJpdmlsZWdpb3MiOlsiY2Fzb3MiLCJzdXBlcnZpc2lvbiIsImxsYW1hZGFzIiwibGxhbWFyIiwiYWxlcnRhcyIsImNvbnRhY3RvcyIsImF1ZGlvcyIsInJlcG9ydGRvd25sb2FkIiwiY2hlY2tiYW4iXSwiaWQiOjE2NiwiaWF0IjoxNzM5NDU5NDM0fQ.mjRa_HXDOOl1GPD7B0vfv3k3zvvzky_eQO5vNjfZ8U0';
        $headers[] = "Authorization: Bearer ".$token;
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($curl);

        if(!empty($result) && !empty($this->auditoriasConceptos))
        {
            foreach($this->auditoriasConceptos as $a => $auditoriaConcepto)
            {
                $this->idConcepto[$a] = $auditoriaConcepto->id;
                $this->valor[$a] = NULL;
                $this->observacion[$a] = NULL;
            }
           
            $this->audioResultadoBase64 .= '<div id="grabacion"><audio controls>';
            $this->audioResultadoBase64 .= '<source src="data:audio/ogg;base64,'.base64_encode($result).'" type="audio/ogg">';
            $this->audioResultadoBase64 .= 'Su navegador no soporta este tipo de audio.';
            $this->audioResultadoBase64 .= '</audio></div>';

            unset($headers);

            $this->dispatch('modal', id:'formAuditarLlamadaModal', estado:'show');


            
        }elseif(empty($result))
        {

            $this->dispatch('alerta', titulo:'No existe información para reproducir el audio solicitado.');
        }

    }

    public function createAuditoria()
    {
        $errores = 0;
        $idConceptos = $this->idConcepto;
        $valores = $this->valor;
        $observaciones = $this->observacion;

        foreach($idConceptos as $a => $idConcepto)
        {
            if(empty($valores[$a]))
            {
                $errores++;
            }
        }

        if($errores == 0)
        {
            foreach($idConceptos as $a => $idConcepto)
            {
                AuditoriasDetalle::create([
                    'clave' => $this->number,
                    'valor' => $valores[$a],
                    'observacion' => $observaciones[$a],
                    'sentido' => $this->type,
                    'auditoria_concepto_id' => $idConcepto,
                    'auditoria_id' => $this->auditoria->id,
                    'estado_id' => 1,
                    'cobro_id' => $this->cobroId,
                    'user_id' => $this->user->id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
            }

            AlodeskLlamada::where("id", "=", $this->idLlamada)->update(['auditada' => '1', 'auditada_fecha' => NOW()]);

            $this->reset(['resultadoBase64', 'idConcepto', 'valor', 'observacion', 'cobroId', 'auditoria', 'auditoriasConceptos', 'idLlamada', 'uniqueId', 'number', 'type', 'calldate']);
            $this->dispatch('modal', id:'formAuditarLlamadaModal', estado:'hide');
            $this->dispatch('alerta', titulo:'Se agregó correctamente la auditoría.', icono:'success');

        }elseif($errores > 0)
        {
            
            $this->reset(['resultadoBase64', 'idConcepto', 'valor', 'observacion', 'cobroId', 'auditoria', 'auditoriasConceptos', 'idLlamada', 'uniqueId', 'number', 'type', 'calldate']);            
            $this->dispatch('modal', id:'formAuditarLlamadaModal', estado:'hide');
            $this->dispatch('alerta', titulo:'No se agregó la auditoría debido a que faltaban conceptos por llenar, intentalo nuevamente.', icono:'error');
        }

    }

    public function render()
    {
        $estados = AlodeskLlamada::select("estado")->distinct("estado")->orderBy("estado", "ASC")->get();
        $agentes = AlodeskLlamada::select("cs_agent")->distinct("cs_agent")->orderBy("cs_agent", "ASC")->get();

        $llamadas = AlodeskLlamada::when(!empty($this->sentido), fn ($query) => 
                                        $query->where("type", "=", $this->sentido)
                                    )
                                    ->when(!empty($this->estado), fn ($query) => 
                                        $query->where("estado", "=", $this->estado)
                                    )
                                    ->when(!empty($this->numero), fn ($query) => 
                                        $query->where("callerId", "LIKE", "%".$this->numero."%")
                                    )
                                    ->when(!empty($this->fecha) && empty($this->fecha_fin), fn ($query) => 
                                        $query->whereBetween("calldate", [$this->fecha.' 00:00:00', $this->fecha.' 23:59:59'])
                                    )
                                    ->when(!empty($this->fecha) && !empty($this->fecha_fin), fn ($query) => 
                                        $query->whereBetween("calldate", [$this->fecha.' 00:00:00', $this->fecha_fin.' 23:59:59'])
                                    )
                                    ->when(!empty($this->agenteCall), fn ($query) => 
                                        $query->where("cs_agent", "=", $this->agenteCall)
                                    )
                                    ->orderBy("calldate", "DESC")
                                    ->paginate($this->registrosPaginas);

        return view('livewire.alodesk.llamadas-listado', compact('llamadas', 'estados', 'agentes'));
    }
}
