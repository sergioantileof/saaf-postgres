<?php

namespace App\Livewire\Templates;

use App\Models\Cobro;
use App\Models\ConfiguracionesGlobal;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Support\ArchivoSeguro;

class TemplatesListado extends Component
{

    use WithFileUploads;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;

    public $templates;
    public $nominas;

    public $tipo;
    public $nombre;
    public $observacion;
    public $origen_contenido;
    public $archivo;
    public $texto;
    public $template_wsp;
    public $cobro_id;
    public $user_id;
    public $estado_id;

    public $fileHtml;
    public string $rutaTemplatesHtml;

    protected $rules = [
        'tipo' => ['required', 'max:25'],
        'nombre' => ['required', 'max:80'],
        'observacion' => ['required'],
        'origen_contenido' => ['required'],
        'template_wsp' => ['required_if:origen_contenido,template'],
        'texto' => ['required_if:origen_contenido,texto'],
        'cobro_id' => ['required'], 
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->templates = Template::all();
        $user = Auth::user();
        $this->user_id = $user->id; 
        $this->nominas = Cobro::all();
        $this->estado_id = 1;
        $this->rutaTemplatesHtml = ConfiguracionesGlobal::getConfiguracionAtributo("rutaTemplatesHtml");
    }

    public function formActualizar($id)
    {
        $diskPublic = Storage::disk('raiz');

        $template = Template::find($id);

        $this->id = $id;
        $this->tipo = $template->tipo;
        $this->nombre = $template->nombre;
        $this->observacion = $template->observacion;
        $this->origen_contenido = $template->origen_contenido;
        $this->archivo = $template->archivo;
        $this->texto = $template->texto;
        $this->cobro_id = $template->cobro_id;
        $this->estado_id = $template->estado_id;
        $path = $diskPublic->path($this->rutaTemplatesHtml . $this->archivo);
        $existeFile = $diskPublic->exists($this->rutaTemplatesHtml . $this->archivo);

        $this->dispatch('modal', id:'formModificarModal', estado:'show');

    }

    public function procesoActualizar()
    {

        $this->validate($this->rules);

        if(!empty($this->fileHtml))
        {
            $uploadFile = $this->procesoImportar();
        }

        Template::where("id", "=", $this->id)
            ->update([
                'tipo' => $this->tipo,
                'nombre' => $this->nombre,
                'observacion' => $this->observacion,
                'origen_contenido' => $this->origen_contenido,
                'archivo' => (!empty($this->template_wsp)) ? $this->template_wsp : $this->archivo,               
                'texto' => $this->texto,
                'cobro_id' => $this->cobro_id,
                'user_id' => $this->user_id,
                'estado_id' => $this->estado_id
            ]);

        $this->reset(['tipo', 'nombre', 'observacion', 'origen_contenido', 'archivo', 'texto', 'cobro_id', 'user_id', 'estado_id', 'template_wsp', 'fileHtml']);
        $this->dispatch('modal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'El Template fue actualizado correctamente.');
        $this->mount();

    }

    public function procesoImportar()
    {

        $dirTemporal = $this->rutaTemplatesHtml;

        $diskPublic = Storage::disk('raiz');

        $this->validate([
            'fileHtml' => ['required', 'file', 'mimes:html', 'max:10072'],
        ]);
        
        $nameFile = ArchivoSeguro::nombre($this->fileHtml, 'html'); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)

        $existeFile = $diskPublic->exists($dirTemporal.$nameFile);

        if($existeFile)
        {
            $delete = $diskPublic->delete($dirTemporal.$nameFile);
        }

        $this->archivo = $nameFile;
        
        $path = $this->fileHtml->storeAs($dirTemporal, $nameFile, 'raiz');
        
        $existeFile = $diskPublic->exists($path);

        return $existeFile;

    }

    public function descargarArchivo()
    {
        $diskPublic = Storage::disk('raiz');
        return $diskPublic->download($this->rutaTemplatesHtml . $this->archivo);
    }

    public function render()
    {
        return view('livewire.templates.templates-listado');
    }

}
