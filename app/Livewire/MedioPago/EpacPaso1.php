<?php

namespace App\Livewire\MedioPago;

use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Suscripcion;
use App\Models\SuscripcionesDocumento;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Locked;

class EpacPaso1 extends Component
{

    use WithFileUploads; // Usar la trait para archivos

    public $imagen2; // Propiedad para la foto subida
    public $imagen; // Propiedad para la foto subida
    public string $imageUrl; // Para mostrar la imagen
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $medioPagoClienteId;
    public object $medioPagoCliente;

    public $imagenReverso; // Propiedad para la foto subida
    public string $imagenReversoUrl; // Para mostrar la imagen

    public string $tipo = 'anverso';
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $suscripcionesDocumentoId;

    public function mount()
    {
        $this->medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion'])->where("id", "=", $this->medioPagoClienteId)->first();

        $estadoActual = $this->medioPagoCliente->estado_id;
        $medioPagoClienteId = $this->medioPagoCliente->id;
        $clienteId = $this->medioPagoCliente->cliente->id;
        $suscripcionId = $this->medioPagoCliente->suscripcion->id;

        if($estadoActual == 7)
        {

            redirect()->route('mediopago.comprobante', [$medioPagoClienteId, $clienteId, $suscripcionId]);

        }else
        {
            $estadoId = 16;//Iniciado
            $comentario = 'Inicializa ePAC paso 1';

            Cliente::where("id", "=", $clienteId)->update(['estado_id' => $estadoId]);
            ClienteMedioPago::where("id", "=", $medioPagoClienteId)->update(['estado_id' => $estadoId, 'comentario' => $comentario]);
            Suscripcion::where("id", "=", $suscripcionId)->update(['estado_id' => $estadoId]);
        }
    }

    public function capturarImagen($urlImagen)
    {
        $this->grabarImagenCapturada($urlImagen);

        return $this->imagen2 = $urlImagen;
    }

    public function confirmarFoto($suscripcionesDocumentoId, $accion)
    {
        
        $disk = Storage::disk('raiz');

        if($accion == 1)
        {
    
            $estadoId = 13;//Confirmado
    
            SuscripcionesDocumento::where("id", "=", $suscripcionesDocumentoId)->update(['estado_id' => $estadoId]);
    
            $this->tipo = ($this->tipo == 'anverso') ? 'reverso' : 'finalizado';
            $this->imageUrl = '';
            $this->imagen = '';
            $this->imagen2 = '';    
            
            if($this->tipo == 'finalizado')
            {
                redirect()->route('mediopago.epac.paso2', $this->medioPagoClienteId);
            }
    
        }elseif($accion == 0)
        {

            $suscripcionDocumento = SuscripcionesDocumento::find($suscripcionesDocumentoId);

            $ruta = $suscripcionDocumento->ruta;
            $titulo = $suscripcionDocumento->titulo;
            $delete = $disk->delete($ruta.$titulo);

            if($delete)
            {
                
                SuscripcionesDocumento::where("id", "=", $suscripcionesDocumentoId)->delete();
        
                $this->tipo = 'anverso';
                $this->imageUrl = '';
                $this->imagen = '';
                $this->imagen2 = '';

            }

        }




        $this->render();
    }

    public function grabarImagenCapturada($base64String)
    {

        $suscripcionId = $this->medioPagoCliente->suscripcion->id;
        $estadoId = 4;
        $disk = Storage::disk('raiz');

        // 1. Extraer el tipo de archivo y la data (ej: data:image/png;base64,...)
        list($type, $data) = explode(';', $base64String);
        list(, $data) = explode(',', $data); // Eliminar el prefijo
        $data = base64_decode($data); // Decodificar la data binaria

        // 2. Obtener la extensión (opcional, pero útil)
        $extension = explode('/', $type)[1]; // 'png', 'jpeg', etc.
        
        $rutaImagenes = 'mediopago/imagen/';
        $tituloImagen = 'imagen_'.$this->medioPagoClienteId.'_' . Str::random(40) . '.' . $extension;

        // 3. Guardar usando el disco 'public'
        // El método putFileAs maneja la memoria eficientemente
        $path = $disk->put($rutaImagenes.$tituloImagen, $data);
        //$path = $disk->putFileAs($rutaImagenes, $data, $tituloImagen);

        $this->imageUrl = asset($rutaImagenes.$tituloImagen); // Obtener URL para mostrar

        if($path)
        {
            $suscripcionesDocumento = SuscripcionesDocumento::create([
                'titulo' => $tituloImagen,
                'ruta' => $rutaImagenes,
                'url' => $this->imageUrl,
                'tipo' => $this->tipo,
                'suscripcion_id' => $suscripcionId,
                'estado_id' => $estadoId,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

            $this->suscripcionesDocumentoId = $suscripcionesDocumento->id;
        }
        
        $this->render();
    }

    public function grabarImagen()
    {

        $reglas = [
            'imagen' => ['required', 'image'], // Imagen, máx 1MB
        ];
        
        //Validar la imagen
        $this->validate($reglas);

        $suscripcionId = $this->medioPagoCliente->suscripcion->id;
        $estadoId = 4;
        $disk = Storage::disk('raiz');

        //$this->medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion'])->where("id", "=", $this->medioPagoClienteId)->first();
        $rutaImagenes = 'mediopago/imagen/';
        $tituloImagen = 'imagen_'.$this->medioPagoClienteId.'_' . Str::random(40) . '.' . $this->imagen->getClientOriginalExtension();

        //$path = $this->imagen->store($rutaImagenes, 'raiz'); // 'photos' es la carpeta en S3
        $path = $disk->putFileAs($rutaImagenes, $this->imagen, $tituloImagen);

        $this->imageUrl = asset($rutaImagenes.$tituloImagen); // Obtener URL para mostrar

        if(!empty($path))
        {
            //$this->imageUrl = $disk->url($path); // Obtener URL para mostrar
        
            $suscripcionesDocumento = SuscripcionesDocumento::create([
                'titulo' => $tituloImagen,
                'ruta' => $rutaImagenes,
                'url' => $this->imageUrl,
                'tipo' =>  $this->tipo,
                'suscripcion_id' => $suscripcionId,
                'estado_id' => $estadoId,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

            $this->suscripcionesDocumentoId = $suscripcionesDocumento->id;

        }


        
        //session()->flash('message', 'Foto subida exitosamente a S3!');
    }

    public function render()
    {
        return view('livewire.medio-pago.epac-paso1');
    }
}
