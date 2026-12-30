<?php

namespace App\Livewire\MedioPago;

use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Suscripcion;
use App\Models\SuscripcionesDocumento;
use App\Support\ImagenSubida;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;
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

        // Sólo se muestra la captura si se guardó (pasó la validación de imagen).
        return $this->imagen2 = $this->getErrorBag()->has('imagen') ? '' : $urlImagen;
    }

    public function confirmarFoto($suscripcionesDocumentoId, $accion)
    {
        // SEGURIDAD (H-01/H-10): el id llega desde el navegador. Sólo se aceptan documentos de la
        // suscripción de este medio de pago; antes se podía confirmar o borrar la foto de otro cliente.
        $suscripcionesDocumentoId = (int) $suscripcionesDocumentoId;
        $suscripcionDocumento = SuscripcionesDocumento::where("id", "=", $suscripcionesDocumentoId)
            ->where("suscripcion_id", "=", $this->medioPagoCliente->suscripcion->id)
            ->first();

        if (empty($suscripcionDocumento)) {
            Log::warning('ePAC: confirmarFoto con un documento que no corresponde a la suscripción', [
                'medio_pago_cliente_id' => $this->medioPagoClienteId,
                'documento_id' => $suscripcionesDocumentoId,
            ]);
            return;
        }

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

    /**
     * Guarda la foto capturada con la cámara (data URL).
     *
     * SEGURIDAD (H-01): es privado (antes era público y se podía llamar desde el navegador con
     * cualquier contenido) y la extensión sale del contenido real de la imagen, no del data URL:
     * "data:image/php;base64,…" ya no deja un archivo .php en public/.
     */
    private function grabarImagenCapturada($base64String)
    {

        $suscripcionId = $this->medioPagoCliente->suscripcion->id;
        $estadoId = 4;
        $disk = Storage::disk('raiz');

        try {
            [$data, $extension] = ImagenSubida::desdeDataUrl(is_string($base64String) ? $base64String : null);
        } catch (InvalidArgumentException $e) {
            $this->addError('imagen', $e->getMessage());
            return;
        } catch (Throwable $e) {
            Log::error('ePAC: error validando la imagen capturada', ['medio_pago_cliente_id' => $this->medioPagoClienteId, 'error' => $e->getMessage()]);
            $this->addError('imagen', 'No se pudo procesar la imagen. Inténtelo nuevamente.');
            return;
        }
        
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

        // SEGURIDAD (H-01): tipos y tamaño acotados (JPG, PNG o WEBP, máx. 10 MB).
        $reglas = [
            'imagen' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
        $mensajes = [
            'imagen.required' => 'Seleccione una foto.',
            'imagen.mimes' => 'Sólo se aceptan imágenes JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no puede superar los 10 MB.',
        ];

        //Validar la imagen
        $this->validate($reglas, $mensajes);

        // La extensión sale del contenido real, no del nombre que envía el navegador.
        try {
            $extension = ImagenSubida::extensionDeArchivo($this->imagen);
        } catch (InvalidArgumentException $e) {
            $this->addError('imagen', $e->getMessage());
            return;
        }

        $suscripcionId = $this->medioPagoCliente->suscripcion->id;
        $estadoId = 4;
        $disk = Storage::disk('raiz');

        //$this->medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion'])->where("id", "=", $this->medioPagoClienteId)->first();
        $rutaImagenes = 'mediopago/imagen/';
        $tituloImagen = 'imagen_'.$this->medioPagoClienteId.'_' . Str::random(40) . '.' . $extension;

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
