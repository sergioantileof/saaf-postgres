<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class GenericoExport implements FromView
{
    public $query;
    public $campos;

    public function __construct($campos, $query)
    {
        $this->campos = $campos;
        $this->query = $query;
    }

    public function view(): View
    {
        return view('web.reportes.exportar.reporte', [
            'datos' => $this->query,
            'campos' => $this->campos
        ]);
    }
}