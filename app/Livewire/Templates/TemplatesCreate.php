<?php

namespace App\Livewire\Templates;

use App\Models\Cobro;
use App\Models\ConfiguracionesGlobal;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\Component;

class TemplatesCreate extends Component
{

    use WithFileUploads;

    public $nominas;

    public $tipo;
    public $nombre;
    public $observacion;
    public $origen_contenido;
    public $archivo;
    public $texto;
    public $cobro_id;
    public $user_id;
    public $estado_id;

    public $fileHtml;
    public string $rutaTemplatesHtml;

    protected $rules = [
        'tipo' => 'required',
        'nombre' => 'required',
        'observacion' => 'required',
        'origen_contenido' => 'required',
        'texto' => 'required_if:origen_contenido,texto',
        'cobro_id' => 'required', 
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->user_id = $user->id; 
        $this->nominas = Cobro::all();
        $this->estado_id = 1;
        $this->rutaTemplatesHtml = ConfiguracionesGlobal::getConfiguracionAtributo("rutaTemplatesHtml");
    }

    public function create()
    {

        $this->validate($this->rules);
        $uploadFile = $this->procesoImportar();

        if($uploadFile)
        {

            Template::create([
                'tipo' => $this->tipo,
                'nombre' => $this->nombre,
                'observacion' => $this->observacion,
                'origen_contenido' => $this->origen_contenido,
                'archivo' => $this->archivo,
                'texto' => $this->texto,
                'cobro_id' => $this->cobro_id,
                'user_id' => $this->user_id,
                'estado_id' => $this->estado_id
            ]);
    
            $this->reset(['tipo', 'nombre', 'observacion', 'origen_contenido', 'texto', 'cobro_id']);
            $this->dispatch('actualizaTable');
            $this->dispatch('cerrar-modal');
            $this->dispatch('alerta', titulo: 'El nuevo Template se agregó correctamente.', icono:'success');  

        }else
        {

            $this->dispatch('alerta', titulo: 'El nuevo Template no se agregó correctamente.', icono:'error');  

        }
    }

    public function procesoImportar()
    {

        $diskPublic = Storage::disk('raiz');
        $this->validate([
            'fileHtml' => ['required', 'file', 'mimes:html','max:3072'],
        ]);
        $dirTemporal = $this->rutaTemplatesHtml;
        $nameFile =  $this->fileHtml->getClientOriginalName();
        $this->archivo = $nameFile;
        $path = $this->fileHtml->storeAs($dirTemporal, $nameFile, 'raiz');
        $existeFile = $diskPublic->exists($path);

        return $existeFile;

    }
        
    public function render()
    {
        return view('livewire.templates.templates-create');
    }
}
