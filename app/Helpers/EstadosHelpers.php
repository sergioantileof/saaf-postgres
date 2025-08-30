<?php

namespace App\Helpers;

class EstadosHelpers 
{
    
    public static function getColorEstado($valor, $fontSize = 6, $tipo = 'texto')  
    {
        $colorDefault = 3;
        $colores = [
                        0 => 'success', 
                        1 => 'primary', 
                        2 => 'warning', 
                        3 => 'secondary', 
                        4 => 'danger',
                        5 => 'info',
                        6 => 'light',
                        7 => 'dark',
                        8 => 'body',
                        9 => 'muted',
                        10 => 'white'
                    ];

        $estados = [
                        'pendiente' => 2, 
                        'reprogramado' => 1,
                        'visita' => 4,
                        'retiro' => 4,
                        'gestionado' => 0,
                        'finalizado' => 0
                    ];

        $existeInArray = array_key_exists(strtolower($valor), $estados);

        if($existeInArray == true)
        {
        
            $indiceColor = $estados[$valor];
            $color = $colores[$indiceColor];
        
        }else{
            
            $color = $colores[$colorDefault];

        }

        if($tipo == 'texto')
        {
            echo "<span class='text-".$color." ms-2'>" . ucwords($valor) . "</span>";
        }elseif($tipo == 'badge')
        {
            echo "<span class='fs-".$fontSize." badge bg-".$color."-transparent ms-2'>" . ucwords($valor) . "</span>";
        }
    }


}