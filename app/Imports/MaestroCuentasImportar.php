<?php

namespace App\Imports;

use Exception;
use App\Models\Poliza;
use App\Models\SaldoCliente;
use App\Models\SaldoDocumento;
use App\Models\SaldoClienteResumen;
use App\Models\Cobro;
use App\Models\AgendaProceso;
use App\Helpers\Rut;
use App\Helpers\Texto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MaestroCuentasImportar
{

    public int $lineas_procesadas = 0;
    public int $lineas_procesadas01 = 0;
    public int $lineas_procesadas02 = 0;
    public int $lineas_procesadasPOL = 0;

    public $agendaId;
    public $emailUser;
    public $archivo;
    public $periodo;
    public $cobroId;

    public $disk;
    public $descarga;
    public $rutaBusquedaS3;
    public $rutaDescarga;
    public $rutaArchivoLocal;
    public $storageLocal;
    public $categoriaAgenda;

    public function __construct($agendaId, $emailUser, $archivo, $periodo, $cobroId)
    {
        $this->categoriaAgenda = 'maestro cuentas';
        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->archivo = $archivo;
        $this->periodo = $periodo;
        $this->cobroId = $cobroId;
        $this->storageLocal = Storage::disk('public'); 

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

        $this->disco();
        $this->truncateTables();
        $this->descargarArchivo();

    }

    public function truncateTables()
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Vaciando tablas', 'vaceo tablas', $this->categoriaAgenda);
        
        SaldoCliente::where("saldo_clientes.created_at", ">=", "2026-01-01 00:00:00")->delete();
        SaldoDocumento::where("saldo_documentos.created_at", ">=", "2026-01-01 00:00:00")->delete();
    }

    public function disco()
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Accediendo al disco', 'acceso disco', $this->categoriaAgenda);

        $cobro = Cobro::find($this->cobroId);
        $driver = $cobro->importar;
        $key = $cobro->disco_key;
        $clave = $cobro->disco_clave;
        $region = $cobro->disco_region;
        $nombre = $cobro->disco_nombre;
        $url = $cobro->disco_url;
        $ruta = $cobro->disco_ruta;

        if( $driver == 'sftp' ){

                $disk = Storage::build([
                    'driver' => $driver,
                    'host' => $url,
                    'username' => $nombre,
                    'password' => $clave,
                    'port' => 9222,
                    'root' => '',//$rutaS3
                    'timeout' => 30,
                ]);

            }elseif( $driver == 's3' ){

                $disk = Storage::build([
                    'driver' => $driver,
                    'key' => $key,
                    'secret' => $clave,
                    'region' => $region,
                    'bucket' => $nombre,
                    'url' => $url
                ]);

            }

        $this->disk = $disk;
        $this->rutaDescarga = $ruta;
        $this->rutaBusquedaS3 = $ruta . $this->archivo;
        $this->rutaArchivoLocal = $ruta . $this->archivo;
    }

    public function descargarArchivo()
    {
        ini_set('memory_limit', '4096M');

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia descarga de archivo', 'descarga archivo', $this->categoriaAgenda);

        try{
        
            $existe = $this->disk->exists($this->rutaBusquedaS3);

            if($existe)
            {

                $stream = $this->disk->readStream($this->rutaBusquedaS3);
                $this->descarga = $this->storageLocal->writeStream($this->rutaBusquedaS3, $stream);

                if($this->descarga)
                {
                    AgendaProceso::updateAgenda($this->agendaId, 16, 'Descarga realizada con éxito', 'descarga archivo', $this->categoriaAgenda);
                }else
                {
                    AgendaProceso::updateAgenda($this->agendaId, 16, 'No se puedo realizar la descarga', 'descarga archivo', $this->categoriaAgenda);
                }

                fclose($stream);

            }else
            {

                AgendaProceso::updateAgenda($this->agendaId, 17, 'No existe el archivo: ' . $this->rutaBusquedaS3, 'descarga archivo', $this->categoriaAgenda);
                exit;

            }

        }catch(Exception $e)
        {
            Log::info($e->getMessage());
        }

    }

    public function largoInsert(): int 
    {
        return 1000;
    }

    public function largoRegistroAvance(): int 
    {
        return 100000;
    }

    public function generarImportacion()
    {
        ini_set('memory_limit', '4096M');

        if($this->descarga)
        {
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia proceso de lectura del archivo', 'lectura archivo', $this->categoriaAgenda);

            $archivo = $this->storageLocal->path($this->rutaBusquedaS3);

            $manejo_del_archivo = fopen($archivo, "r");
            
            $matrizInsert01 = [];
            $matrizInsert02 = [];
            $matrizInsertPOL = [];

            if($manejo_del_archivo)
            {
            
                AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de filas del archivo', 'iteración archivo', $this->categoriaAgenda);

                try{

                    while(($linea = fgets($manejo_del_archivo)) !== false)
                    {

                        $tipoRegistro = substr($linea, 0, 2);

                        if($tipoRegistro == '01')
                        {

                            $tipo_cliente = substr($linea, 2, 6);
                            $contrato1 = substr($linea, 8, 19);
                            $numero_contrato_relacion = substr($linea, 27, 19);
                            $producto = substr($linea, 46, 12);
                            $rut_titular = substr($linea, 58, 10);
                            $nombres_titular = substr($linea, 68, 30);
                            $apellidos_titular = substr($linea, 98, 30);
                            $email_titular = substr($linea, 128, 55);
                            $fecha_apertura1 = substr($linea, 183, 8);
                            $fecha_cambio_estado1 = substr($linea, 191, 8);
                            $hora_ultimo_cambio_estado = substr($linea, 199, 6);
                            $disponible_total_pesos = str_replace("+", "", substr($linea, 205, 11));//tiene signo
                            $tarifa_contrato = substr($linea, 216, 23);
                            $numero_compras_ciclo = substr($linea, 239, 6);
                            $monto_compras_ciclo_pesos = substr($linea, 245, 10);
                            $numero_abonos_ciclo = substr($linea, 255, 6);
                            $monto_total_abonos_ciclo = substr($linea, 261, 10);
                            $numero_giros_ciclo = substr($linea, 271, 6);
                            $monto_giros_ciclo_pesos = substr($linea, 277, 10);
                            $numero_transacciones_internacionales_ciclo = substr($linea, 287, 6);
                            $monto_transacciones_internacionales_ciclo = substr($linea, 293, 11);//con 2 decimales
                            $numero_compras_anio = substr($linea, 304, 6);
                            $monto_total_compra_anio = substr($linea, 310, 10);
                            $numero_giros_anio = substr($linea, 320, 6);
                            $monto_total_giro_anio = substr($linea, 326, 10);
                            $numero_transacciones_internacionales_anio = substr($linea, 336, 6);
                            $monto_transacciones_internacionales_anio = substr($linea, 342, 11);
                            $fecha_ultimo_abono = substr($linea, 353, 8);
                            $cantidad_tarjetas_cuenta = substr($linea, 361, 4);
                            $estado_contrato_cuenta = substr($linea, 365, 3);
                            $sucursal_despacho = substr($linea, 368, 7);
                            $saldo_cuenta = str_replace("+", "", substr($linea, 375, 11));
                            $direccion_particular = substr($linea, 386, 60);
                            $comuna_particular = substr($linea, 446, 22);
                            $ciudad_particular = substr($linea, 468, 15);
                            $region_particupar = substr($linea, 483, 2);
                            $telefono_particupar = substr($linea, 485, 15);

                            $rutdv = Rut::dividirRut(trim($rut_titular));
                            $rut = (is_numeric($rutdv['rut'])) ? $rutdv['rut'] : 99999999;
                            $dv = $rutdv['dv'];
                            
                            $matrizInsert01[] = [
                                'rut' => $rut,
                                'dv' => $dv,
                                'tipo_cliente' => trim($tipo_cliente),
                                'contrato' => trim($contrato1),
                                'numero_contrato_relacion' => trim($numero_contrato_relacion),
                                'producto' => trim($producto),
                                'rut_titular' => trim($rut_titular),
                                'nombres_titular' => strtolower(mb_convert_encoding(trim($nombres_titular), 'UTF-8', 'ISO-8859-1')),
                                'apellidos_titular' => strtolower(mb_convert_encoding(trim($apellidos_titular), 'UTF-8', 'ISO-8859-1')),
                                'email_titular' => strtolower(mb_convert_encoding(trim($email_titular), 'UTF-8', 'ISO-8859-1')),
                                'fecha_apertura' => trim($fecha_apertura1),
                                'fecha_cambio_estado' => trim($fecha_cambio_estado1),
                                'hora_ultimo_cambio_estado' => trim($hora_ultimo_cambio_estado),
                                'disponible_total_pesos' => trim($disponible_total_pesos),
                                'tarifa_contrato' => trim($tarifa_contrato),
                                'numero_compras_ciclo' => trim($numero_compras_ciclo),
                                'monto_compras_ciclo_pesos' => trim($monto_compras_ciclo_pesos),
                                'numero_abonos_ciclo' => trim($numero_abonos_ciclo),
                                'monto_total_abonos_ciclo' => trim($monto_total_abonos_ciclo),
                                'numero_giros_ciclo' => trim($numero_giros_ciclo),
                                'monto_giros_ciclo_pesos' => trim($monto_giros_ciclo_pesos),
                                'numero_transacciones_internacionales_ciclo' => trim($numero_transacciones_internacionales_ciclo),
                                'monto_transacciones_internacionales_ciclo' => trim($monto_transacciones_internacionales_ciclo),
                                'numero_compras_anio' => trim($numero_compras_anio),
                                'monto_total_compra_anio' => trim($monto_total_compra_anio),
                                'numero_giros_anio' => trim($numero_giros_anio),
                                'monto_total_giro_anio' => trim($monto_total_giro_anio),
                                'numero_transacciones_internacionales_anio' => trim($numero_transacciones_internacionales_anio),
                                'monto_transacciones_internacionales_anio' => trim($monto_transacciones_internacionales_anio),
                                'fecha_ultimo_abono' => trim($fecha_ultimo_abono),
                                'cantidad_tarjetas_cuenta' => trim($cantidad_tarjetas_cuenta),
                                'estado_contrato_cuenta' => trim($estado_contrato_cuenta),
                                'sucursal_despacho' => trim($sucursal_despacho),
                                'saldo_cuenta' => trim($saldo_cuenta),
                                'direccion_particular' => strtolower(mb_convert_encoding(trim($direccion_particular), 'UTF-8', 'ISO-8859-1')),
                                'comuna_particular' => strtolower(mb_convert_encoding(trim($comuna_particular), 'UTF-8', 'ISO-8859-1')),
                                'ciudad_particular' => strtolower(mb_convert_encoding(trim($ciudad_particular), 'UTF-8', 'ISO-8859-1')),
                                'region_particupar' => strtolower(mb_convert_encoding(trim($region_particupar), 'UTF-8', 'ISO-8859-1')),
                                'telefono_particupar' => trim($telefono_particupar),
                                'periodo' => $this->periodo,
                                'archivo' => $this->archivo, 
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ];
                            /*
                            $matrizInsertPOL[] = 
                                [
                                    'codigo' => trim($contrato1),
                                    'contratante_rut' => $rut,
                                    'contratante_dv' => $dv,
                                    'contratante_nombre' => strtolower(mb_convert_encoding(trim($nombres_titular), 'UTF-8', 'ISO-8859-1')),
                                    'contratante_apellido' => strtolower(mb_convert_encoding(trim($apellidos_titular), 'UTF-8', 'ISO-8859-1')),
                                    'tipo_cobro' => 'tarjeta',
                                    'tipo_facturacion' => 'tarjeta',
                                    'estado_id' => 1,
                                    'cobro_id' => 1,
                                    'created_at' => NOW(),
                                    'updated_at' => NOW()
                                ];
                            */

                            $this->lineas_procesadas01++;
                            $this->lineas_procesadasPOL++;

                        }elseif($tipoRegistro == '02')
                        {

                            $contrato = substr($linea, 2, 19);
                            $nro_tarjeta = Texto::truncarCaracteres(substr($linea, 21, 19), 'XXXXXX', 6, 6);
                            $rut02 = substr($linea, 40, 10);
                            $fecha_apertura = substr($linea, 50, 8);//fecha_inicio
                            $condicion_tarjeta = substr($linea, 58, 1);
                            $fecha_activacion = substr($linea, 59, 8);//fecha_activacion
                            $estado_tarjeta = substr($linea, 67, 3);
                            $fecha_cambio_estado = substr($linea, 70, 8);//fecha_cambio_estado
                            $hora_cambio_estado = substr($linea, 78, 6);//hora_cambio_estado
                            $subproducto = substr($linea, 84, 12);
                            $nombres_tarjeta_habiente = substr($linea, 96, 30);
                            $apellidos_tarjeta_habiente = substr($linea, 126, 30);
                            $fecha_expiracion = substr($linea, 156, 4);//fecha_termino
                            $codigo_pin_ofset = substr($linea, 160, 5);
                            $marca_chip_emv = substr($linea, 165, 1);
                            $limite_uso_mensual = substr($linea, 166, 10);
                            $disponible_pesos = str_replace("+", "", substr($linea, 176, 11));
                            $id_tipo_plastico = substr($linea, 187, 2);
                            $ultimo_evento_produccion = substr($linea, 189, 12);
                            $rutdv2 = Rut::dividirRut(trim($rut02));
                            $rut2 = (is_numeric($rutdv2['rut'])) ? $rutdv2['rut'] : 99999999;
                            $dv2 = $rutdv2['dv'];
                        
                            $matrizInsert02[] = 
                                [
                                    'rut' => $rut2,
                                    'dv' => $dv2,
                                    'contrato' => trim($contrato),
                                    'nro_documento' => trim($nro_tarjeta),
                                    'fecha_apertura' => trim($fecha_apertura),
                                    'condicion_tarjeta' => trim($condicion_tarjeta),
                                    'fecha_activacion' => trim($fecha_activacion),
                                    'estado_tarjeta' => trim($estado_tarjeta),
                                    'fecha_cambio_estado' => trim($fecha_cambio_estado),
                                    'hora_cambio_estado' => trim($hora_cambio_estado),
                                    'subproducto' => trim($subproducto),
                                    'nombres_tarjeta_habiente' => strtolower(mb_convert_encoding(trim($nombres_tarjeta_habiente), 'UTF-8', 'ISO-8859-1')),
                                    'apellidos_tarjeta_habiente' => strtolower(mb_convert_encoding(trim($apellidos_tarjeta_habiente), 'UTF-8', 'ISO-8859-1')),
                                    'fecha_expiracion' => trim($fecha_expiracion),
                                    'codigo_pin_ofset' => trim($codigo_pin_ofset),
                                    'marca_chip_emv' => trim($marca_chip_emv),
                                    'limite_uso_mensual' => trim($limite_uso_mensual),
                                    'disponible_pesos' => trim($disponible_pesos),
                                    'id_tipo_plastico' => trim($id_tipo_plastico),
                                    'ultimo_evento_produccion' => trim($ultimo_evento_produccion),
                                    'created_at' => NOW(),
                                    'updated_at' => NOW()
                                ];

                            $this->lineas_procesadas02++;
                        }

                        if($this->lineas_procesadas01 % $this->largoInsert() == 0)
                        {
                            if(!empty($matrizInsert01))
                            {
                                try{
                                    
                                    SaldoCliente::insert($matrizInsert01);
                                    unset($matrizInsert01);

                                }catch(Exception $e)
                                {

                                    Log::info($e->getMessage());
                                
                                }

                            }
                        }

                        if($this->lineas_procesadas02 % $this->largoInsert() == 0)
                        {
                            if(!empty($matrizInsert02))
                            {
                                try{
                                    
                                    SaldoDocumento::insert($matrizInsert02);
                                    unset($matrizInsert02);

                                }catch(Exception $e)
                                {

                                    Log::info($e->getMessage());
                                
                                }

                            }
                        }

                        /*
                        if($this->lineas_procesadasPOL % $this->largoInsert() == 0)
                        {
                            if(!empty($matrizInsertPOL))
                            {
                                try{
                                    
                                    Poliza::insert($matrizInsertPOL);
                                    unset($matrizInsertPOL);

                                }catch(Exception $e)
                                {

                                    Log::info($e->getMessage());
                                
                                }

                            }
                        }
                        */

                        if($this->lineas_procesadas % $this->largoRegistroAvance() == 0)
                        {
                            AgendaProceso::updateAgenda($this->agendaId, 16, 'Filas procesadas: ' . number_format($this->lineas_procesadas, 0, ",", "."), 'iteración archivo', $this->categoriaAgenda);
                        }

                        $this->lineas_procesadas++;

                    }

                }catch(Exception $e)
                {

                    Log::info($e->getMessage());

                }

                if(!empty($matrizInsert01))
                {
                    SaldoCliente::insert($matrizInsert01);
                    unset($matrizInsert01);
                }

                if(!empty($matrizInsert02))
                {
                    SaldoDocumento::insert($matrizInsert02);
                    unset($matrizInsert02);
                }
                /*
                if(!empty($matrizInsertPOL))
                {
                    Poliza::insert($matrizInsertPOL);
                    unset($matrizInsertPOL);
                }
                */
                
                $this->generaResumen();
                
                $this->almacenarNuevosContratos();

                fclose($manejo_del_archivo);
                
                $msj  = 'Proceso finalizado con éxito.';
                $msj .= '<br>';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas, 0, ",", ".") . ' líneas.';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas01, 0, ",", ".") . ' registros Tipo 01.';
                $msj .= '<br>';
                $msj .= 'Se procesaron: ' .  number_format($this->lineas_procesadas02, 0, ",", ".") . ' registros Tipo 02.';                

                AgendaProceso::updateAgenda($this->agendaId, 7, $msj, 'iteración archivo', $this->categoriaAgenda);

                unlink($archivo);

            }else
            {
                AgendaProceso::updateAgenda($this->agendaId, 17, 'No se pudo abrir el archivo', 'iteración archivo', $this->categoriaAgenda);
            }

        }else
        {

            AgendaProceso::updateAgenda($this->agendaId, 17, 'No se pudo ejecutar la lectura dado que falló la descarga', 'iteración archivo', $this->categoriaAgenda);

        }

        return true;
    }

    public function generaResumen()
    {

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Calculando y generando el resumen de la tabla', 'resumen', $this->categoriaAgenda);

        $sqlDatos = SaldoCliente::select(
                                DB::Raw("SUM(saldo_clientes.disponible_total_pesos) as disponible_total_pesos"),
                                DB::Raw("SUM(saldo_clientes.numero_compras_ciclo) as numero_compras_ciclo"),
                                DB::Raw("SUM(saldo_clientes.monto_compras_ciclo_pesos) as monto_compras_ciclo_pesos"),
                                DB::Raw("SUM(saldo_clientes.numero_abonos_ciclo) as numero_abonos_ciclo"),
                                DB::Raw("SUM(saldo_clientes.monto_total_abonos_ciclo) as monto_total_abonos_ciclo"),
                                DB::Raw("SUM(saldo_clientes.numero_giros_ciclo) as numero_giros_ciclo"),
                                DB::Raw("SUM(saldo_clientes.monto_giros_ciclo_pesos) as monto_giros_ciclo_pesos"),
                                DB::Raw("SUM(saldo_clientes.numero_transacciones_internacionales_ciclo) as numero_transacciones_internacionales_ciclo"),
                                DB::Raw("SUM(saldo_clientes.monto_transacciones_internacionales_ciclo) as monto_transacciones_internacionales_ciclo"),
                                DB::Raw("SUM(saldo_clientes.numero_compras_anio) as numero_compras_anio"),
                                DB::Raw("SUM(saldo_clientes.monto_total_compra_anio) as monto_total_compra_anio"),
                                DB::Raw("SUM(saldo_clientes.numero_giros_anio) as numero_giros_anio"),
                                DB::Raw("SUM(saldo_clientes.monto_total_giro_anio) as monto_total_giro_anio"),
                                DB::Raw("SUM(saldo_clientes.numero_transacciones_internacionales_anio) as numero_transacciones_internacionales_anio"),
                                DB::Raw("SUM(saldo_clientes.monto_transacciones_internacionales_anio) as monto_transacciones_internacionales_anio"),
                                DB::Raw("SUM(saldo_clientes.cantidad_tarjetas_cuenta) as cantidad_tarjetas_cuenta")
                        )
                        ->where("saldo_clientes.periodo", "=", $this->periodo)
                        ->first();

        if(!empty($sqlDatos))
        {

            AgendaProceso::updateAgenda($this->agendaId, 16, 'Registrando resumen calculado', 'resumen', $this->categoriaAgenda);

            $disponible_total_pesos = $sqlDatos->disponible_total_pesos;
            $numero_compras_ciclo = $sqlDatos->numero_compras_ciclo;
            $monto_compras_ciclo_pesos = $sqlDatos->monto_compras_ciclo_pesos;
            $numero_abonos_ciclo = $sqlDatos->numero_abonos_ciclo;
            $monto_total_abonos_ciclo = $sqlDatos->monto_total_abonos_ciclo;
            $numero_giros_ciclo = $sqlDatos->numero_giros_ciclo;
            $monto_giros_ciclo_pesos = $sqlDatos->monto_giros_ciclo_pesos;
            $numero_transacciones_internacionales_ciclo = $sqlDatos->numero_transacciones_internacionales_ciclo;
            $monto_transacciones_internacionales_ciclo = $sqlDatos->monto_transacciones_internacionales_ciclo;
            $numero_compras_anio = $sqlDatos->numero_compras_anio;
            $monto_total_compra_anio = $sqlDatos->monto_total_compra_anio;
            $numero_giros_anio = $sqlDatos->numero_giros_anio;
            $monto_total_giro_anio = $sqlDatos->monto_total_giro_anio;
            $numero_transacciones_internacionales_anio = $sqlDatos->numero_transacciones_internacionales_anio;
            $monto_transacciones_internacionales_anio = $sqlDatos->monto_transacciones_internacionales_anio;
            $cantidad_tarjetas_cuenta = $sqlDatos->cantidad_tarjetas_cuenta;

            SaldoClienteResumen::create([
                'disponible_total_pesos' => $disponible_total_pesos,
                'numero_compras_ciclo' => $numero_compras_ciclo,
                'monto_compras_ciclo_pesos' => $monto_compras_ciclo_pesos,
                'numero_abonos_ciclo' => $numero_abonos_ciclo,
                'monto_total_abonos_ciclo' => $monto_total_abonos_ciclo,
                'numero_giros_ciclo' => $numero_giros_ciclo,
                'monto_giros_ciclo_pesos' => $monto_giros_ciclo_pesos,
                'numero_transacciones_internacionales_ciclo' => $numero_transacciones_internacionales_ciclo,
                'monto_transacciones_internacionales_ciclo' => $monto_transacciones_internacionales_ciclo,
                'numero_compras_anio' => $numero_compras_anio,
                'monto_total_compra_anio' => $monto_total_compra_anio,
                'numero_giros_anio' => $numero_giros_anio,
                'monto_total_giro_anio' => $monto_total_giro_anio,
                'numero_transacciones_internacionales_anio' => $numero_transacciones_internacionales_anio,
                'monto_transacciones_internacionales_anio' => $monto_transacciones_internacionales_anio,
                'cantidad_tarjetas_cuenta' => $cantidad_tarjetas_cuenta,
                'periodo' => $this->periodo,
                'archivo' => $this->archivo,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);
        }else
        {

            AgendaProceso::updateAgenda($this->agendaId, 16, 'No existe resumen para registrar', 'resumen', $this->categoriaAgenda);

        }
    }

    public function almacenarNuevosContratos()
    {

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Seleccionando contratos nuevos', 'contratos', $this->categoriaAgenda);

        $datos = SaldoCliente::leftJoin("polizas", "polizas.codigo", "=", "saldo_clientes.contrato")
                        ->select("polizas.id", "saldo_clientes.*")
                        ->where("saldo_clientes.periodo", "=", $this->periodo)
                        ->whereNull("polizas.id")
                        ->get();
        
        if(!empty($datos))
        {
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Registrando nuevos contratos', 'contratos', $this->categoriaAgenda);

            foreach($datos as $dato)
            {
                $codigo = $dato->contrato;
                $contratante_rut = $dato->rut;
                $contratante_dv = $dato->dv;
                $contratante_nombre = $dato->nombres_titular;
                $contratante_apellido = $dato->apellidos_titular;

                Poliza::insert([
                    'codigo' => $codigo,
                    'contratante_rut' => $contratante_rut,
                    'contratante_dv' => $contratante_dv,
                    'contratante_nombre' => $contratante_nombre,
                    'contratante_apellido' => $contratante_apellido,
                    'tipo_cobro' => 'tarjeta',
                    'tipo_facturacion' => 'tarjeta',
                    'estado_id' => 1,
                    'cobro_id' => 1,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
            }
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Finaliza el registro de nuevos contratos', 'contratos', $this->categoriaAgenda);

        }else
        {
            AgendaProceso::updateAgenda($this->agendaId, 16, 'No existen nuevos contratos para registrar', 'contratos', $this->categoriaAgenda);
        }
    }
}