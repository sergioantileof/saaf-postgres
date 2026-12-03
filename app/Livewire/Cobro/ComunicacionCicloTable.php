<?php

namespace App\Livewire\Cobro;

use App\Models\ComunicacionesCiclo;
use App\Models\Template;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Support\ArchivoSeguro;
use App\Livewire\Concerns\VerificaPermisos;

class ComunicacionCicloTable extends Component
{

    use WithFileUploads, VerificaPermisos;
    
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $comunicacionId;
    public $cobroId;
    public $templates;
    public $comunicacionesCiclos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idComunicacionCiclo;
    public $metodo;
    public $accion;
    public $secuencia;
	public $evento;
    public $estados;
    public $espera_tipo;
 	public $espera_tiempo;
    public $template_id;
	public $asunto;
    public $envio_titulo;
	public $envio_nombre;
    public $respuesta_titulo;
	public $respuesta_nombre;
    public $proveedor;
    public $variables;
    public $variables_origen;
    public $variables_matriz;
    public $estado_id;

    public array $variable_template = [];
    public array $variable_origen = [];
    public array $campos = [];

    public string $templateArchivoContenido;
    public $variablesMatrices;

    public array $archivosAdjuntos;
    public $archivoAdjunto;

    protected $listeners = [
        'actualizaComunicacionCicloTable' => 'mount'
    ];

    protected $rules = [
	    'idComunicacionCiclo' => ['required'],
        'metodo' => ['required'],
        'accion' => ['required'],
        'secuencia' => ['required'],
	    'evento' => ['required'],
        'estados' => ['required_if:evento,leído,"no leído",rebotes'],
        'espera_tipo' => ['required'],
        'espera_tiempo' => ['required_if:espera_tipo,dias,hora'],
        'template_id' => ['required'],
	    'asunto' => ['required'],
        'envio_titulo' => ['required'],
	    'envio_nombre' => ['required'],
        'respuesta_titulo' => ['required'],
	    'respuesta_nombre' => ['required'],
        'proveedor' => ['required'],
        'variables' => ['required'],
        'variables_origen' => ['required_if:variables,1'],
        //'variables_matriz' => ['required'],
        'estado_id' => ['required'],
    ];

    protected $rules1 = [
	    'idComunicacionCiclo' => ['required'],
        'variable_template.*' => ['nullable', 'string'],
        'variable_origen.*' => ['nullable', 'string']
    ];    

    public function mount()
    {
        $this->templates = Template::where("estado_id", "=", 1)->get();
        $this->comunicacionesCiclos = ComunicacionesCiclo::where("comunicacion_id", "=", $this->comunicacionId)->orderBy("secuencia", "asc")->get();
    }

    public function formActualiza($idComunicacionCiclo)
    {
        $this->exigirPermiso('nominas.comunicaciones.modificar'); // SEGURIDAD: permiso verificado en el servidor
        $comunicacionCiclo = ComunicacionesCiclo::find($idComunicacionCiclo);

        $this->idComunicacionCiclo = $idComunicacionCiclo;

        $this->metodo = $comunicacionCiclo->metodo;
        $this->accion = $comunicacionCiclo->accion;
        $this->secuencia = $comunicacionCiclo->secuencia;
        $this->evento = $comunicacionCiclo->evento;
        $this->estados = $comunicacionCiclo->estados;
        $this->espera_tipo = $comunicacionCiclo->espera_tipo;
        $this->espera_tiempo = $comunicacionCiclo->espera_tiempo;
        $this->template_id = $comunicacionCiclo->template_id;
        $this->asunto = $comunicacionCiclo->asunto;
        $this->envio_titulo = $comunicacionCiclo->envio_titulo;
        $this->envio_nombre = $comunicacionCiclo->envio_nombre;
        $this->respuesta_titulo = $comunicacionCiclo->respuesta_titulo;
        $this->respuesta_nombre = $comunicacionCiclo->respuesta_nombre;
        $this->proveedor = $comunicacionCiclo->proveedor;
        $this->variables = $comunicacionCiclo->variables;
        $this->variables_origen = $comunicacionCiclo->variables_origen;
        $this->estado_id = $comunicacionCiclo->estado_id;

        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'show');
    }

    public function modificarCobroComunicacion()
    {

        $this->validate($this->rules);

        ComunicacionesCiclo::where("id", "=", $this->idComunicacionCiclo)
            ->update([
                'secuencia' => $this->secuencia,
                'metodo' => $this->metodo,
                'accion' => $this->accion,
                'evento' => $this->evento,
                'estados' => $this->estados,
                'espera_tipo' => $this->espera_tipo,
                'espera_tiempo' => $this->espera_tiempo,
                'template_id' => $this->template_id,
                'asunto' => $this->asunto,
                'envio_titulo' => $this->envio_titulo,
                'envio_nombre' => $this->envio_nombre,
                'respuesta_titulo' => $this->respuesta_titulo,
                'respuesta_nombre' => $this->respuesta_nombre,
                'proveedor' => $this->proveedor,
                'variables' => $this->variables,
                'variables_origen' => $this->variables_origen,
                'estado_id' => $this->estado_id,
            ]);

        $this->reset([
            'idComunicacionCiclo',
            'metodo',
            'accion',
            'secuencia',
            'evento',
            'estados',
            'espera_tipo',
            'espera_tiempo',
            'template_id',
            'asunto',
            'envio_titulo',
            'envio_nombre',
            'respuesta_titulo',
            'respuesta_nombre',
            'proveedor',
            'variables',
            'variables_origen',
            'estado_id',            
        ]);
        
        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'hide');
        $this->dispatch('alerta', titulo:'El Ciclo de Comunicación fue modificado correctamente.');
        $this->mount();

    }

    public function formVariables($idComunicacionCiclo)
    {
        $this->exigirPermiso('nominas.comunicaciones.modificar'); // SEGURIDAD: permiso verificado en el servidor
        $comunicacionCiclo = ComunicacionesCiclo::find($idComunicacionCiclo);

        $this->idComunicacionCiclo = $idComunicacionCiclo;
        $this->template_id = $comunicacionCiclo->template_id;
        $this->asunto = $comunicacionCiclo->asunto;
        $this->variables = $comunicacionCiclo->variables;
        $this->variables_origen = $comunicacionCiclo->variables_origen;
        $this->variables_matriz = $comunicacionCiclo->variables_matriz;
        $this->campos = $this->matrizCamposOrigen($this->variables_origen);

        if( !empty($this->variables_matriz) )
        {
            $matrizDencode = json_decode($this->variables_matriz);
            $p = 0;
            foreach($matrizDencode as $temp => $origen)
            {
                $this->variable_template[$p] = $temp;
                $this->variable_origen[$p] = $origen;
                $p++;
            }        
        }

        $this->dispatch('abrirModal', id:'modificarCobroComunicacionVariablesModal', estado:'show');
    }  

    public function modificarCobroComunicacionVariables()
    {

        $noVacios = 0;
        $matriz = [];

        foreach($this->variable_template as $key => $temp)
        {
            if( !empty($temp) && !empty($temp) )
            {
             $noVacios++;
             $matriz[trim($temp)] = $this->variable_origen[trim($key)];
            }
        }

        if($noVacios > 0)
        {
            $matrizEncode = json_encode($matriz);
    
            ComunicacionesCiclo::where("id", "=", $this->idComunicacionCiclo)->update(['variables_matriz' => $matrizEncode]);
    
            $this->reset([
                'idComunicacionCiclo',
                'variable_template',
                'variable_origen'       
            ]);
            
            $this->dispatch('abrirModal', id:'modificarCobroComunicacionVariablesModal', estado:'hide');
            $this->dispatch('alerta', titulo:'El Ciclo de Comunicación fue modificado correctamente.');
            $this->mount();
           
        }elseif($noVacios === 0){

            $this->dispatch('alerta', titulo:'Debes completar a lo menos el primer parámetro.');
        
        }


    }

    public function formTemplate($idComunicacionCiclo)
    {
        $this->exigirPermiso('nominas.comunicaciones.modificar'); // SEGURIDAD: permiso verificado en el servidor
        $comunicacionCiclo = ComunicacionesCiclo::with(['template'])->find($idComunicacionCiclo);

        $this->idComunicacionCiclo = $idComunicacionCiclo;
        $this->template_id = $comunicacionCiclo->template_id;
        $this->asunto = $comunicacionCiclo->asunto;
        $this->variables = $comunicacionCiclo->variables;
        $this->variables_origen = $comunicacionCiclo->variables_origen;
        $variables_Matrices = $comunicacionCiclo->variables_matriz;
        $this->campos = $this->matrizCamposOrigen($this->variables_origen);

        $templateArchivo = $comunicacionCiclo->template->archivo;
        
        $pathTemplate = public_path("templates/".$templateArchivo); 
        $this->templateArchivoContenido = file_get_contents($pathTemplate);

        if( !empty($variables_Matrices) )
        {
            $this->variablesMatrices = json_decode($variables_Matrices);
        }

        $this->dispatch('abrirModal', id:'modificarCobroComunicacionTemplateModal', estado:'show');
    }

    public function formArchivoAdjunto($idComunicacionCiclo)
    {
        $this->exigirPermiso('nominas.comunicaciones.modificar'); // SEGURIDAD: permiso verificado en el servidor
        $this->idComunicacionCiclo = $idComunicacionCiclo;

        $comunicacionCiclo = ComunicacionesCiclo::find($idComunicacionCiclo);
        $archivos_adjuntos = $comunicacionCiclo->archivos_adjuntos;

        if( !empty($archivos_adjuntos) )
        {
            $archivosAdjuntos = json_decode($archivos_adjuntos);
            foreach($archivosAdjuntos as $archivo => $ruta)
            {
                $this->archivosAdjuntos[$archivo] = $ruta;
            }        
        }

        $this->dispatch('abrirModal', id:'modificarComunicacionAdjuntosModal', estado:'show');
    }


    public function procesoArchivosAdjuntos()
    {

        $matriz = [];
        $dirTemporal = "comunicaciones/adjuntos/";

        $diskPublic = Storage::disk('public');

        $this->validate([
            'archivoAdjunto' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx', 'max:10072'],
        ]);
        
        $nameFile = ArchivoSeguro::nombre($this->archivoAdjunto); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)

        $existeFile = $diskPublic->exists($dirTemporal.$nameFile);

        if($existeFile)
        {
            $diskPublic->delete($dirTemporal.$nameFile);
        }

        $path = $this->archivoAdjunto->storeAs($dirTemporal, $nameFile, 'public');
        
        $existeFile = $diskPublic->exists($path);
        $pathFinal = $diskPublic->path($path);

        if($existeFile)
        {
            $matriz[$nameFile] = $pathFinal;

            $comunicacionCiclo = ComunicacionesCiclo::find($this->idComunicacionCiclo);
            $archivos_adjuntos = $comunicacionCiclo->archivos_adjuntos;
            if( !empty($archivos_adjuntos) )
            {
                $archivosAdjuntos = json_decode($archivos_adjuntos);

                foreach($archivosAdjuntos as $archivo => $ruta)
                {
                    $matriz[$archivo] = $ruta;
                }        
            }
        }

        $matrizEncode = json_encode($matriz);
        ComunicacionesCiclo::where("id", "=", $this->idComunicacionCiclo)->update(['archivos_adjuntos' => $matrizEncode]);

        $this->reset(['idComunicacionCiclo', 'archivoAdjunto']);
        $this->dispatch('abrirModal', id:'modificarComunicacionAdjuntosModal', estado:'hide');
        $this->dispatch('alerta', titulo:'El Archivo Adjunto fue asociado al proceso de Comunicación.');
        $this->mount();

    }

    public function eliminarArchivoAdjunto($archivoEliminar)
    {

        if($archivoEliminar)
        {
            $comunicacionCiclo = ComunicacionesCiclo::find($this->idComunicacionCiclo);

            $archivos_adjuntos = $comunicacionCiclo->archivos_adjuntos;

            if( !empty($archivos_adjuntos) )
            {
                $archivosAdjuntos = json_decode($archivos_adjuntos);

                foreach($archivosAdjuntos as $archivo => $ruta)
                {
                    if($archivo !== $archivoEliminar)
                    {
                        $matriz[$archivo] = $ruta;
                        $this->archivosAdjuntos[$archivo] = $ruta;
                    }else
                    {
                        unlink($ruta);
                    }
                }
            }

            $matrizEncode = (!empty($matriz)) ? json_encode($matriz) : NULL;
            ComunicacionesCiclo::where("id", "=", $this->idComunicacionCiclo)->update(['archivos_adjuntos' => $matrizEncode]);
        
        }

        $this->reset(['idComunicacionCiclo', 'archivosAdjuntos']);
        $this->dispatch('abrirModal', id:'modificarComunicacionAdjuntosModal', estado:'hide');
        $this->dispatch('alerta', titulo:"El Archivo $archivoEliminar fue eliminado del proceso de Comunicación.");
        $this->mount();

    }

    public function matrizCamposOrigen($origen)
    {
        $matriz = [
            "envio-original" => [
                "periodo", 
                "asunto", 
                "parametro1", 
                "parametro2", 
                "parametro3", 
                "parametro4", 
                "rut"
            ],
            "base-debitos" => [
                "periodo", 
                "vencimiento", 
                "contrato", 
                "rut", 
                "razon_social", 
                "tipo_documento", 
                "folio_documento",
                "total"
            ],
            "base-personas" => [
                "poliza", 
                "grupo", 
                "rut", 
                "razon_social", 
                "periodo", 
                "rut_2", 
                "nombres",
                "apellidos_1",
                "apellidos_2",
                "folio_documento",
                "total"
            ]

        ];

        return $matriz[$origen];

    }

    public function render()
    {
        return view('livewire.cobro.comunicacion-ciclo-table');
    }
}
