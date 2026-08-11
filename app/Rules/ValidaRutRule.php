<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidaRutRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    
    public $patronCelular;

    public function __construct()
    {
        $this->patronCelular = "/^(\+?56)?(\s?)(0?9)(\s?)[98765432]\d{7}$/";
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $rut = $value;
        $resultado = false;
        $rut = str_replace('.', '', $rut);
        $guion = strpos($rut, '-', 0);
        $s = 1;

        if($guion > 0){
        
            list($r, $d) = explode('-', $rut);
            for($m = 0 ; $r != 0 ; $r /= 10 )
            {
                $s = ($s + $r %10 * (9 - $m++ %6)) % 11;
            }

            $dv = chr($s?$s+47:75);
        
                if(strtolower($d) === strtolower($dv))
                {
                    
                    $resultado = true;

                }else
                {
                    $fail('El Rut-Dv es inválido.');
                }

        }else
        {
        
            $fail('El Rut-Dv no tiene el formato correcto, debe tener guión.');
        
        }
    }

    public function message(): string
    {
        return 'El Rut-Dv es inválido.';
    }

}
