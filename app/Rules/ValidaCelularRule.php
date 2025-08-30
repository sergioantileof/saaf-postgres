<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidaCelularRule implements ValidationRule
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

        $existe = 1;

        if(preg_match($this->patronCelular, $value))
        {
            $existe = 1;
        }else{

            $fail('El número no tiene el formato de celular 912345678.');
        }

    }

    public function message(): string
    {
        return 'El número no tiene el formato de celular 912345678.';
    }

}
