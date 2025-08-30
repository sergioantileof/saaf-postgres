<?php

namespace App\Helpers;

use App\Models\Caja;

class CajaHelpers 
{

    public static function getCodigoCaja($user_id)  
    {


        $caja_abierta = Caja::where("cajas.user_id", "=", $user_id)->first();

        if($caja_abierta)
        {
            $caja_id = $caja_abierta->id;

        }else{

            $caja_id = Caja::aperturarCajaUser($user_id);

        }

        return $caja_id;

    }


}