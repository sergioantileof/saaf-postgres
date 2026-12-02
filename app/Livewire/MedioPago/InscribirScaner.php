<?php

namespace App\Livewire\MedioPago;

use App\Class\TipoDato;
use App\Class\OcrGestionClass;
use App\Helpers\Rut;
use App\Models\Configuracion;
use App\Models\SuscripcionesDocumento;
use App\Traits\DiscoConexion;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Locked;

class InscribirScaner extends Component
{

    use WithFileUploads; // Usar la trait para archivos
    use DiscoConexion;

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
    public $resultadoOCR;

    public array $configuraciones;

    public string $estadoDisco;
    public string $mensajeDisco;

    public function mount()
    {
        $configuraciones = Configuracion::where("grupo", "=", "suscripcion_venta")->where("subgrupo", "=", "form_inicial")->get();

        foreach($configuraciones as $configuracion)
        {
            $atributo = $configuracion->atributo;
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $this->configuraciones[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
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

        $disk = Storage::class;
        $respuestaDisco = $this->getDiscoById($this->configuraciones['discoId']);
        $disk = $respuestaDisco['disk'];
        $rutaDisco = $respuestaDisco['ruta'];
        $estadoDisco = $respuestaDisco['estado'];
        $mensajeDisco = $respuestaDisco['mensaje'];

        if($estadoDisco == 'ok')
        {

            // 1. Extraer el tipo de archivo y la data (ej: data:image/png;base64,...)
            list($type, $data) = explode(';', $base64String);
            list(, $data) = explode(',', $data); // Eliminar el prefijo
            $data = base64_decode($data); // Decodificar la data binaria

            // 2. Obtener la extensión (opcional, pero útil)
            $extension = explode('/', $type)[1]; // 'png', 'jpeg', etc.
            
            $rutaImagenes = $rutaDisco;
            $tituloImagen = 'imagenOCR_' . Str::random(40) . '.' . $extension;

            // 3. Guardar usando el disco 'public'
            // El método putFileAs maneja la memoria eficientemente
            $path = $disk->put($rutaImagenes.$tituloImagen, $data, 'public');
            //$path = $disk->putFileAs($rutaImagenes, $data, $tituloImagen);

            //Obtener URL para mostrar
            $this->imageUrl = $disk->temporaryUrl($rutaDisco.$tituloImagen, now()->addHour());
            //$this->imageUrl = asset($rutaImagenes.$tituloImagen); 

            //Ejecuta el scaneo con OCR
            if($path)
            {
                $scaner = new OcrGestionClass();
                $imagen = $scaner->generarScaneo($this->configuraciones['discoId'], $tituloImagen);

                if($imagen)
                {

                    $resultadoOCR = $scaner->obtenerScaneo($imagen, 'carnet');

                    if(!empty($resultadoOCR))
                    {
                        
                        $rut = $resultadoOCR['run'];
                        $dv = $resultadoOCR['dv'];
                        if(empty($dv))
                        {
                            $dv = Rut::calcularDigitoVerificador($rut);
                        }

                        $query  = 'rut='.$rut.'-'.$dv;
                        $query .= '&nombres='.$resultadoOCR['nombres'];
                        $query .= '&paterno='.$resultadoOCR['paterno'];
                        $query .= '&materno='.$resultadoOCR['materno'];
                        $query .= '&sexo='.$resultadoOCR['sexo'];
                        $query .= '&fechaNacimiento='.$resultadoOCR['fechaNacimiento'];
                        $query .= '&origen=scaner';

                        return redirect()->route('mediopago.inscribir', $query);

                    }
                }

            }

        }else
        {
            $this->estadoDisco = $estadoDisco;
            $this->mensajeDisco = $mensajeDisco;
        }

        $this->render();
    }

    public function render()
    {
        return view('livewire.medio-pago.inscribir-scaner');
    }
}
