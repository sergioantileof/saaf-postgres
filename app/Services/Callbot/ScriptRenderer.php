<?php

namespace App\Services\Callbot;

use App\Models\CallCase;
use App\Models\CallScript;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Reemplaza las variables del guion ({nombre}, {monto}, ...) con los datos del caso.
 */
class ScriptRenderer
{
    /** Valores de cada variable para un caso */
    public function variables(CallCase $case): array
    {
        $amount = (int) round((float) $case->amount_due);
        $due = $case->due_date ? Carbon::parse($case->due_date)->locale('es') : null;
        $name = trim((string) $case->debtor_name);

        $vars = [
            '{nombre}' => Str::title(mb_strtolower($name)),
            '{primer_nombre}' => Str::title(mb_strtolower(Str::before($name.' ', ' '))),
            '{rut}' => $case->debtor_rut,
            '{monto}' => '$ '.number_format($amount, 0, ',', '.'),
            // "veintiuno pesos" => "veintiún pesos"
            '{monto_palabras}' => preg_replace(['/veintiuno$/u', '/uno$/u'], ['veintiún', 'un'], $this->numberToWords($amount)).' pesos',
            '{fecha_vencimiento}' => $due ? $due->isoFormat('D [de] MMMM [de] YYYY') : '',
            '{dias_mora}' => (string) $case->daysOverdue(),
            '{documento}' => (string) $case->document_ref,
            '{empresa}' => (string) config('callbot.bot.company_name'),
        ];

        // Variables extra guardadas en el caso: {"sucursal": "Centro"} => {sucursal}
        foreach ((array) $case->variables as $key => $value) {
            if (is_scalar($value)) {
                $vars['{'.Str::snake((string) $key).'}'] = (string) $value;
            }
        }

        return $vars;
    }

    public function render(string $template, CallCase $case): string
    {
        $text = strtr($template, $this->variables($case));

        // Elimina variables no reconocidas para que el bot no las lea literalmente
        return trim(preg_replace('/\{[a-z_]+\}/i', '', $text));
    }

    /** Guion completo (cuerpo) listo para leer */
    public function renderBody(CallScript $script, CallCase $case): string
    {
        return $this->render($script->body, $case);
    }

    /** Vista previa con datos ficticios (pantalla de edición de guiones) */
    public function preview(string $template): string
    {
        $fake = new CallCase([
            'debtor_name' => 'MARÍA JOSÉ GONZÁLEZ',
            'debtor_rut' => '12.345.678-9',
            'amount_due' => 245990,
            'due_date' => now()->subDays(35)->toDateString(),
            'document_ref' => 'FAC-001234',
        ]);

        return $this->render($template, $fake);
    }

    /**
     * Convierte un entero a palabras en español (hasta miles de millones).
     * Ej: 245990 => "doscientos cuarenta y cinco mil novecientos noventa"
     */
    public function numberToWords(int $number): string
    {
        if ($number === 0) {
            return 'cero';
        }
        if ($number < 0) {
            return 'menos '.$this->numberToWords(abs($number));
        }

        $parts = [];

        $billions = intdiv($number, 1_000_000_000);
        $millions = intdiv($number % 1_000_000_000, 1_000_000);
        $thousands = intdiv($number % 1_000_000, 1000);
        $units = $number % 1000;

        if ($billions) {
            $parts[] = $billions === 1 ? 'mil millones' : $this->hundreds($billions, true).' mil millones';
        }
        if ($millions) {
            $parts[] = $millions === 1 ? 'un millón' : $this->hundreds($millions, true).' millones';
        }
        if ($thousands) {
            $parts[] = $thousands === 1 ? 'mil' : $this->hundreds($thousands, true).' mil';
        }
        if ($units) {
            $parts[] = $this->hundreds($units);
        }

        return implode(' ', $parts);
    }

    /** Convierte 1..999. $apocope = true usa "un/veintiún" (ej: "un millón", "veintiún mil") */
    protected function hundreds(int $n, bool $apocope = false): string
    {
        $unitsMap = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve', 'diez',
            'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve',
            'veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis',
            'veintisiete', 'veintiocho', 'veintinueve'];
        $tens = [3 => 'treinta', 4 => 'cuarenta', 5 => 'cincuenta', 6 => 'sesenta', 7 => 'setenta', 8 => 'ochenta', 9 => 'noventa'];
        $hundredsMap = [1 => 'ciento', 2 => 'doscientos', 3 => 'trescientos', 4 => 'cuatrocientos', 5 => 'quinientos',
            6 => 'seiscientos', 7 => 'setecientos', 8 => 'ochocientos', 9 => 'novecientos'];

        if ($n === 100) {
            return 'cien';
        }

        $words = [];
        $h = intdiv($n, 100);
        $rest = $n % 100;

        if ($h) {
            $words[] = $hundredsMap[$h];
        }

        if ($rest > 0 && $rest < 30) {
            $words[] = $unitsMap[$rest];
        } elseif ($rest >= 30) {
            $t = intdiv($rest, 10);
            $u = $rest % 10;
            $words[] = $tens[$t].($u ? ' y '.$unitsMap[$u] : '');
        }

        $result = implode(' ', $words);

        if ($apocope) {
            // "uno" => "un" y "veintiuno" => "veintiún" delante de mil/millones
            $result = preg_replace(['/veintiuno$/u', '/uno$/u'], ['veintiún', 'un'], $result);
        }

        return $result;
    }
}
