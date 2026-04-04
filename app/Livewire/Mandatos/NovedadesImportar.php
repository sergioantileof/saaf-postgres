<?php

namespace App\Livewire\Mandatos;

use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\UniversoMandato;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\Component;

class NovedadesImportar extends Component
{
    
    use WithFileUploads;

    public array $acciones = ["A" => "alta", "B" => "baja", "M" => "modificación"];
    public object $nominas;
    public $archivo;
    public array $stringArchivo = [];
    public int $cobroId;

    public function mount()
    {
        
        $this->nominas = Cobro::where("estado_id", "=", 1)->get();

    }

    public function procesoImportar()
    {

        $this->stringArchivo = [];

        $diskPublic = Storage::disk('public');

        $this->validate([
            'archivo' => ['required', 'file', 'mimes:txt,TXT','max:3072'], // 4. Validación opcional
        ]);

        $dirTemporal = "temporal/";
        
        $extensionFile =  $this->archivo->getClientOriginalExtension();
        $nameFile =  $this->archivo->getClientOriginalName();
        
        $path = $this->archivo->storeAs($dirTemporal, $nameFile, 'public');
        $existeFile = $diskPublic->exists($path);
        $path = $diskPublic->path($path);

        if(!$existeFile)
        {
            $this->dispatch("alerta", titulo: "No se pudo procesar con éxito el archivo, favor vuelva a intentarlo", icono: "error");
            $this->reset(['archivo']);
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

                    $rutDv = (str_contains($columna[4], "-")) ? explode("-", $columna[4]) : [NULL, NULL];                // ) $columna[4];                // 13081884-6;
                    $rut = $rutDv[0]; 
                    $dv = $rutDv[1];

                    $tarjeta = $columna[5];                // 448165XXXXXX9063;
                    $fecha_vencimiento = $columna[6];                // 12/49;
                    $codigo = $columna[8];                // 01;
                    $estado = $columna[9];                // ELI;
                    $fecha = substr($columna[12], 0, 4)."-".substr($columna[12], 4, 2)."-".substr($columna[12], 6, 2); // 20260326;
                    $hora = substr($columna[13], 0, 2).":".substr($columna[13], 2, 2).":".substr($columna[13], 4, 2); // 082432;
                    $fechAccion = ($fecha === "--") ? NOW() : $fecha." ".$hora;

                    $detalle = Deuda::where("identificador", "=", $identificador)->where("rut", "=", $rut)->orderBy("id", "desc")->first();
                    $detalleId = (isset($detalle->id)) ? $detalle->id : 1;

                    $universo = UniversoMandato::where("identificador", "=", $identificador)->orderBy("id", "desc")->first();

                    if(!empty($detalle))
                    {
                        Deuda::where("identificador", "=", $identificador)->update(["fecha_respuesta" => $fechAccion, "codigo_respuesta" => $accionName, "imagen_1" => $nameFile]);
                    }
                    
                    if(!empty($universo))
                    {
                        UniversoMandato::where("identificador", "=", $identificador)->update(["updated_at" => $fechAccion, "estado_proceso" => $accionName, "novedades" => $nameFile]);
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
                            'glosa' => "Novedades $accionName: $identificador - $rut-$dv - $fechAccion",
                            'parametro1' => $nameFile,
                            'parametro2' => $identificador,
                            'parametro3' => $rut."-".$dv,
                            'parametro4' => $accionName,
                            'rut' => $rut,
                            'texto' => "Novedades $accionName: $identificador - $rut-$dv - $fechAccion - $tarjeta - $codigo - $estado - $fecha_vencimiento",
                            'clasificacion' => 'proceso',
                            'modulo' => 'deuda',
                            'modulo_id' => $detalleId,
                            'modulo_type' => 'App\Models\Deuda',
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora
                    }

                }

                $f++;
                $i++;
            }
                
            //dd($fila);
            //$diskPublic->delete($path);

            $this->reset(['archivo', 'cobroId']);
            $this->dispatch('modal', id:'formImportarRecaudacionModal', estado:'hide');
            $this->dispatch("alerta", titulo: "Se procesó con éxito el archivo", icono: "success");

        }catch(Exception $e)
        {

            $this->dispatch("alerta", titulo: "ERROR: " . $e->getMessage(), icono: "error");
            $this->reset(['archivo', 'cobroId']);

        }
   

    }  

    public function render()
    {
        return view('livewire.mandatos.novedades-importar');
    }
}
