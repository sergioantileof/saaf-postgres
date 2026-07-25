<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Debito extends Model
{
    use HasFactory;

    protected $table = 'debitos';

    protected $fillable = [
        'periodo',
        'vencimiento',
        'contrato',
        'rut',
        'razon_social',
        'tipo_documento',
        'folio_documento',
        'total',
        'abono',
        'categoria',
        'sla',
        'sla_estado',
        'estado_id',
        'user_id',
        'subnomina_id',
        'cobro_id',
        'empresa_id',
        'observacion',
        'estado',
        'procesado',
        'created_at',
        'updated_at',
        'cliente_id',
    ];

    protected static function booted()
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $columnas = array_column($builder->getQuery()->wheres, 'column');
                if(!in_array("debitos.empresa_id", $columnas))
                {
                    $builder->where('debitos.empresa_id', '=', $empresaId);
                }
            });
        }        
    }

    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
    
    public function subnomina()
    {
        return $this->hasOne(Subnomina::class, "id", "subnomina_id");
    }

    public function estadoTable()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    } 

    public function clienteRut()
    {
        return $this->hasOne(Cliente::class, "clientes.rut", "debitos.rut");
    }

    public function contactosemails()
    {
        return $this->hasMany(Contacto::class, 'cliente_id', 'cliente_id')->where('contactos.tipo', '=', 'email');
    }

    public static function createDebito(array $matriz)
    {
        $estado = 0;
        $debitoVal = Debito::where("periodo", "=", $matriz['periodo'])
                                ->where("rut", "=", $matriz['rut'])
                                ->where("contrato", "=", $matriz['contrato'])
                                ->where("folio_documento", "=", $matriz['folio_documento'])
                                ->where("cliente_id", "=", $matriz['cliente_id'])
                                ->count(); 

        if($debitoVal == 0)
        {

            $estado_id = 1;
            $debito = Debito::create([
                    'periodo' => $matriz['periodo'],
                    'vencimiento' => $matriz['vencimiento'],
                    'contrato' => $matriz['contrato'],
                    'rut' => $matriz['rut'],
                    'razon_social' => $matriz['razon_social'],
                    'tipo_documento' => $matriz['tipo_documento'],
                    'folio_documento' => $matriz['folio_documento'],
                    'total' => $matriz['total'],
                    'abono' => $matriz['abono'],
                    'categoria' => $matriz['categoria'],
                    'sla' => NULL,
                    'sla_estado' => NULL,
                    'estado_id' => $estado_id,
                    'user_id' => $matriz['user_id'],
                    'subnomina_id' => $matriz['subnomina_id'],
                    'cobro_id' => $matriz['cobro_id'],
                    'empresa_id' => $matriz['empresa_id'],
                    'cliente_id' => $matriz['cliente_id'],
                    'created_at' => now(),
                    'updated_at' => now()
            ]);

            if($debito)
            {
                $estado = $debito->id;
            }
        }


        return $estado;

    }

    public static function updateEstadoDebito(array $datoDebito)
    {

        $est = Debito::where('id', $datoDebito['debito_id'])
                    ->update([		
                        'estado_id' => $datoDebito['estado_id'],
                        'abono' => $datoDebito['total_debito'],
                        'updated_at' => now()
        ]);

        return $est;

    }

    public static function updateEstadoConciliacion($debito_id, $estado_id, $abono)
    {

        $est = Debito::where('id', $debito_id)
                    ->update([		
                        'abono' => $abono,
                        'estado_id' => $estado_id,
                        'updated_at' => now()
        ]);

        return $est;

    }

    public static function updateDebitoCierreCaja($caja_id)
    {
        $debitos = ComprobanteDetalle::leftJoin("debitos", "debitos.id", "=", "comprobante_detalles.debito_id")
                                            ->leftJoin("cobros", "cobros.id", "=", "debitos.cobro_id")
                                            ->select(
                                                "comprobante_detalles.debito_id", 
                                                "comprobante_detalles.fecha",
                                                "debitos.cobro_id",
                                                "cobros.plazo_sla"
                                            )->where("caja_id", "=", $caja_id)
                                            ->whereNotNull("debito_id")
                                            ->get();
        $fechaActual = date('Y-m-d'); 
        $estado_id = 15;//Pagado

        foreach($debitos as $debito)
        {
            $fecha = $debito->fecha;
            $debito_id = $debito->debito_id;
            $sla_plazo = $debito->plazo_sla;
            $abono = $debito->total_debito;

            $datetimeFechaAbono = date_create($fecha);
            $datetimeFechaActual = date_create($fechaActual);
            $tiempo = date_diff($datetimeFechaAbono, $datetimeFechaActual);
            $differenceFormat = '%a';
            $sla = $tiempo->format($differenceFormat);

            if($sla_plazo == 0)
            {
                $sla_estado = "cumple";
            }else{
                if($sla <= $sla_plazo)
                {
                    $sla_estado = "cumple";
                }else{
                    $sla_estado = "no cumple";
                }
            }
            $est = Debito::where('id', $debito_id)
            ->update([
                'sla' => $sla,
                'sla_estado' => $sla_estado,	
                'abono' => $abono,
                'estado_id' => $estado_id,
                'updated_at' => now()
            ]);
        }
        return $est;

    }
}
