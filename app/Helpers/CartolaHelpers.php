<?php

namespace App\Helpers;

//ValidaInput::ValidaInput(1, 'numero')
class CartolaHelpers 
{

    public static function MedioPagloGlosa($glosa)  
    {
        $clasificacion = "genérico"; 
        $primer_string = substr($glosa, 1, 1);

        if( is_numeric($primer_string) ){

            $clasificacion = "transferencia";

        }elseif( str_contains(strtolower($glosa), "transf") ){

            $clasificacion = "transferencia";

        }elseif( str_contains(strtolower($glosa), "dep efect") ){
            
            $clasificacion = "depósito en efectivo";    
        
        }elseif( str_contains(strtolower($glosa), "efect servi") ){

            $clasificacion = "depósito efectivo servipag";

        }elseif( str_contains(strtolower($glosa), "efectivo servipag") ){

            $clasificacion = "depósito efectivo servipag";

        }elseif( str_contains(strtolower($glosa), "efectivo serviestado") ){

            $clasificacion = "depósito efectivo serviestado";

        }elseif( str_contains(strtolower($glosa), "efectivo caja vecina") ){

            $clasificacion = "depósito efectivo caja vecina";

        }elseif( str_contains(strtolower($glosa), "efectivo") ){

            $clasificacion = "depósito en efectivo";
        
        }elseif( str_contains(strtolower($glosa), "otros bancos") ){

            $clasificacion = "documento otros bancos";
        
        }elseif( str_contains(strtolower($glosa), "provee") ){

            $clasificacion = "transferencia";
        
        }elseif( str_contains(strtolower($glosa), "mismo banco servipag") ){
        
            $clasificacion = "documento mismo banco servipag";
        
        }elseif( str_contains(strtolower($glosa), "mismo banco") ){

            $clasificacion = "documento mismo banco";   
        
        }elseif( str_contains(strtolower($glosa), "remu") ){

            $clasificacion = "transferencia"; 
        
        }elseif( str_contains(strtolower($glosa), "vista") ){

            $clasificacion = "vale vista";   

        }elseif( str_contains(strtolower($glosa), "dep con doc") ){

            $clasificacion = "depósito con documento"; 

        }elseif( str_contains(strtolower($glosa), "dep con doc") ){

            $clasificacion = "depósito con documento";                                                                           

        }elseif( str_contains(strtolower($glosa), "tef") ){

            $clasificacion = "transferencia";
        
        }elseif( str_contains(strtolower($glosa), "venta debi") ){

            $clasificacion = "transbank";

        }elseif( str_contains(strtolower($glosa), "documentos") ){

            $clasificacion = "depósito con documentos";

        }elseif( str_contains(strtolower($glosa), "traspaso de:") ){

            $clasificacion = "transferencia";    
        
        }elseif( str_contains(strtolower($glosa), "previr") || str_contains(strtolower($glosa), "previsional") || str_contains(strtolower($glosa), "rec.folio")){

            $clasificacion = "previred";    
       
        }

        return $clasificacion;

    }
}