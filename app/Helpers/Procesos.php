<?php

namespace App\Helpers;

use App\Models\Cobro;
use App\Models\ProcesoSeleccionado;
use App\Models\Cliente;
use App\Models\Deuda;
use App\Helpers\ValidaInput;
use App\Models\Contacto;

class Procesos 
{

    public static function actualiza_informacion_carga()
    {
        return 'actualiza_informacion_carga';
    }

    public static function registro_nuevo_cliente($cobro_id)
    {

        $cobro = Cobro::where('id', $cobro_id)->first();
        $deudas = Deuda::where('cobro_id', $cobro_id)->whereNull('cliente_id')->get();

        $cantDeudas = $deudas->count();
        $cantClientes = 0;
        $cantContactos = 0;

        foreach ($deudas as $deuda) {

            $rut = $deuda->rut;
            $cliente = Cliente::where('rut', $rut)->get();
            
                if( $cliente->count() <= 0 )
                {

                    $clienteNuevo = Cliente::create([		
                        'nombres' => $deuda->razon_social,
                        'apellidos' => NULL,
                        'rut' => $deuda->rut,
                        'dv' => $deuda->dv,
                        'tipo_persona' => ($deuda->rut <= 28000000) ? 'natural' : 'juridica',
                        'empresa_id' => $cobro->empresa_id
                    ]);

                        Deuda::where('id', $deuda->id)
                        ->update([		
                            'cliente_id' => $clienteNuevo->id,
                            'updated_at' => now()               
                        ]);

                    $cantClientes++;
                }//FIN if( $cliente->count() <= 0 ){

                    if( !empty($deuda->contactos) )
                    {
                        $coma = strpos($deuda->contactos, ',', 0);
                        $puntocoma = strpos($deuda->contactos, ';', 0);

                        if( $coma > 0 )
                        {
                            $contact = explode(',', $deuda->contactos);
                        }
                        elseif( $puntocoma > 0 )
                        {
                            $contact = explode(';', $deuda->contactos);
                        }


                        for($c = 0 ; $c < count($contact) ; $c++)
                        {

                            $valE = ValidaInput::Valida($contact[$c], 'email');
                            $valN = ValidaInput::Valida($contact[$c], 'numero');
                            
                            if( $valE )
                            {
                                $tipo = 'email';
                            }
                            elseif( $valN )
                            {
                                $tipo = 'celular';
                            }
    
                            if( $valE || $valN ){
    
                                $contacto = Contacto::where('valor', $contact[$c])->where('cliente_id', $clienteNuevo->id)->first();
    
                                if( !$contacto )
                                {
                                    Contacto::create([
                                        'valor' => $contact[$c],
                                        'tipo' => $tipo,
                                        'cliente_id' => $clienteNuevo->id
                                    ]);
                                $cantContactos++;
                                }
                            }
                        }
                    }
            
        }

        return $registroMsj = ' Total Documentos: ' . $cantDeudas . ', Total Clientes: ' . $cantClientes . ', Cantidad Contactos: ' . $cantContactos;
    }

    public static function conciliacion_pagos_bancarios()
    {
        return 'conciliacion_pagos_bancarios';
    }

    public static function evaluacion_controles()
    {
        return 'evaluacion_controles';
    }

    public static function registra_avance_kpi()
    {
        return 'registra_avance_kpi';
    }

    public static function registra_kpi_mensual()
    {
        return 'registra_kpi_mensual';
    }

    public static function envio_email_cliente()
    {
        return 'envio_email_cliente';
    }

    public static function envio_sms_cliente()
    {
        return 'envio_sms_cliente';
    }

    public static function envio_wsp_cliente()
    {
        return 'envio_wsp_cliente';
    }

    public static function notifica_resumen_diario()
    {
        return 'notifica_resumen_diario';
    }

    public static function notifica_resumen_mensual()
    {
        return 'notifica_resumen_mensual';
    }

    public static function notifica_ejecutivo()
    {
        return 'notifica_ejecutivo';
    }

    public static function notifica_interesados_cliente()
    {
        return 'notifica_interesados_cliente';
    }

}