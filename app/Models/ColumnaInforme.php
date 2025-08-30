<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColumnaInforme extends Model
{
    use HasFactory;

    public $fillable = [
        'cobro_id',
        'tipo',
        'titulo',
        'titulo_reporte',
        'ruta_disco',
        'metodo_entrega',
        'formato',
        'separador',
        'disco_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    //Relación uno a muchos
    
    public function hojas(){
        return $this->hasMany(ColumnaInformeHoja::class, "columna_informe_id", "id");
    }

    public function filtros(){
        return $this->hasMany(ColumnaInformeFiltro::class, "columna_informe_id", "id");
    }
    
}