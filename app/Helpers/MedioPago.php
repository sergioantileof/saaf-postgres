<?php

namespace App\Helpers;

class MedioPago 
{

    static public function getNombre($id)  
    {
        switch($id) {
            case 1:
                $mp = "WebPay";
                break;
            case 2:
                $mp = "Transferencia";
                break;
        }

        return $mp;

    }

}