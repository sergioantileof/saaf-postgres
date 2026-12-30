<?php

namespace App\Livewire\Requerimientos;

Use Exception;
use App\Exports\RequerimientosExportar;
use App\Helpers\Fechas;
use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Disco;
use App\Models\Email;
use App\Models\EmailArchivo;
use App\Models\EmailBandeja;
use App\Models\EmailMail;
use App\Models\Estado;
use App\Models\RequerimientoCategoria;
use App\Models\RequerimientoSubcategoria;
use App\Models\Subnomina;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;

class RequerimientosListado extends Component
{
    use WithPagination;

    //Filtros
    #[Url(as: 'i', except: '')]
    public $idEmailFiltro = '';
    #[Url(as: 'fe', except: '')]
    public $fechaEmail = '';
    #[Url(as: 'fef', except: '')]
    public $fechaEmailFin = '';
    #[Url(as: 'a', except: '')]
    public $asuntoEmail = '';
    #[Url(as: 'fr', except: '')]
    public $fromEmail = '';
    #[Url(as: 'e', except: '')]
    public $estadoIdEmail = '4';
    #[Url(as: 'b', except: '')]
    public $bandejaId = '1';
    #[Url(as: 'p', except: '')]
    public $periodo = '';
    #[Url(as: 'u', except: '')]
    public $userId = '';
    #[Url(as: 'p1', except: '')]
    public $parametroFiltro1 = '';
    #[Url(as: 'p2', except: '')]
    public $parametroFiltro2 = '';
    #[Url(as: 'p3', except: '')]
    public $parametroFiltro3 = '';
    #[Url(as: 'p4', except: '')]
    public $parametroFiltro4 = '';
    #[Url(as: 'p5', except: '')]
    public $parametroFiltro5 = '';
    #[Url(as: 'p6', except: '')]
    public $parametroFiltro6 = '';
    #[Url(as: 'p7', except: '')]
    public $parametroFiltro7 = '';
    #[Url(as: 'p8', except: '')]
    public $parametroFiltro8 = '';
    #[Url(as: 'sid', except: '')]
    public $subcategoriaIdFiltro = '';
    #[Url(as: 'cid', except: '')]
    public $categoriaIdFiltro = '';
    #[Url(as: 'pdf', except: '')]
    public $pdfGenerado = '';   
    #[Url(as: 'l', except: '')]
    public string $links = '';

    #[Url(as: 'f', except: false)]
    public bool $mostrarFiltros = false;

    public string $textoMostrarOcultarFiltros = 'Mostrar Filtros';


    #[Url(as: 'di', except: '')]
    public $orderByDireccion = 'desc';
    #[Url(as: 'at', except: '')]
    public $orderByAtributo = 'id';

    public array $matrizAtributos = ['id' => 'emails.id', 'asunto' => 'emails.asunto', 'fecha' => 'emails.fecha', 'user' => 'users.name', 'estado' => 'estados.titulo'];

    #[Url(as: 'rxp', except: 20)]    
    public $registrosPaginas = 20;

    public $filtrarUsuario = true;
    public $user;
    public $userName;
    public $estadoTitulo;
    
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idEmail;

    #[Url(as: 'ids', except: [])]
    public $selectedIds = [];
    
    public $totalPesoArchivos;
    public $cantidadPendiente;
    public $solicitudes;

    public $categoriaId;
    public $subcategoriaId;

    public $categoriaIdM;
    public $subcategoriaIdM;

    public $parametro_1;
    public $parametro_2;
    public $parametro_3;
    public $parametro_4;
    public $parametro_5;
    public $parametro_6;
    public $parametro_7;
    public $parametro_8;

    public $label_parametro_1;
    public $label_parametro_2;
    public $label_parametro_3;
    public $label_parametro_4;
    public $label_parametro_5;
    public $label_parametro_6;
    public $label_parametro_7;
    public $label_parametro_8;

    public $valida_parametro_1;
    public $valida_parametro_2;
    public $valida_parametro_3;
    public $valida_parametro_4;
    public $valida_parametro_5;
    public $valida_parametro_6;
    public $valida_parametro_7;
    public $valida_parametro_8;

    //Objetos
    public $bandeja;
    public $bandejas;
    public $archivos;
    public $email;
    public $emailRespuestas;
    public $emailMailFrom;
    public $emailMailTo;
    public $emailMailCc;
    public $emailArchivos;
    public $estados;
    public $categorias;
    public $categoriasM;
    public $subcategorias;
    public $subcategoriasM;
    public $feriados;

    //Archivos
    public $archivoNuevo1;
    public $archivoNuevo2;
    public $archivoNuevo3;

    public $urlImagen;
    public $type;
    public $extensiones = ["png", "jpg", "jpeg", "gif", "pdf", "PDF"];

    public $users;
    public $observacionReasignar;
    public $userReasignar;

    public $observacionCerrar;
    public $estadoIdCerrar;

    public $emailObs;

    public $emailCrear;
    public $asuntoCrear;
    public $cuerpoCrear;
    public $parametroCrear1;
    public $parametroCrear2;
    public $parametroCrear3;
    public $parametroCrear4;
    public $parametroCrear5;
    public $parametroCrear6;
    public $parametroCrear7;
    public $parametroCrear8;

    public $subcategoriasFiltros;
    public $categoriasFiltros;

    public function mount()
    {
        $this->users = User::where("requerimientos", "=", "1")->where("estado_id", "=", "1")->get();
        $this->categoriasFiltros = RequerimientoCategoria::where("bandeja_email_id", "=", $this->bandejaId)->get();

        if($this->categoriaIdFiltro > 0)
        {
            $this->subcategoriasFiltros = RequerimientoSubcategoria::where("requerimiento_categoria_id", "=", $this->categoriaIdFiltro)->get();
        }elseif($this->categoriaIdFiltro == '')
        {
            $this->subcategoriasFiltros = [];
        }

        $estado = request()->input('e');
        $usuario = request()->input('u');
        
        if(empty($estado))
        {
            $this->estadoIdEmail = 4;
        }elseif(!empty($estado)){
            $this->estadoIdEmail = $estado;
        }else{
            $this->estadoIdEmail = 4;            
        }
        
        $user = Auth::user();

        $this->userName = ucwords($user->name . ' '. $user->lastname);

        if(!empty($usuario))
        {
            $this->userId = $usuario;
        }elseif(empty($usuario) && ($user->cargo_id == 1))
        {
            $this->userId = '';
        }else
        {
            if(($this->filtrarUsuario == true) && ($this->userId == ''))
            {
                $this->userId = $user->id;
            }elseif(($this->filtrarUsuario == true) && ($this->userId != ''))
            {
                $this->userId = $this->userId;
            }
        }
        
        if($this->estadoIdEmail > 0){
            $estado = Estado::find($this->estadoIdEmail);
            $this->estadoTitulo = ucwords($estado->titulo);
        }else{
            $this->estadoTitulo = 'Todos';
        }

        $this->bandeja = EmailBandeja::find($this->bandejaId);

        $this->feriados = Fechas::getFeriados();
        $this->bandejas = EmailBandeja::where("email_bandejas.visible", "=", 1)->get();
        $this->estados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "=", "estados.id")
                                ->select("estados.id", "estados.titulo")
                                ->where("estado_modulos.modulo", "=", "requerimientos")
                                ->get();
        $this->cantidadPendiente = Email::where("emails.estado_id", "=", 4)->where("emails.email_bandeja_id", "=", $this->bandejaId)->count();

    }

    public function mostrarOcultarFiltros()
    {
        $this->mostrarFiltros = ( $this->mostrarFiltros === false ) ? true : false;
        $this->textoMostrarOcultarFiltros = ( $this->mostrarFiltros === false ) ? 'Mostrar Filtros' : 'Ocultar Filtros';
    }

    public function borrarUrl($var)
    {
        
        if($var == 'fechaEmail')
        {
            $this->fechaEmail = '';
            $this->fechaEmailFin = '';
        }elseif($var == 'asuntoEmail')
        {
            $this->asuntoEmail = '';
        }elseif($var == 'fromEmail')
        {
            $this->fromEmail = '';
        }elseif($var == 'estadoIdEmail')
        {
            $this->estadoIdEmail = '';
        }elseif($var == 'bandejaId')
        {
            $this->bandejaId = '';
        }elseif($var == 'periodo')
        {
            $this->periodo = '';
        }elseif($var == 'user')
        {
            $this->filtrarUsuario = false;
        }elseif($var == 'userF')
        {
            $this->filtrarUsuario = true;
        }
    }

    /**
     * Escucha el evento de nuevo requerimiento por WebSocket sólo si Reverb está activo
     * (BROADCAST_CONNECTION=reverb). Sin Reverb no se registra: así Livewire no muestra
     * "Laravel Echo cannot be found" en la consola.
     */
    protected function getListeners(): array
    {
        return config('broadcasting.default') === 'reverb'
            ? ['echo:RequerimientoNuevo,Requerimiento\NuevoRequerimientoEvent' => 'actualizar']
            : [];
    }

    public function actualizar()
    {
        $this->render();
    }

    public function updatedBandejaId($value)
    {
        $this->actualizar();
    }

    public function updated($variableNombre)
    {
        if( $variableNombre == 'fechaEmail' || $variableNombre == 'asuntoEmail' || $variableNombre == 'fromEmail' || $variableNombre == 'estadoIdEmail' )
        {
            $this->resetPage('page');
        }

        if ($variableNombre === 'categoriaIdFiltro') {
            $this->subcategoriaIdFiltro = '';
        }

        if ($variableNombre === 'userId') {
            $this->filtrarUsuario = (empty($this->userId)) ? false : true;
        }        
    }

    public function updating($variableNombre, $valor)
    {
        if ($variableNombre === 'categoriaIdFiltro') {
            $this->subcategoriaIdFiltro = '';
        }
    }

    public function cambioEstado($estadoId, $idEmail, $aut = false)
    {
        if( $aut == true)
        {
            Email::updateEstado($estadoId, $idEmail);
            $this->dispatch('cerrarModal', modal: "modalVistaDetalles");
            $this->dispatch('alerta', titulo: "Se realizó el cambio de estado a No Aplica");

        }else
        {
            $this->dispatch('eventoCambioEstado', titulo: "Estas seguro de cambiar el estado a No Aplica?", estadoId: $estadoId, idEmail: $idEmail);

        }
    }

    public function formFiltros()
    {

        $emailBandeja = EmailBandeja::find($this->bandejaId);

        if(!empty($emailBandeja->label_parametro_1)){
            $param_1 = explode(":", $emailBandeja->label_parametro_1);
            $this->label_parametro_1 = $param_1[0];
            $this->valida_parametro_1 = $param_1[1];
        }

        if(!empty($emailBandeja->label_parametro_2)){
            $param_2 = explode(":", $emailBandeja->label_parametro_2);
            $this->label_parametro_2 = $param_2[0];
            $this->valida_parametro_2 = $param_2[1];
        }

        if(!empty($emailBandeja->label_parametro_3)){
            $param_3 = explode(":", $emailBandeja->label_parametro_3);
            $this->label_parametro_3 = $param_3[0];
            $this->valida_parametro_3 = $param_3[1];
        }

        if(!empty($emailBandeja->label_parametro_4)){
            $param_4 = explode(":", $emailBandeja->label_parametro_4);
            $this->label_parametro_4 = $param_4[0];
            $this->valida_parametro_4 = $param_4[1];
        }

        if(!empty($emailBandeja->label_parametro_5)){
            $param_5 = explode(":", $emailBandeja->label_parametro_5);
            $this->label_parametro_5 = $param_5[0];
            $this->valida_parametro_5 = $param_5[1];
        }

        if(!empty($emailBandeja->label_parametro_6)){
            $param_6 = explode(":", $emailBandeja->label_parametro_6);
            $this->label_parametro_6 = $param_6[0];
            $this->valida_parametro_6 = $param_6[1];
        }

        if(!empty($emailBandeja->label_parametro_7)){
            $param_7 = explode(":", $emailBandeja->label_parametro_7);
            $this->label_parametro_7 = $param_7[0];
            $this->valida_parametro_7 = $param_7[1];
        }

        if(!empty($emailBandeja->label_parametro_8)){
            $param_8 = explode(":", $emailBandeja->label_parametro_8);
            $this->label_parametro_8 = $param_8[0];
            $this->valida_parametro_8 = $param_8[1];
        }
        
        $this->dispatch('abrirModal', modal: "modalVistaFiltros");


    }

    public function procesoFiltrar()
    {
        $this->userId = '';
        $this->dispatch('cerrarModal', modal: "modalVistaFiltros");
        $this->render();

    }

    public function formCrearRequerimiento()
    {

        $this->categorias = RequerimientoCategoria::where("bandeja_email_id", "=", $this->bandejaId)->get();
        $emailBandeja = EmailBandeja::find($this->bandejaId);

        if(!empty($emailBandeja->label_parametro_1)){
            $param_1 = explode(":", $emailBandeja->label_parametro_1);
            $this->label_parametro_1 = $param_1[0];
            $this->valida_parametro_1 = $param_1[1];
        }

        if(!empty($emailBandeja->label_parametro_2)){
            $param_2 = explode(":", $emailBandeja->label_parametro_2);
            $this->label_parametro_2 = $param_2[0];
            $this->valida_parametro_2 = $param_2[1];
        }

        if(!empty($emailBandeja->label_parametro_3)){
            $param_3 = explode(":", $emailBandeja->label_parametro_3);
            $this->label_parametro_3 = $param_3[0];
            $this->valida_parametro_3 = $param_3[1];
        }

        if(!empty($emailBandeja->label_parametro_4)){
            $param_4 = explode(":", $emailBandeja->label_parametro_4);
            $this->label_parametro_4 = $param_4[0];
            $this->valida_parametro_4 = $param_4[1];
        }

        if(!empty($emailBandeja->label_parametro_5)){
            $param_5 = explode(":", $emailBandeja->label_parametro_5);
            $this->label_parametro_5 = $param_5[0];
            $this->valida_parametro_5 = $param_5[1];
        }

        if(!empty($emailBandeja->label_parametro_6)){
            $param_6 = explode(":", $emailBandeja->label_parametro_6);
            $this->label_parametro_6 = $param_6[0];
            $this->valida_parametro_6 = $param_6[1];
        }

        if(!empty($emailBandeja->label_parametro_7)){
            $param_7 = explode(":", $emailBandeja->label_parametro_7);
            $this->label_parametro_7 = $param_7[0];
            $this->valida_parametro_7 = $param_7[1];
        }

        if(!empty($emailBandeja->label_parametro_8)){
            $param_8 = explode(":", $emailBandeja->label_parametro_8);
            $this->label_parametro_8 = $param_8[0];
            $this->valida_parametro_8 = $param_8[1];
        }
        
        $this->dispatch('abrirModal', modal: "modalVistaCrearRequerimiento");

    }

    public function procesoCrearRequerimiento()
    {
        $user = Auth::user();
        $bandeja = EmailBandeja::find($this->bandejaId);

        $tipo = 'requerimiento';
        $origen = 'plataforma';
        $email = $bandeja->usuario;
        $email_bandeja_id = $bandeja->id;
        $asunto = $this->asuntoCrear;
        $cuerpo = $this->cuerpoCrear;
        $fecha = NOW();
        $leido = '0';
        $respondido = '0';
        $requerimiento_subcategoria_id = $this->subcategoriaId;
        $estado_id = 4;
        $empresa_id = $user->empresa_id;
        $cobro_id = 1;
        $user_id = (empty($this->userId)) ? $user->id : $this->userId;
        $parametroCrear1 = $this->parametroCrear1;
        $parametroCrear2 = $this->parametroCrear2;
        $parametroCrear3 = $this->parametroCrear3;
        $parametroCrear4 = $this->parametroCrear4;
        $parametroCrear5 = $this->parametroCrear5;
        $parametroCrear6 = $this->parametroCrear6;
        $parametroCrear7 = $this->parametroCrear7;
        $parametroCrear8 = $this->parametroCrear8;

        $nuevoReq = Email::create([
            'origen' => $origen,
            'email' => $email,
            'email_bandeja_id' => $email_bandeja_id,
            'asunto' => $asunto,
            'cuerpo' => $cuerpo,
            'fecha' => $fecha,
            'leido' => $leido,
            'respondido' => $respondido,
            'requerimiento_subcategoria_id' => $requerimiento_subcategoria_id,
            'parametro_1' => $parametroCrear1,
            'parametro_2' => $parametroCrear2,
            'parametro_3' => $parametroCrear3,
            'parametro_4' => $parametroCrear4,
            'parametro_5' => $parametroCrear5,
            'parametro_6' => $parametroCrear6,
            'parametro_7' => $parametroCrear7,
            'parametro_8' => $parametroCrear8,
            'tipo' => $tipo,
            'estado_id' => $estado_id,
            'user_id' => $user_id,
            'empresa_id' => $empresa_id,
            'cobro_id' => $cobro_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if(empty($nuevoReq))
        {
            $this->dispatch('alerta', titulo: "Lo lamentamos, no se pudo generar el requerimiento, favor vuelve a intentarlo");

        }else{

            $idEmailReq = $nuevoReq->id;

            if(!empty($email))
            {
                list($usu, $dom) = explode("@", $email);
                $tipo = 'from';
                $nombre = NULL;
                $usuario = $usu;
                $host = $dom;
                $mail = $email;
                $mensajeId = NULL;
                $uid = NULL;
                
                EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmailReq, $empresa_id, $cobro_id);
            }
            
            if(!empty($this->asuntoCrear))
            {
                list($usu, $dom) = explode("@", $this->emailCrear);
                $tipo = 'to';
                $nombre = NULL;
                $usuario = $usu;
                $host = $dom;
                $mail = $this->emailCrear;
                $mensajeId = NULL;
                $uid = NULL;

                EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmailReq, $empresa_id, $cobro_id);
            }

            $this->dispatch('cerrarModal', modal: "modalVistaCrearRequerimiento");
            $this->dispatch('alerta', titulo: "Se generó con éxito el requerimiento ID: " . $idEmailReq);
            $this->mount();
            $this->render();
        }

    }

    public function formReasignar()
    {
        if( count($this->selectedIds) <= 0 )
        {

            $this->dispatch('alerta', titulo: "Debes seleccionar a lo menos 1 registro.");

        }else{

            $this->dispatch('abrirModal', modal: "modalVistaReasignar");

        }
    }

    public function procesoReasignar()
    {
        if( empty($this->userReasignar) )
        {
            
            $this->dispatch('alerta', titulo: "Debes seleccionar el usuario.");
            $this->dispatch('cerrarModal', modal: "modalVistaReasignar");
            
        }else{


            foreach($this->selectedIds as $idEmail)
            {
                $update['user_id'] = $this->userReasignar;
                Email::updateParametros($update, $idEmail);                    
            }

            $this->reset(['selectedIds', 'userReasignar']);
            $this->dispatch('cerrarModal', modal: "modalVistaReasignar");
            $this->dispatch('alerta', titulo: "Se reasignó correctamente el usuario a los requerimientos seleccionados.");

        }
    }

    public function formCerrar()
    {
        if( count($this->selectedIds) <= 0 )
        {

            $this->dispatch('alerta', titulo: "Debes seleccionar a lo menos 1 registro.");

        }else{

            $this->dispatch('abrirModal', modal: "modalVistaCerrar");

        }
    }

    public function procesoCerrar()
    {
        $feriados = Fechas::getFeriados();

        if( empty($this->estadoIdCerrar) )
        {
            
            $this->dispatch('alerta', titulo: "Debes seleccionar el Estado.");
            $this->dispatch('cerrarModal', modal: "modalVistaCerrar");
            
        }else{

            foreach($this->selectedIds as $idEmail)
            {

                $email = Email::find($idEmail);
                $bandeja = EmailBandeja::find($email->email_bandeja_id);
                
                $sla_tipo = $bandeja->sla_tipo;
                $sla_valor = $bandeja->sla_valor;
                $respuesta_a = $email->mensaje_id;
                $Msgn = NULL;
                $mensajeId = NULL;
                $cuerpo = $this->observacionCerrar;
                $fecha = now();
                $estadoId = $this->estadoIdCerrar;

                $update['estado_id'] = $this->estadoIdCerrar;

                //20 = respondido ; 21 = no aplica
                if( $estadoId == 20 || $estadoId == 21 )
                {

                    Email::updateEmailHeaderIdEmail($idEmail, $sla_tipo, $sla_valor, $mensajeId, $cuerpo, $fecha, $feriados, $estadoId);

                }else{
                    
                    Email::updateParametros($update, $idEmail);

                }

            }

            $this->reset(['selectedIds', 'observacionCerrar', 'estadoIdCerrar']);
            $this->dispatch('cerrarModal', modal: "modalVistaCerrar");
            $this->dispatch('alerta', titulo: "Se ejecutó el cambio de estado.");

        }
    }

    public function descargarAdjunto($idArchivo)
    {
        redirect()->route('exportar.descarga.archivo.mail', $idArchivo);
    }

    public function formAgregarObservacion($idEmail)
    {
        $this->idEmail = $idEmail;
        $this->emailObs = Email::find($idEmail);
        $this->dispatch('abrirModal', modal: "modalAgregarObservacion");

    }

    public function procesoAgregarObservacion()
    {

        $user = Auth::user();
        $email = Email::find($this->idEmail);

        $tipo = 'observación';
        $origen = 'plataforma';
        $emailUser = $email->email;
        $email_bandeja_id = $email->email_bandeja_id;
        $mensaje_id = Str::random(30);
        $asunto = $email->asunto;
        $cuerpo = $this->cuerpoCrear;
        $fecha = NOW();
        $leido = '0';
        $respondido = '0';
        $sla = '0';
        $sla_estado = 'cumple';
        $respondido_fecha = NOW();
        $respondido_mensaje_id = $email->mensaje_id;
        $requerimiento_subcategoria_id = $email->requerimiento_subcategoria_id;
        $estado_id = 20;
        $empresa_id = $email->empresa_id;
        $cobro_id = $email->cobro_id;
        $user_id = (empty($this->userId)) ? $user->id : $this->userId;

        if(empty($this->cuerpoCrear))
        {
            $this->dispatch('alerta', titulo: "Debes agregar una observación.");

        }else{

            $nuevoReq = Email::create([
                'origen' => $origen,
                'email' => $emailUser,
                'email_bandeja_id' => $email_bandeja_id,
                'mensaje_id' => $mensaje_id,
                'asunto' => $asunto,
                'cuerpo' => $cuerpo,
                'fecha' => $fecha,
                'leido' => $leido,
                'respondido' => $respondido,
                'requerimiento_subcategoria_id' => $requerimiento_subcategoria_id,
                'respondido_mensaje_id' => $respondido_mensaje_id,
                'respondido_fecha' => $respondido_fecha,
                'sla' => $sla,
                'sla_estado' => $sla_estado,
                'tipo' => $tipo,
                'estado_id' => $estado_id,
                'user_id' => $user_id,
                'empresa_id' => $empresa_id,
                'cobro_id' => $cobro_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            if(empty($nuevoReq))
            {
                $this->dispatch('alerta', titulo: "Lo lamentamos, no se pudo ingresar la observación, favor vuelve a intentarlo");

            }else{

                $idEmailReq = $nuevoReq->id;

                $this->dispatch('cerrarModal', modal: "modalAgregarObservacion");
                $this->dispatch('alerta', titulo: "Se generó con éxito la observación ID: " . $idEmailReq);
                $this->mount();
                $this->render();
            }
        }

    }

    public function verAdjuntos($idEmail)
    {
        $this->dispatch('cerrarModal', modal: "modalVistaArchivoImagen");
        $this->idEmail = $idEmail;
        $this->archivos = EmailArchivo::where("email_archivos.email_id", "=", $idEmail)->get();
        $this->dispatch('abrirModal', modal: "modalVistaArchivos");
    }

    public function verAdjuntoImagen($idEmail, $idArchivo)
    {
        $this->reset(['urlImagen', 'type']);
        $disk = Storage::class;
        $discoId = 1;
        $disco = Disco::find($discoId);
    
        if( $disco->driver == 'sftp')
        {
    
            $disk = Storage::build([
                'driver' => $disco->driver,
                'host' => $disco->url,
                'username' => $disco->nombre,
                'password' => Crypt::decryptString($disco->clave),
                'port' => $disco->puerto,
                'root' => '',
                'timeout' => $disco->tiempo,
            ]);
    
        }elseif( $disco->driver == 's3')
        {
    
            $disk = Storage::build([
                'driver' => $disco->driver,
                'key' => $disco->key,
                'secret' => Crypt::decryptString($disco->clave),
                'region' => $disco->region,
                'bucket' => $disco->nombre,
                'url' => $disco->url
            ]);
    
        }

        $this->dispatch('cerrarModal', modal: "modalVistaArchivos");
        $this->idEmail = $idEmail;
        $archivo = EmailArchivo::where("email_archivos.id", "=", $idArchivo)->whereIn("email_archivos.extension", $this->extensiones)->first();
        $url = $disco->ruta.$archivo->nombre;
        $this->urlImagen = $disk->temporaryUrl($url, now()->addHour());
        $this->type = $archivo->type;

        $this->dispatch('actualizaDocumento', url:$this->urlImagen);

        $this->dispatch('abrirModal', modal: "modalVistaArchivoImagen");
    }

    public function crearDigitacion(int $idEmail, int $idArchivo)
    {

        $this->idEmail = $idEmail;
        $archivo = EmailArchivo::where("email_archivos.id", "=", $idArchivo)->whereIn("email_archivos.extension", $this->extensiones)->first();
        $archivoNombre = $archivo->ruta;

        $nomina_id = 1;
        $periodoActual = date("Y-m-01");
        $user_id = $this->userId;
        $empresa_id = Auth::user()->empresa_id;
        $rut = 99999999;

        //Selecciono si existe subnomina para el período
        $subnominaActual = Subnomina::where("cobro_id", $nomina_id)->where("periodo", $periodoActual)->first();
        if( !empty($subnominaActual) )
        {
            $subnomina_id = $subnominaActual->id;
        }else{
            //GENERA LA SUBNOMINA
            $subnomina = Subnomina::create([
                'periodo' => $periodoActual,
                'archivo' => "Digitación periodo " . $periodoActual,
                'cantidad' => NULL,
                'total' => NULL,
                'asegurados' => NULL,
                'empresas' => NULL,
                'user_id' => $user_id,
                'cobro_id' => $nomina_id,
                'empresa_id' => $empresa_id,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);
            $subnomina_id = $subnomina->id;
        }//FIN if( !empty($subnominaActual) )

        $insertDeuda['key'] = $rut;
        $insertDeuda['rut'] = $rut;
        $insertDeuda['poliza'] = $rut;
        $insertDeuda['estado'] = "por digitar";
        $insertDeuda['imagen_1'] = $archivoNombre;
        $insertDeuda['requerimiento_id'] = $idEmail;
        $insertDeuda['estado_id'] = 1;
        $insertDeuda['user_id'] = $user_id;
        $insertDeuda['subnomina_id'] = $subnomina_id;
        $insertDeuda['cobro_id'] = $nomina_id;
        $insertDeuda['empresa_id'] = $empresa_id;
        $insertDeuda['cliente_id'] = NULL;
        $insertDeuda['created_at'] = NOW();
        $insertDeuda['updated_at'] = NOW();
        $deudaNew = Deuda::createDeuda($insertDeuda);
        $id = $deudaNew->id;

        $this->dispatch('cerrarModal', modal: "modalVistaArchivos");

        $this->dispatch('alerta', titulo: "Se generó con éxito digitación ID: " . $id);

    }

    public function updatedCategoriaId($value)
    {
        $this->subcategoriasM = RequerimientoSubcategoria::where("requerimiento_categoria_id", "=", $value)->get();
    }
    
    public function updatedCategoriaIdFiltro($value)
    {
        $this->subcategoriaIdFiltro = '';
        $this->subcategoriasFiltros = RequerimientoSubcategoria::where("requerimiento_categoria_id", "=", $value)->get();
    }

    public function cambioSubcategoria($idEmail)
    {
        $this->idEmail = $idEmail;
        $email = Email::find($idEmail);
        $emailBandeja = EmailBandeja::find($email->email_bandeja_id);
        $this->subcategoriaIdM = $email->requerimiento_subcategoria_id;

        if(!empty($emailBandeja->label_parametro_1)){
            $param_1 = explode(":", $emailBandeja->label_parametro_1);
            $this->label_parametro_1 = $param_1[0];
            $this->valida_parametro_1 = $param_1[1];
        }

        if(!empty($emailBandeja->label_parametro_2)){
            $param_2 = explode(":", $emailBandeja->label_parametro_2);
            $this->label_parametro_2 = $param_2[0];
            $this->valida_parametro_2 = $param_2[1];
        }

        if(!empty($emailBandeja->label_parametro_3)){
            $param_3 = explode(":", $emailBandeja->label_parametro_3);
            $this->label_parametro_3 = $param_3[0];
            $this->valida_parametro_3 = $param_3[1];
        }

        if(!empty($emailBandeja->label_parametro_4)){
            $param_4 = explode(":", $emailBandeja->label_parametro_4);
            $this->label_parametro_4 = $param_4[0];
            $this->valida_parametro_4 = $param_4[1];
        }

        if(!empty($emailBandeja->label_parametro_5)){
            $param_5 = explode(":", $emailBandeja->label_parametro_5);
            $this->label_parametro_5 = $param_5[0];
            $this->valida_parametro_5 = $param_5[1];
        }

        if(!empty($emailBandeja->label_parametro_6)){
            $param_6 = explode(":", $emailBandeja->label_parametro_6);
            $this->label_parametro_6 = $param_6[0];
            $this->valida_parametro_6 = $param_6[1];
        }

        if(!empty($emailBandeja->label_parametro_7)){
            $param_7 = explode(":", $emailBandeja->label_parametro_7);
            $this->label_parametro_7 = $param_7[0];
            $this->valida_parametro_7 = $param_7[1];
        }

        if(!empty($emailBandeja->label_parametro_8)){
            $param_8 = explode(":", $emailBandeja->label_parametro_8);
            $this->label_parametro_8 = $param_8[0];
            $this->valida_parametro_8 = $param_8[1];
        }

        $this->parametro_1 = $email->parametro_1;
        $this->parametro_2 = $email->parametro_2;
        $this->parametro_3 = $email->parametro_3;
        $this->parametro_4 = $email->parametro_4;
        $this->parametro_5 = $email->parametro_5;
        $this->parametro_6 = $email->parametro_6;
        $this->parametro_7 = $email->parametro_7;
        $this->parametro_8 = $email->parametro_8;

        $this->solicitudes = $email->solicitudes;

        $subcategoria = RequerimientoSubcategoria::find($this->subcategoriaIdM);
        $this->categoriaIdM = $subcategoria->requerimiento_categoria_id;
        $this->categoriasM = RequerimientoCategoria::where("bandeja_email_id", "=", $this->bandejaId)->get();
        $this->subcategoriasM = RequerimientoSubcategoria::where("requerimiento_categoria_id", "=", $this->categoriaIdM)->get();

        $this->dispatch('abrirModal', modal: "modalCambioSubcategoria");
    }

    public function actualizaSubcategoria()
    {

        $update['parametro_1'] = (!empty($this->parametro_1)) ? $this->parametro_1 : NULL;
        $update['parametro_2'] = (!empty($this->parametro_2)) ? $this->parametro_2 : NULL;
        $update['parametro_3'] = (!empty($this->parametro_3)) ? $this->parametro_3 : NULL;
        $update['parametro_4'] = (!empty($this->parametro_4)) ? $this->parametro_4 : NULL;
        $update['parametro_5'] = (!empty($this->parametro_5)) ? $this->parametro_5 : NULL;
        $update['parametro_6'] = (!empty($this->parametro_6)) ? $this->parametro_6 : NULL;
        $update['parametro_7'] = (!empty($this->parametro_7)) ? $this->parametro_7 : NULL;
        $update['parametro_8'] = (!empty($this->parametro_8)) ? $this->parametro_8 : NULL;
        $update['requerimiento_subcategoria_id'] = (int)$this->subcategoriaIdM;
        $update['solicitudes'] = (empty($this->solicitudes)) ? 1 : (int)$this->solicitudes;
        
        Email::updateParametros($update, $this->idEmail);

        $this->reset(['parametro_1', 'parametro_2', 'parametro_3', 'parametro_4', 'parametro_5', 'parametro_6', 'parametro_7', 'parametro_8']);

        $this->dispatch('cerrarModal', modal: "modalCambioSubcategoria");
        $this->render();
    }

    public function verDetalle($idEmail)
    {
        $this->idEmail = $idEmail;
        $this->email = Email::where("emails.id", "=", $idEmail)->first();
        $this->emailRespuestas = Email::where("emails.respondido_mensaje_id", "=", $this->email->mensaje_id)->get();
        $this->emailMailFrom = EmailMail::where("email_mails.email_id", "=", $idEmail)->where("email_mails.tipo", "=", "from")->first();
        $this->emailMailTo = EmailMail::where("email_mails.email_id", "=", $idEmail)->where("email_mails.tipo", "=", "to")->get();
        $this->emailMailCc = EmailMail::where("email_mails.email_id", "=", $idEmail)->where("email_mails.tipo", "=", "cc")->get();
        $this->emailArchivos = EmailArchivo::where("email_archivos.email_id", "=", $idEmail)->get();
        
        $emailBandeja = EmailBandeja::find($this->email->email_bandeja_id);

        if(!empty($emailBandeja->label_parametro_1)){
            $param_1 = explode(":", $emailBandeja->label_parametro_1);
            $this->label_parametro_1 = $param_1[0];
            $this->valida_parametro_1 = $param_1[1];
        }

        if(!empty($emailBandeja->label_parametro_2)){
            $param_2 = explode(":", $emailBandeja->label_parametro_2);
            $this->label_parametro_2 = $param_2[0];
            $this->valida_parametro_2 = $param_2[1];
        }

        if(!empty($emailBandeja->label_parametro_3)){
            $param_3 = explode(":", $emailBandeja->label_parametro_3);
            $this->label_parametro_3 = $param_3[0];
            $this->valida_parametro_3 = $param_3[1];
        }

        if(!empty($emailBandeja->label_parametro_4)){
            $param_4 = explode(":", $emailBandeja->label_parametro_4);
            $this->label_parametro_4 = $param_4[0];
            $this->valida_parametro_4 = $param_4[1];
        }

        if(!empty($emailBandeja->label_parametro_5)){
            $param_5 = explode(":", $emailBandeja->label_parametro_5);
            $this->label_parametro_5 = $param_5[0];
            $this->valida_parametro_5 = $param_5[1];
        }

        if(!empty($emailBandeja->label_parametro_6)){
            $param_6 = explode(":", $emailBandeja->label_parametro_6);
            $this->label_parametro_6 = $param_6[0];
            $this->valida_parametro_6 = $param_6[1];
        }

        if(!empty($emailBandeja->label_parametro_7)){
            $param_7 = explode(":", $emailBandeja->label_parametro_7);
            $this->label_parametro_7 = $param_7[0];
            $this->valida_parametro_7 = $param_7[1];
        }

        if(!empty($emailBandeja->label_parametro_8)){
            $param_8 = explode(":", $emailBandeja->label_parametro_8);
            $this->label_parametro_8 = $param_8[0];
            $this->valida_parametro_8 = $param_8[1];
        }

        $this->parametro_1 = $this->email->parametro_1;
        $this->parametro_2 = $this->email->parametro_2;
        $this->parametro_3 = $this->email->parametro_3;
        $this->parametro_4 = $this->email->parametro_4;
        $this->parametro_5 = $this->email->parametro_5;
        $this->parametro_6 = $this->email->parametro_6;
        $this->parametro_7 = $this->email->parametro_7;
        $this->parametro_8 = $this->email->parametro_8;

        foreach($this->emailArchivos as $emailArchivo)
        {
            $this->totalPesoArchivos += $emailArchivo->size;
        }

        $this->totalPesoArchivos = round($this->totalPesoArchivos/1024);

        $this->dispatch('abrirModal', modal: "modalVistaDetalles");
    }

    public function agendarExportarRequerimientosUsuarios()
    {

        if(empty($this->fechaEmail))
        {

            $this->dispatch('alerta', titulo: "Debe seleccionar una fecha");

        }else{

            $matriz = [
                "fechaInicio" => $this->fechaEmail,
                "fechaFin" => (!empty($this->fechaEmailFin)) ? $this->fechaEmailFin : $this->fechaEmail
            ];

            $Fecha = date("Y-m-d");
            $user = Auth::user();
            $Proceso = "exportar-requerimientos-usuarios";
            $UserId = $user->id;
            $CobroId = 1;
            $UserAsignaId = (empty($this->userId)) ? NULL : $this->userId;
            $nomina = Cobro::find($CobroId);
            $EmpresaId = $nomina->empresa_id;
            $SubnominaId = NULL;
            $Archivo = NULL;
            $Periodo = $this->fechaEmail;
            $FechaEntrega = $this->fechaEmail;
            $Parametro1 = $this->bandejaId;
            $Parametro2 = $this->categoriaIdFiltro;
            $Parametro3 = $this->subcategoriaIdFiltro;
            $observacion = NULL;
            $Matriz = $matriz;
            $Accion = 'ejecutar';
            $Hora = NULL;
            
            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $observacion, $Matriz, $Accion, $Hora);

            $this->dispatch('alerta', titulo: "Se ha agendado la generación de los directorios con los requerimientos, ID: " . $agenda->id);
        
        }

    }

    public function generarReporteExcel()
    {
        $bandejaId = $this->bandejaId;
        $fechaEmail = $this->fechaEmail;
        $userId = $this->userId;
        $estadoIdEmail = $this->estadoIdEmail;

        $NombreArchivo  = 'Detalle_Requerimientos';
        $NombreArchivo .= (!empty($bandejaId)) ? '_'.$bandejaId : NULL;
        $NombreArchivo .= (!empty($fechaEmail)) ? '_'.$fechaEmail : NULL;
        $NombreArchivo .= (!empty($fechaEmailFin)) ? '_'.$fechaEmailFin : NULL;
        $NombreArchivo .= (!empty($userId)) ? '_'.$userId : NULL;
        $NombreArchivo .= (!empty($estadoIdEmail)) ? '_'.$estadoIdEmail : NULL;                        
        $NombreArchivo .= '.xlsx';

        if(empty($fechaEmail))
        {
        
            $this->dispatch('alerta', titulo: "La fecha es obligatoria");
        
        }else
        {

            $requerimientos = Email::with(['archivos', 'archivosPdfs'])
                                ->leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                                ->leftJoin("requerimiento_categorias", "requerimiento_categorias.id", "=", "requerimiento_subcategorias.requerimiento_categoria_id")
                                ->leftJoin("users", "users.id", "=", "emails.user_id")
                                ->leftJoin("estados", "estados.id", "=", "emails.estado_id")
                                ->select(
                                        "emails.id",
                                        "emails.asunto",
                                        "emails.solicitudes",
                                        DB::Raw(\App\Support\SqlCompat::formatoFecha("emails.fecha", "DD-MM-YYYY")." AS fecha"),
                                        DB::Raw(\App\Support\SqlCompat::formatoFecha("emails.fecha", "HH24:MI:SS")." AS hora"),
                                        "requerimiento_subcategorias.titulo as subcategoria",
                                        "requerimiento_categorias.titulo as categoria",
                                        "users.name as name",
                                        "users.lastname as lastname",
                                        "estados.titulo as estado"
                                )
                                ->when(!empty($this->categoriaIdFiltro), fn ($query) => 
                                    $query->where("requerimiento_categorias.id", "=", $this->categoriaIdFiltro)
                                )                                
                                ->when(!empty($this->bandejaId), fn ($query) => 
                                    $query->where("emails.email_bandeja_id", "=", $this->bandejaId)
                                )
                                ->when(!empty($this->subcategoriaIdFiltro), fn ($query) => 
                                    $query->where("emails.requerimiento_subcategoria_id", "=", $this->subcategoriaIdFiltro)
                                )                                
                                ->when(!empty($this->asuntoEmail), fn ($query) => 
                                    $query->where("emails.asunto", "like", "%$this->asuntoEmail%")
                                )
                                ->when(!empty($this->fechaEmail) && empty($this->fechaEmailFin), fn ($query) => 
                                    $query->where(DB::Raw(\App\Support\SqlCompat::formatoFecha("emails.fecha", "YYYY-MM-DD")), "=", $this->fechaEmail)
                                )
                                ->when(!empty($this->fechaEmail) && !empty($this->fechaEmailFin), fn ($query) => 
                                    $query->whereBetween("emails.fecha", [$this->fechaEmail . " 00:00:00", $this->fechaEmailFin . " 23:59:59"])
                                )
                                ->when(!empty($this->estadoIdEmail), fn ($query) => 
                                    $query->where("emails.estado_id", "=", $this->estadoIdEmail)
                                )
                                ->when(!empty($this->userId), fn ($query) => 
                                    $query->where("emails.user_id", "=", $this->userId)
                                )
                                ->orderBy("emails.id", "asc")
                                ->get();

                if( $requerimientos->count() > 0)
                {

                    return Excel::download(new RequerimientosExportar($requerimientos), $NombreArchivo);

                }else
                {

                    $this->dispatch('alerta', titulo: "No se puede generar el reporte dado que no existen registros");

                }
        }
    }

    public function ordenarQuery($atributo, $direccion)
    {
        $this->orderByDireccion = $direccion;
        $this->orderByAtributo = $atributo;
        $this->mount();
        $this->render();
    }

    public function generarPDF($idEmail, $largo, $ancho)
    {

        try{

            $email = Email::find($idEmail);
            $nombreArchivo = $email->id . '_detalle_email.pdf';
            $cuerpo = empty($email->cuerpo) ? NULL : ($email->cuerpo);
            $asunto = empty($email->asunto) ? NULL : $email->asunto;
            $datos = ['cuerpo' => $cuerpo, 'asunto' => $asunto];
            $pdf = Pdf::loadView("web.pdf.requerimiento_email_pdf", $datos);
            $pdf->setPaper(array(0, 0, $largo, $ancho), 'landscape'); 
            $pdf->setOption(['dpi' => 180]);//landscape / portrait
            $pdf->setOption('margin-top', 10);
            $pdf->setOption('margin-bottom', 10);
            $pdf->setOption('isHtml5ParserEnabled', true);
            // SEGURIDAD (H-02): el cuerpo viene de correos externos: nunca ejecutar PHP ni JavaScript.
            $pdf->setOption('isPhpEnabled', false);
            $pdf->setOption('isJavascriptEnabled', false);

            return response()->streamDownload(function() use($pdf){
                try{

                    echo $pdf->stream();
                    $this->dispatch('cerrarModal', modal: "modalVistaDetalles");

                }catch(Exception $e)
                {
                    Log::info($e);

                    $this->dispatch('cerrarModal', modal: "modalVistaDetalles");
                    $this->dispatch('alerta', titulo: "No se pudo generar el PDF<br><br>Error: " . $e->getMessage());

                }

            }, $nombreArchivo);

        }catch(Exception $e)
        {

            $this->dispatch('cerrarModal', modal: "modalVistaDetalles");
            $this->dispatch('alerta', titulo: "No se pudo generar el PDF<br><br>Error: " . $e->getMessage());

        }
    }

    public function render()
    {
        $requerimientos = Email::
                            leftJoin("email_mails", function($join){
                                                $join->on("email_mails.email_id", "=", "emails.id");
                                                $join->on("email_mails.tipo", "=", DB::raw("'from'"));
                            })
                            ->leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                            ->leftJoin("requerimiento_categorias", "requerimiento_categorias.id", "=", "requerimiento_subcategorias.requerimiento_categoria_id")
                            ->leftJoin("estados", "estados.id", "=", "emails.estado_id")
                            ->leftJoin("users", "users.id", "=", "emails.user_id")
                            ->select(
                                    "emails.*",
                                    "email_mails.nombre",
                                    "email_mails.mail",
                                    "emails.solicitudes",
                                    "requerimiento_categorias.titulo as categoria",
                                    DB::Raw("(SELECT COUNT(*) FROM email_archivos WHERE email_archivos.email_id = emails.id) as archivos_count")
                            )
                            ->when(!empty($this->fromEmail), fn ($query) => 
                                $query->where("email_mails.mail", "like", "%$this->fromEmail%")
                            )
                            ->when(!empty($this->categoriaIdFiltro), fn ($query) => 
                                $query->where("requerimiento_categorias.id", "=", $this->categoriaIdFiltro)
                            )                            
                            ->when(!empty($this->idEmailFiltro), fn ($query) => 
                                $query->where("emails.id", "=", $this->idEmailFiltro)
                            )
                            ->when(!empty($this->bandejaId), fn ($query) => 
                                $query->where("emails.email_bandeja_id", "=", $this->bandejaId)
                            )
                            ->when(!empty($this->subcategoriaIdFiltro), fn ($query) => 
                                $query->where("emails.requerimiento_subcategoria_id", "=", $this->subcategoriaIdFiltro)
                            )
                            ->when(!empty($this->asuntoEmail), fn ($query) => 
                                $query->where("emails.asunto", "like", "%$this->asuntoEmail%")
                            )
                            ->when(!empty($this->fechaEmail) && empty($this->fechaEmailFin), fn ($query) => 
                                $query->where(DB::Raw(\App\Support\SqlCompat::formatoFecha("emails.fecha", "YYYY-MM-DD")), "=", $this->fechaEmail)
                            )
                            ->when(!empty($this->fechaEmail) && !empty($this->fechaEmailFin), fn ($query) => 
                                $query->whereBetween("emails.fecha", [$this->fechaEmail . " 00:00:00", $this->fechaEmailFin . " 23:59:59"])
                            )
                            ->when(!empty($this->estadoIdEmail), fn ($query) => 
                                $query->where("emails.estado_id", "=", $this->estadoIdEmail)
                            )
                            ->when(!empty($this->periodo), fn ($query) => 
                                $query->where(DB::Raw(\App\Support\SqlCompat::formatoFecha("emails.fecha", "YYYY-MM-01")), "=", $this->periodo)
                            )
                            ->when(!empty($this->userId), fn ($query) => 
                                $query->where("emails.user_id", "=", $this->userId)
                            )
                            ->when(!empty($this->parametroFiltro1), fn ($query) => 
                                $query->where("emails.parametro_1", "=", $this->parametroFiltro1)
                            )
                            ->when(!empty($this->parametroFiltro2), fn ($query) => 
                                $query->where("emails.parametro_2", "=", $this->parametroFiltro2)
                            )
                            ->when(!empty($this->parametroFiltro3), fn ($query) => 
                                $query->where("emails.parametro_3", "=", $this->parametroFiltro3)
                            )
                            ->when(!empty($this->parametroFiltro4), fn ($query) => 
                                $query->where("emails.parametro_4", "=", $this->parametroFiltro4)
                            )
                            ->when(!empty($this->parametroFiltro5), fn ($query) => 
                                $query->where("emails.parametro_5", "=", $this->parametroFiltro5)
                            )
                            ->when(!empty($this->parametroFiltro6), fn ($query) => 
                                $query->where("emails.parametro_6", "=", $this->parametroFiltro6)
                            )
                            ->when(!empty($this->parametroFiltro7), fn ($query) => 
                                $query->where("emails.parametro_7", "=", $this->parametroFiltro7)
                            )
                            ->when(!empty($this->parametroFiltro8), fn ($query) => 
                                $query->where("emails.parametro_8", "=", $this->parametroFiltro8)
                            )
                            ->when(!empty($this->pdfGenerado), fn ($query) => 
                                $query->where("emails.pdf_email", "=", $this->pdfGenerado)
                            )
                            ->when($this->links === '1', fn ($query) => 
                                $query->where("emails.links", "=", "1")
                            )
                            ->when($this->links === '0', fn ($query) => 
                                $query->where("emails.links", "=", "0")
                            )                            
                            ->orderBy($this->matrizAtributos[$this->orderByAtributo], $this->orderByDireccion)
                            ->paginate($this->registrosPaginas);

        return view('livewire.requerimientos.requerimientos-listado', compact('requerimientos'));
    }

}