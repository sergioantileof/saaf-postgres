<?php

namespace App\Livewire\Mandatos;

use Exception;
use App\Helpers\ExcepcionHelpers;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\ConfiguracionesGlobal;
use App\Models\Deuda;
use App\Models\UniversoMandato;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\Component;
use App\Traits\DiscoConexion;
use App\Support\ArchivoSeguro;

class NovedadesImportar extends Component
{
    
    use WithFileUploads;
    use DiscoConexion;

    public array $acciones = ["A" => "alta", "B" => "baja", "M" => "modificación"];
    public array $indiceFecha = ["A" => 10, "B" => 12, "M" => 14];
    public array $indiceHora = ["A" => 11, "B" => 13, "M" => 15];
    public object $nominas;
    public $archivo;
    public ?string $archivoString = NULL;
    public int $cobroId;
    public ?string $tipoArchivo;

    public function mount()
    {
        $this->nominas = Cobro::where("estado_id", "=", 1)->where("categoria", "=", "mandatos")->get();
    }

    public function procesoImportar()
    {

        $diskPublic = Storage::disk('public');
        $configGlobales = [];
        $configGlobales = ConfiguracionesGlobal::getConfiguraciones("universo_mandatos", "importar");
        $idDiscoUniversos = (isset($configGlobales["idDiscoUniversos"]["valor"]) ) ? $configGlobales["idDiscoUniversos"]["valor"] : NULL;
        $rutaAlmacenamiento = (isset($configGlobales["rutaAlmacenamiento"]["valor"]) ) ? $configGlobales["rutaAlmacenamiento"]["valor"] : NULL;
    
        $rutaS3 = $rutaAlmacenamiento;
        $rutaBusquedaS3 = $rutaS3.$this->archivoString;
        $rutaDescarga = $rutaS3.$this->archivoString;
        $descarga = false;

        //Obtener el Storage
        $diskRespuesta = $this->getDiscoById($idDiscoUniversos);
        $disk = $diskRespuesta['disk'];
        $existe = $disk->exists($rutaBusquedaS3);

        $this->validate([
            'archivo' => ['nullable', 'file', 'mimes:txt,TXT','max:3072'],
            'archivoString' => ['required_if:archivo,null'],
            'tipoArchivo' => ['required', 'in:novedades,respuestas'],
        ]);

        $dirTemporal = "universos/";
        
        // $extensionFile =  $this->archivo->getClientOriginalExtension();
        if(empty($this->archivoString) && !empty($this->archivo))
        {

            $nameFile = ArchivoSeguro::nombre($this->archivo); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $path = $this->archivo->storeAs($dirTemporal, $nameFile, 'public');

            $rutaDescarga = $rutaDescarga.$nameFile;

        }elseif(!empty($this->archivoString) && empty($this->archivo))
        {

            $nameFile =  $this->archivoString;

            if(!$existe)
            {
                $this->dispatch("alerta", titulo: "No se pudo procesar el archivo dado que no existe en el origen", icono: "error");
                $this->reset(['archivo', 'archivoString', 'tipoArchivo', 'cobroId']);
                $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'hide');
                return false;
            }

            $descarga = $diskPublic->put($rutaDescarga, $disk->get($rutaBusquedaS3));

            if(!$descarga)
            {
                $this->dispatch("alerta", titulo: "No se pudo descargar el archivo, favor vuelva a intentarlo", icono: "error");
                $this->reset(['archivo', 'archivoString', 'tipoArchivo', 'cobroId']);
                $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'hide');
                return false;
            }

        }
        $path = $diskPublic->path($rutaDescarga);

        $existeFile = $diskPublic->exists($rutaDescarga);

        if(!$existeFile)
        {
            $this->dispatch("alerta", titulo: "No se pudo procesar con éxito el archivo, favor vuelva a intentarlo", icono: "error");
            $this->reset(['archivo', 'archivoString', 'tipoArchivo', 'cobroId']);
            $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'hide');
            return false;
        }

        try{
            
            //Leer archivo TXT
            $manejoArchivo = fopen($path, "r");
            $f = 0;
            $i = 0;

            while(($fila = fgets($manejoArchivo)) !== false)
            {

                if($f >= 1)
                {
                    $columna = explode(";", $fila);

                    $accion = $columna[0];         // B;
                    $accionName = $this->acciones[$accion];
                    $convenio = $columna[1];                // 30308018;
                    $identificador = ltrim($columna[2], '0');                // 00000002253772027232;
                    $identificadorBuscar = $columna[2];                // 00000002253772027232;

                    $rutDv = (str_contains($columna[4], "-")) ? explode("-", $columna[4]) : [NULL, NULL];                // ) $columna[4];                // 13081884-6;
                    $rut = $rutDv[0]; 
                    $dv = $rutDv[1];

                    $tarjeta = $columna[5];                // 448165XXXXXX9063;
                    $fecha_vencimiento = $columna[6];                // 12/49;
                    $codigo = $columna[8];                // 01;

                    $idArchivoFecha = $this->indiceFecha[$accion];
                    $idArchivoHora = $this->indiceHora[$accion];
                    $fecha = substr($columna[$idArchivoFecha], 0, 4)."-".substr($columna[$idArchivoFecha], 4, 2)."-".substr($columna[$idArchivoFecha], 6, 2); // 20260326;
                    $hora = substr($columna[$idArchivoHora], 0, 2).":".substr($columna[$idArchivoHora], 2, 2).":".substr($columna[$idArchivoHora], 4, 2); // 082432;
                    $fechAccion = ($fecha === "--") ? NOW() : $fecha." ".$hora;

                    $estado =  ($this->tipoArchivo === "novedades") ? $columna[9] : $columna[19];                // ELI;

                    $detalle = Deuda::where("identificador", "=", $identificador)->where("rut", "=", $rut)->orderBy("id", "desc")->first();
                    $detalleId = (isset($detalle->id)) ? $detalle->id : NULL;
                    $empresaId = (isset($detalle->empresa_id)) ? $detalle->empresa_id : NULL;

                    $matriz = [
                        "proceso" => $this->tipoArchivo,
                        "rut" => $rut."-".$dv,
                        "acción" => $accionName,
                        "convenio" => $convenio,
                        "identificador" => $identificador,
                        "tarjeta" => $tarjeta,
                        "fecha" => $fecha,
                        "estado" => $estado,
                        "archivo" => $nameFile,
                    ];

                    $universo = UniversoMandato::where("identificador", "=", $identificadorBuscar)->orderBy("id", "desc")->first();
                    $empresaId = (isset($universo->empresa_id)) ? $universo->empresa_id : NULL;

                    if(!empty($detalle))
                    {
                        Deuda::where("identificador", "=", $identificador)->update(["cuenta" => $tarjeta, "fecha_respuesta" => $fechAccion, "codigo_respuesta_1" => $accionName, "estado" => $estado, "imagen_1" => $nameFile]);
                    }
                    
                    if(!empty($universo))
                    {
                        UniversoMandato::where("identificador", "=", $identificadorBuscar)->update(["updated_at" => $fechAccion, "estado_proceso" => $accionName, "novedades" => $nameFile]);
                    }

                    $bitacora = Bitacora::where("parametro1", "=", $nameFile)->where("parametro2", "=", $identificador)->where("parametro3", "=", $rut."-".$dv)->count();

                    if($bitacora == 0)
                    {
                        //INICIO Generar registro de bitácora
                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "actualizacion-mandatos")->where("cobro_id", "=", $this->cobroId)->first();
                        $datoBitacora = [
                            'bitacora_tipo_id' => $bitacoraTipo->id,
                            'categoria' => $bitacoraTipo->descripcion,
                            'fecha' => NOW(),
                            'glosa' => ucwords($this->tipoArchivo) . ": $accionName: $identificador - $rut-$dv - $fechAccion",
                            'parametro1' => $nameFile,
                            'parametro2' => $identificador,
                            'parametro3' => $rut."-".$dv,
                            'parametro4' => $accionName,
                            'rut' => $rut,
                            'texto' => json_encode($matriz),
                            'clasificacion' => 'proceso',
                            'modulo' => 'deuda',
                            'modulo_id' => $detalleId,
                            'modulo_type' => 'App\Models\Deuda',
                            'cobro_id' => $this->cobroId,
                            'empresa_id' => $empresaId,
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora
                    }

                }

                $f++;
                $i++;
            }
                
            $diskPublic->delete($rutaDescarga);

            $this->reset(['archivo', 'archivoString', 'tipoArchivo', 'cobroId']);
            $this->dispatch('modal', id:'formImportarRecaudacionModal', estado:'hide');
            $this->dispatch("alerta", titulo: "Se procesó con éxito el archivo", icono: "success");

        }catch(Exception $e)
        {

            $this->reset(['archivo', 'archivoString', 'tipoArchivo', 'cobroId']);
            $this->dispatch("alerta", titulo: "ERROR: " . ExcepcionHelpers::getExcepcion($e), icono: "error");

        }
    }  

    public function render()
    {
        return view('livewire.mandatos.novedades-importar');
    }
}
