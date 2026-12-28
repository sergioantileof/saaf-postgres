<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidaOrigenActualizaIndice implements ValidationRule
{
    
    public string $Origen;
    public ?string $FormateoEntrada;

    public function __construct(string $Origen, ?string $FormateoEntrada)
    {
        $this->Origen = $Origen;
        $this->FormateoEntrada = $FormateoEntrada;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if($this->Origen == 'actualizar-indice')
        {
            $arrayOrigenes = ['ConvertirUF', 'ConvertirCLP', 'MatrizReemplazo', 'Concatenar', 'SepararDatos', 'DiasEntreFechas', 'ConvertirUFFecha', 'CalcularFecha'];
            $matrizValorBruto = ['si', 'no'];
            $matrizFactorOrigen = ['factor', 'auxiliar'];
            $matrizIndiceAuxiliar = ['valor_1', 'valor_2', 'valor_3', 'valor_4'];

            if($this->FormateoEntrada == 'ConvertirUF' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: Indice:DiaUF:Decimales');
            }

            if($this->FormateoEntrada == 'ConvertirUFFecha' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: IndiceMonto:IndiceFechaUF:Decimales');
            } 
                 
            if($this->FormateoEntrada == 'CalcularFecha' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: IndiceFecha:Sumar,TipoTiempo');
            }  

            if($this->FormateoEntrada == 'ConvertirCLP' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: Indice:DiaUF:Decimales');
            }            
            
            if($this->FormateoEntrada == 'MatrizReemplazo' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: Indice:Key1=Valor1,Key2=Valor2');
            }

            if($this->FormateoEntrada == 'Concatenar' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: Indices:separador');
            }  
            
            if($this->FormateoEntrada == 'SepararDatos' && empty($value))
            {
                $fail('Debes configurar los valores para el procesamiento, formato de llenado: IndiceColumna:IndiceMatriz:StringSeparador');
            }              

            if(strpos($value, ":") == false)
            {
                $fail('Revisa la configuración, formato de llenado: Indice:DiaUF:Decimales');
            }

            if(!in_array($this->FormateoEntrada, $arrayOrigenes))
            {
                $fail('Formateo de Entrada no permitido para el origen Actualizar Índice, valores: "Convertir UF" o "Matriz de Reemplazo".' );
            }
    
            $variables = explode(":", $value);

            if($this->FormateoEntrada == 'ConvertirUF')
            {

                $indice = (isset($variables[0])) ? $variables[0] : NULL;
                $diaUf = (isset($variables[1])) ? $variables[1] : NULL;
                $decimales = (isset($variables[2])) ? $variables[2] : NULL;
                $valorBruto = (isset($variables[3])) ? $variables[3] : NULL;//si o no
                $origenFactor = (isset($variables[4])) ? $variables[4] : NULL;
                $factor = (isset($variables[5])) ? $variables[5] : NULL;
                $indiceNomina = (isset($variables[6])) ? $variables[6] : NULL;
                $indiceAuxiliar = (isset($variables[7])) ? $variables[7] : NULL;

                if(empty($indice))
                {
                    $fail('Índice es obligatorio, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(empty($diaUf))
                {
                    $fail('Día UF es obligatorio, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(empty($decimales))
                {
                    $fail('Decimales es obligatorio, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(!is_numeric($indice))
                {
                    $fail('Índice debe ser un número, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(is_numeric($indice) && ($indice < 0))
                {
                    $fail('Índice debe ser un número mayor que cero, formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(!is_numeric($diaUf) && (strtolower($diaUf) != 'd30'))
                {
                    $fail('El día de UF debe ser un número o el valor "d30", formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(is_numeric($diaUf) && (($diaUf <= 0) || ($diaUf > 30)))
                {
                    $fail('El día de UF debe ser un número entre 1 y 30, formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(!is_numeric($decimales))
                {
                    $fail('Decimales debe ser un número, formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(is_numeric($decimales) && (($decimales <= 0) || ($decimales > 7)))
                {
                    $fail('Decimales debe ser un número entre 1 y 7, formato de llenado: Indice:DiaUF:Decimales' );                    
                }
          
                if(!in_array(strtolower($valorBruto), $matrizValorBruto))
                {
                    $fail('La Valor Bruto "'.$valorBruto.'" es erróneo, valores posibles "si" o "no"');
                }

                if(!in_array(strtolower($origenFactor), $matrizFactorOrigen))
                {
                    $fail('El Factor Origen "'.$origenFactor.'" es erróneo, valores posibles "factor" o "auxiliar"');
                }

                if((strtolower($origenFactor) == 'factor') && ($factor == '0'))
                {
                    $fail('Si el Origen Factor es "factor", el factor debe ser un número entre 1 y 100.' );
                }


                if(!is_numeric($factor))
                {
                    $fail('Factor debe ser un número' );
                }

                if((strtolower($origenFactor) == 'factor') && is_numeric($factor) && (($factor <= 0) || ($factor > 100)))
                {
                    $fail('Factor debe ser un número entre 1 y 100' );                    
                }

                if(!is_numeric($indiceNomina))
                {
                    $fail('Índice Nómina debe ser un número' );
                }

                if(is_numeric($indiceNomina) && ($indiceNomina < 0))
                {
                    $fail('Índice Nómina debe ser un número mayor que cero' );                    
                }

                if(!in_array(strtolower($indiceAuxiliar), $matrizIndiceAuxiliar))
                {
                    $fail('El Índice Auxiliar "'.$indiceAuxiliar.'" es erróneo, valores posibles "valor_1", "valor_2", "valor_3" o "valor_4"');
                }                

            }elseif($this->FormateoEntrada == 'ConvertirUFFecha')
            {

                $formatoLlenado = "IndiceMonto:IndiceFechaUF:Decimales";
                $indice = (isset($variables[0])) ? $variables[0] : NULL;
                $diaUf = (isset($variables[1])) ? $variables[1] : NULL;
                $decimales = (isset($variables[2])) ? $variables[2] : NULL;

                if(empty($indice))
                {
                    $fail('Índice columna monto es obligatorio, formato de llenado: '.$formatoLlenado );
                }

                if(empty($diaUf))
                {
                    $fail('Fecha del día UF es obligatorio, formato de llenado: '.$formatoLlenado );
                }

                if(empty($decimales))
                {
                    $fail('Decimales es obligatorio, formato de llenado: '.$formatoLlenado );
                }

                if(!is_numeric($indice))
                {
                    $fail('Índice columna monto debe ser un número, formato de llenado: '.$formatoLlenado );
                }

                if(is_numeric($indice) && ($indice < 0))
                {
                    $fail('Índice columna monto debe ser un número mayor que cero, formato de llenado: '.$formatoLlenado );                    
                }

                if(!is_numeric($diaUf) && (strtolower($diaUf) != 'd30'))
                {
                    $fail('La fecha del día UF debe ser un número, formato de llenado: '.$formatoLlenado );                    
                }

                if(!is_numeric($decimales))
                {
                    $fail('Decimales debe ser un número, formato de llenado: '.$formatoLlenado );                    
                }

                if(is_numeric($decimales) && (($decimales <= 0) || ($decimales > 7)))
                {
                    $fail('Decimales debe ser un número entre 1 y 7, formato de llenado: '.$formatoLlenado );                    
                }

            }elseif($this->FormateoEntrada == 'CalcularFecha')
            {

                $formatoLlenado = "IndiceFecha:Sumar:TipoTiempo";
                $indice = (isset($variables[0])) ? $variables[0] : NULL;
                $sumar = (isset($variables[1])) ? $variables[1] : NULL;
                $tipoTiempo = (isset($variables[2])) ? $variables[2] : NULL;

                if(empty($indice))
                {
                    $fail('Índice columna monto es obligatorio, formato de llenado: '.$formatoLlenado );
                }

                if(empty($sumar))
                {
                    $fail('Tiempo a sumar es obligatorio, formato de llenado: '.$formatoLlenado );
                }

                if(empty($tipoTiempo))
                {
                    $fail('Tipo de tiempo es obligatorio, valores posibles: días, meses, años, formato de llenado: '.$formatoLlenado );
                }

                if(!is_numeric($indice))
                {
                    $fail('Índice columna fecha debe ser un número, formato de llenado: '.$formatoLlenado );
                }

                if(is_numeric($indice) && ($indice < 0))
                {
                    $fail('Índice columna fecha debe ser un número mayor que cero, formato de llenado: '.$formatoLlenado );                    
                }

                if(!is_numeric($sumar))
                {
                    $fail('Tiempo a sumar debe ser un número, formato de llenado: '.$formatoLlenado );                    
                }

            }elseif($this->FormateoEntrada == 'ConvertirCLP')
            {

                $indice = (isset($variables[0])) ? $variables[0] : NULL;
                $diaUf = (isset($variables[1])) ? $variables[1] : NULL;
                $decimales = (isset($variables[2])) ? $variables[2] : NULL;

                if(empty($indice))
                {
                    $fail('Índice es obligatorio, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(empty($diaUf))
                {
                    $fail('Día UF es obligatorio, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(empty($decimales))
                {
                    $fail('Decimales es obligatorio, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(!is_numeric($indice))
                {
                    $fail('Índice debe ser un número, formato de llenado: Indice:DiaUF:Decimales' );
                }

                if(is_numeric($indice) && ($indice < 0))
                {
                    $fail('Índice debe ser un número mayor que cero, formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(!is_numeric($diaUf) && (strtolower($diaUf) != 'd30'))
                {
                    $fail('El día de UF debe ser un número o el valor "d30", formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(is_numeric($diaUf) && (($diaUf <= 0) || ($diaUf > 30)))
                {
                    $fail('El día de UF debe ser un número entre 1 y 30, formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(!is_numeric($decimales))
                {
                    $fail('Decimales debe ser un número, formato de llenado: Indice:DiaUF:Decimales' );                    
                }

                if(is_numeric($decimales) && (($decimales <= 0) || ($decimales > 7)))
                {
                    $fail('Decimales debe ser un número entre 1 y 7, formato de llenado: Indice:DiaUF:Decimales' );                    
                }
               
            }elseif($this->FormateoEntrada == 'MatrizReemplazo')
            {

                $valoresSubmatriz = NULL;
                $indice = (isset($variables[0])) ? $variables[0] : NULL;
                $submatriz = (isset($variables[1])) ? $variables[1] : NULL;

                if(!empty($submatriz) && strpos($submatriz, "="))
                {
                    $valoresSubmatriz = explode(",", $submatriz);
                }
                
                if(empty($indice))
                {
                    $fail('Índice es obligatorio, formato de llenado: Indice:Key1=Valor1,Key2=Valor2' );
                }

                if(empty($submatriz))
                {
                    $fail('Submatriz es obligatorio, formato de llenado: Indice:Key1=Valor1,Key2=Valor2' );
                }

                if(!is_numeric($indice))
                {
                    $fail('Índice debe ser un número, formato de llenado: Indice:Key1=Valor1,Key2=Valor2' );
                }

                if(is_numeric($indice) && ($indice < 0))
                {
                    $fail('Índice debe ser un número mayor que cero, formato de llenado: Indice:Key1=Valor1,Key2=Valor2' );                    
                }

                if(!is_array($valoresSubmatriz))
                {
                    $fail('La submatriz debe tener la siguiente forma: Key1=Valor1,Key2=Valor2' );
                }

            }elseif($this->FormateoEntrada == 'Concatenar')
            {
                $matrizSeparadores = ["espacio", "coma", "coma-espacio", "ninguno"];
                $indices = (!isset($variables[0])) ? NULL : $variables[0];
                $stringSeparador = (!isset($variables[1])) ? NULL : $variables[1];
                $matrizIndices = explode(",", $indices);

                //6,7:espacio

                if(empty($indices))
                {
                    $fail('Debes definir los indices a concatenar' );
                }

                if(empty($stringSeparador))
                {
                    $fail('Debes definir el caracter para separar los datos concatenados' );
                }

                if(!in_array($stringSeparador, $matrizSeparadores))
                {
                    $fail('El string separador ' .  $stringSeparador . ' no es permitido.');
                }

                if(is_array($matrizIndices) && count($matrizIndices) < 2)
                {
                    $fail('El primer parametro debe tener a lo menos 2 índices separados por coma');
                }

            }elseif($this->FormateoEntrada == 'SepararDatos')
            {
                $matrizSeparadores = ["-", " ", "_"];

                $indiceColumna = (!isset($variables[0])) ? NULL : (int) $variables[0];
                $indiceMatriz = (!isset($variables[1])) ? NULL : (int) $variables[1];
                $stringSeparador = (!isset($variables[2])) ? NULL : (string) $variables[2];
                $valorDefault = (!isset($variables[3])) ? NULL : (string) $variables[3];

                if(empty($indiceColumna))
                {
                    $fail('Debes definir el índice de la columna a separar' );
                }
                
                if(!is_numeric($indiceColumna))
                {
                    $fail('El índice Columna debe ser un número');
                }

                if(empty($indiceMatriz))
                {
                    $fail('Debes definir el índice que se almacenará al separar los datos' );
                }

                if(empty($valorDefault))
                {
                    $fail('Debes definir un valor defecto' );
                }

                if(!is_numeric($indiceMatriz))
                {
                    $fail('El índice Matriz debe ser un número');
                }

                if(empty($stringSeparador))
                {
                    $fail('Debes definir el caracter para separar los datos' );
                }

                if(!in_array($stringSeparador, $matrizSeparadores))
                {
                    $fail('El string separador ' .  $stringSeparador . ' no es permitido.');
                }
            }
         }


    }
}
