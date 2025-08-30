<?php

namespace App\Helpers;

use App\Models\Feriado;

class Fechas 
{
    static public function separarFecha($fecha)
    {
        if( str_contains($fecha, " ") ){

            $fechaHoraArray = explode(" ", $fecha);

            if( str_contains($fechaHoraArray[0], "/") ){

                $fechaArray = explode("/", $fechaHoraArray[0]);
            
            }elseif( ( str_contains($fechaHoraArray[0], "-") ) ){

                $fechaArray = explode("-", $fecha);
            }
            
            $d = str_pad($fechaArray[1], 2, "0", STR_PAD_LEFT);
            $m = str_pad($fechaArray[0], 2, "0", STR_PAD_LEFT);
            $Y = $fechaArray[2];    

            if( isset($fechaHoraArray[1])){
                $horaArray = explode(":", $fechaHoraArray[1]);
                $H = $horaArray[0];
                $i = $horaArray[1];
                $s = (isset($horaArray[2])) ? $horaArray[2] : "00";
            }else{
                $H = NULL;
                $i = NULL;
                $s = NULL;
            }

            $fechaTimestamp = $Y .'-'. $m.'-'. $d.' ' . $H.':' . $i.':' . $s;

        }else{

            if( str_contains($fecha, "/") ){

                $fechaArray = explode("/", $fecha);
            
            }elseif( ( str_contains($fecha, "-") ) ){

                $fechaArray = explode("-", $fecha);
            }
            
            $d = str_pad($fechaArray[1], 2, "0", STR_PAD_LEFT);
            $m = str_pad($fechaArray[0], 2, "0", STR_PAD_LEFT);
            $Y = $fechaArray[2];    

            $fechaTimestamp = $Y .'-'. $m.'-'. $d;
        }
        
        return $fechaTimestamp;

    }

    static public function validaFecha($fecha)
    {
        $val = false;
        $valores = explode('/', $fecha);

        if(count($valores) == 3 && !empty($fecha)){
            //if(checkdate($valores[1], $valores[0], $valores[2]))
            //{
                $val = true;
            //}
        }
   
        return $val;
    }

    static public function getDiaBancario()  
    {
        $fecha_actual = date("Y-m-d");
        $diaNum = date("N");
        $resta = ($diaNum == 1) ? 3 : 1;
        $fecha = date("Y-m-d", strtotime($fecha_actual."- $resta days"));
        return $fecha;

    }

    static public function diasLaboral()  
    {
        $diaNum = date("N");
        switch($diaNum) {
            case 1:
                $dia = true;
                break;
            case 2:
                $dia = true;
                break;
            case 3:
                $dia = true;
                break;
            case 4:
                $dia = true;
                break;
            case 5:
                $dia = true;
                break;
            case 6:
                $dia = false;
                break;
            case 7:
                $dia = false;
                break;    
        }

        return $dia;

    }

    static public function getDiaSemanaString($fecha)  
    {
        $dia = NULL;
        $diaNum = date("N", strtotime($fecha));

        switch($diaNum) {
            case 1:
                $dia = "Lunes";
                break;
            case 2:
                $dia = "Martes";
                break;
            case 3:
                $dia = "Miércoles";
                break;
            case 4:
                $dia = "Jueves";
                break;
            case 5:
                $dia = "Viernes";
                break;
            case 6:
                $dia = "Sábado";
                break;
            case 7:
                $dia = "Domingo";
                break;    
        }

        return $dia;

    }

    static public function getMesString($fecha, $tamanio)  
    {
        $mes = NULL;
        $mesNum = date("n", strtotime($fecha));

        switch($mesNum) {
            case 1:
                $mes = ($tamanio == "corto") ? "Ene" : "Enero";
                break;
            case 2:
                $mes = ($tamanio == "corto") ? "Feb" : "Febrero";
                break;
            case 3:
                $mes = ($tamanio == "corto") ? "Mar" : "Marzo";
                break;
            case 4:
                $mes = ($tamanio == "corto") ? "Abr" : "Abril";
                break;
            case 5:
                $mes = ($tamanio == "corto") ? "May" : "Mayo";
                break;
            case 6:
                $mes = ($tamanio == "corto") ? "Jun" : "Junio";
                break;
            case 7:
                $mes = ($tamanio == "corto") ? "Jul" : "Julio";
                break;
            case 8:
                $mes = ($tamanio == "corto") ? "Ago" : "Agosto";
                break;
            case 9:
                $mes = ($tamanio == "corto") ? "Sep" : "Septiembre";
                break;
            case 10:
                $mes = ($tamanio == "corto") ? "Oct" : "Octubre";
                break;
            case 11:
                $mes = ($tamanio == "corto") ? "Nov" : "Noviembre";
                break;
            case 12:
                $mes = ($tamanio == "corto") ? "Dic" : "Diciembre";
                break;        
        }

        return $mes;

    }

    static public function getfechaCompleta($fechaOriginal, $tamanio = "largo")  
    {
        $fechaCompleta = NULL;
        list($fecha, $hora) = explode(" ", $fechaOriginal);
        list($anio, $mes, $dia) = explode("-", $fecha);
        $mesString = self::getMesString($fechaOriginal, $tamanio);

        if($tamanio == "largo" )
        {
            
            $fechaCompleta = $dia . " de " . $mesString . " de " . $anio ;

        }else{

            $fechaCompleta = $dia . "  " . $mesString . " " . $anio ;
        
        }

        return $fechaCompleta;
    }

    static public function getfechaMesAnio($fechaOriginal, $tamanio = "largo")  
    {
        $fechaCompleta = NULL;
        $largo = strlen($fechaOriginal);
        if($largo > 10)
        {
            list($fecha, $hora) = explode(" ", $fechaOriginal);
        }else{
            $fecha = $fechaOriginal;
        }

        list($anio, $mes, $dia) = explode("-", $fecha);
        $mesString = self::getMesString($fechaOriginal, $tamanio);

        if($tamanio == "largo" )
        {
            
            $fechaCompleta = $mesString . " " . $anio ;

        }else{

            $fechaCompleta = $mesString . " " . $anio ;
        
        }

        return $fechaCompleta;
    }

    static public function getHorasHabiles($fechainicio, $fechafin, $diasferiados = array()) {

        // Convirtiendo en timestamp las fechas
        $fechainicio = strtotime($fechainicio);
        $fechafin = strtotime($fechafin);
        $horas = round(abs($fechainicio - $fechafin)/3600, 1);

        // Incremento en 1 dia
        $diainc = 24*60*60;
        $diasNoHabiles = 0;
        // Arreglo de dias habiles, inicianlizacion
        $diashabiles = array();
       
        // Se recorre desde la fecha de inicio a la fecha fin, incrementando en 1 dia
        for ($midia = $fechainicio; $midia <= $fechafin; $midia += $diainc) {
                // Si el dia indicado, no es sabado o domingo es habil
                if (!in_array(date('N', $midia), array(6,7))) {
                        // Si no es un dia feriado entonces es habil
                        if (!in_array(date('Y-m-d', $midia), $diasferiados)) {
                            $diasNoHabiles++; 
                        }
                }
        }
        $horas = $horas - ($diasNoHabiles*24);
        return $horas;
    }

    static public function getDiasHabiles($fechainicio, $fechafin, $diasferiados = array()) {

        // Convirtiendo en timestamp las fechas
        $fechainicio = strtotime($fechainicio);
        $fechafin = strtotime($fechafin);
       
        // Incremento en 1 dia
        $diainc = 24*60*60;
       
        // Arreglo de dias habiles, inicianlizacion
        $diashabiles = array();
       
        // Se recorre desde la fecha de inicio a la fecha fin, incrementando en 1 dia
        for ($midia = $fechainicio; $midia <= $fechafin; $midia += $diainc) {
                // Si el dia indicado, no es sabado o domingo es habil
                if (!in_array(date('N', $midia), array(6,7))) { // DOC: http://www.php.net/manual/es/function.date.php
                        // Si no es un dia feriado entonces es habil
                        if (!in_array(date('Y-m-d', $midia), $diasferiados)) {
                                array_push($diashabiles, date('Y-m-d', $midia));
                        }
                }
        }
       
        return (count($diashabiles)-1);
    }

    static public function getFeriados($anio = NULL): array
    {

        $dias = [];
        $diasFeriados = Feriado::all();

        foreach($diasFeriados as $diasFeriado) {
            array_push($dias, $diasFeriado->fecha);
        }

        return $dias;
    }

}