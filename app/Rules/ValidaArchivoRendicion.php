<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidaArchivoRendicion implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    
    public $variableArchivo;
    public $variableArchivoDefault;

    public function __construct($variableArchivoDefault, $variableArchivo)
    {
        $this->variableArchivo = $variableArchivo;
        $this->variableArchivoDefault = $variableArchivoDefault;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $arrayDatos = [];
        $existe = 0;

        if($attribute == 'validacion' && $value == 'inicio')
        {
            $arrayDatos = explode(",", $this->variableArchivoDefault);
            foreach($arrayDatos as $dato)
            {
                
                if(str_starts_with($this->variableArchivo, $dato))
                {
                    $existe = 1;
                }


            }
        }elseif($attribute == 'validacion' && $value == 'archivo')
        {
            $existe = 1;
        }

        if($existe == 0)
        {
            $fail('El archivo no inicia con los valores establecidos.');
        }

    }

    public function message(): string
    {
        return 'El archivo no inicia con los valores establecidos.';
    }

}
