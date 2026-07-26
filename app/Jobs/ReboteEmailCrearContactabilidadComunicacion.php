<?php

namespace App\Jobs;

use App\Class\NotificacionesClass;
use App\Class\SubNominaClass;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Configuracion;
use App\Models\Deuda;
use App\Models\ProcesoSeleccionado;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReboteEmailCrearContactabilidadComunicacion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $nominaId;
    public $clienteEmail;
    public $rutCliente;
    public $estadoEmail;
    public $userEmailId;

    public function __construct($nominaId, $clienteEmail, $rutCliente, $estadoEmail, $userEmailId)
    {
        $this->nominaId = $nominaId;
        $this->clienteEmail = $clienteEmail;
        $this->rutCliente = $rutCliente;
        $this->estadoEmail = $estadoEmail;
        $this->userEmailId = $userEmailId;                
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $periodoActual = date("Y-m-01");
        $estadoIdActivo = 1;
        $procesoId = [10];
        $categoria = "campaña";
        $procesoSeleccionado = ProcesoSeleccionado::where("proceso_id", "=", $procesoId)->where("cobro_id", "=", $this->nominaId)->where("estado_id", "=", $estadoIdActivo)->count();
        
        if($procesoSeleccionado === 1)
        {

            $configs = Configuracion::getConfiguraciones($this->nominaId, $procesoId);

            $idUserGestion = (isset($configs["idUserGestion"])) ? $configs["idUserGestion"]["valor"] : NULL;
            $idUserDefault = (isset($configs["idUserDefault"])) ? $configs["idUserDefault"]["valor"] : NULL;
            $idNominaAsignacion = (isset($configs["idNominaAsignacion"])) ? $configs["idNominaAsignacion"]["valor"] : NULL;
            $estadosRebotes = (isset($configs["estadosRebotes"])) ? $configs["estadosRebotes"]["valor"] : [];
            $existeEstado = in_array($this->estadoEmail, $estadosRebotes);

            if($existeEstado)
            {

                $nomina = Cobro::where("id", "=", $idNominaAsignacion)->where("categoria", "=", "campaña")->first();
                $empresaId = $nomina->empresa_id;
                
                if(empty($nomina))
                {

                    $user = User::where("id", "=", $this->userEmailId)->first();
                    $userEmail = $user->email;
                    $Asunto = "Falla en proceso de generación de campaña por rebote";
                    $Tags = ["Gestión-Rebotes"];
                    $Contenido = ["Proceso", "Creación automática campaña rebotes", "Email", $this->clienteEmail];
                    NotificacionesClass::enviarNotificacionProceso($this->nominaId, $Asunto, $Tags, $Contenido, $userEmail, NULL, NULL, NULL, NULL, NULL);

                }elseif(!empty($nomina))
                {

                    $subnominaId = SubNominaClass::generarSubNomina(0, $idNominaAsignacion, $empresaId, $periodoActual, $idUserDefault, "creación automática", NULL);

                    $cliente = Cliente::where("rut", "=", $this->rutCliente)->first();
                    $clienteId = $cliente->id;
                    $clienteRut = $cliente->rut;
                    $clienteDv = $cliente->dv;
                    $nombres = $cliente->nombres;
                    $apellidoPaterno = $cliente->apellidos;
                    $apellidoMaterno = $cliente->apellido_materno;

                    $key = $clienteId."-".$clienteRut."-".$nombres."-".$apellidoPaterno."-".$apellidoMaterno."-".$this->estadoEmail."-".$idNominaAsignacion."-".$periodoActual;

                    $deuda = Deuda::create([
                        'key' => $key,
                        'poliza' => $clienteRut,
                        'rut' => $clienteRut,
                        'dv' => $clienteDv,
                        'razon_social' => $nombres." ".$apellidoPaterno." ".$apellidoMaterno,
                        'periodo' => $periodoActual,
                        'rut_2' => $clienteRut,
                        'dv_2' => $clienteDv,
                        'nombres' => $nombres,
                        'apellidos_1' => $apellidoPaterno,
                        'apellidos_2' => $apellidoMaterno,
                        'observacion' => "campaña por rebote de email",
                        'telefono' => NULL,
                        'email' => $this->clienteEmail,
                        'motivo' => $this->estadoEmail,
                        'estado' => 'pendiente',
                        'categoria' => $categoria,
                        'estado_id' => $estadoIdActivo,
                        'user_id' => $idUserGestion,
                        'cobro_id' => $idNominaAsignacion,
                        'subnomina_id' => $subnominaId,
                        'empresa_id' => $empresaId,
                        'cliente_id' => $clienteId,
                        'created_at' => NOW(),
                        'updated_at' => NOW(),
                    ]);

                    $deudaId = $deuda->id;

                    //INICIO Generar registro de bitácora
                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "campaña-rebotes-email")->where("cobro_id", "=", $idNominaAsignacion)->first();
                    $datoBitacora = [
                        'bitacora_tipo_id' => $bitacoraTipo->id,
                        'categoria' => $bitacoraTipo->descripcion,
                        'fecha' => now(),
                        'glosa' => "Email: {$this->clienteEmail} Rut: $clienteRut Estado Email: {$this->estadoEmail}",
                        'parametro1' => $this->clienteEmail,
                        'parametro2' => $this->estadoEmail,
                        'parametro3' => NULL,
                        'parametro4' =>  NULL,
                        'rut' => $clienteRut,
                        'texto' => "Email: {$this->clienteEmail} Rut: $clienteRut Estado Email: {$this->estadoEmail}",
                        'clasificacion' => 'proceso',
                        'modulo' => 'contacto',
                        'modulo_id' => $deudaId,
                        'modulo_type' => 'App\Models\Deuda',
                        'cobro_id' => $idNominaAsignacion,
                        'empresa_id' => $empresaId,
                    ];
                    Bitacora::createBitacora($datoBitacora);

                    SubNominaClass::actualizaSubNomina(0, $subnominaId, $idNominaAsignacion, $periodoActual, NULL);

                }
            }
        }        
    }
}
