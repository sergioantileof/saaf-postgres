<?php

namespace App\Livewire\Reporte;

use App\Exports\GenericoExport;
use App\Models\Cobro;
use App\Models\Reporte;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class ReporteListado extends Component
{
    use VerificaPermisos;


    //Variables para las búsquedas de la tabla
    #[Url(as: 'e', except: '')]
    public $estadoId = 1;
    #[Url(as: 't', except: '')]
    public $tituloReporte = '';

    //public $reportes;
    public $reporteEjec;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idReporte;

    public $nominas;

    public $modulo;
    public $titulo;
    public $tabla;
    public $campos;
    public $parametro1;
    public $operador1;
    public $tipo_dato1;
    public $parametro2;
    public $operador2;
    public $tipo_dato2;
    public $parametro3;
    public $operador3;
    public $tipo_dato3;
    public $parametro4;
    public $operador4;
    public $tipo_dato4;
    public $parametro5;
    public $operador5;
    public $tipo_dato5;
    public $sql;
    public $variables;
    public $estado_id;
    public $cobro_id;

    public $modulos = [
                        [
                            'key' => 'apps',
                            'titulo' => 'Apps'
                        ],
                        [
                            'key' => 'usuarios',
                            'titulo' => 'Usuarios'
                        ],
                        [
                            'key' => 'nóminas',
                            'titulo' => 'Nóminas'
                        ],
                        [
                            'key' => 'notificaciones',
                            'titulo' => 'Notificaciones'
                        ],
                        [
                            'key' => 'clientes',
                            'titulo' => 'Clientes'
                        ],
                        [
                            'key' => 'contactos',
                            'titulo' => 'Contactos'
                        ],
                        [
                            'key' => 'bitacora',
                            'titulo' => 'Bitacora'
                        ],
                        [
                            'key' => 'creditos',
                            'titulo' => 'Créditos'
                        ],
                        [
                            'key' => 'cajas',
                            'titulo' => 'Cajas'
                        ],
                        [
                            'key' => 'glosas',
                            'titulo' =>  'Glosas'
                        ]
                    ];

    protected $rules = [
            'modulo' => 'required',
            'titulo' => 'required',
            'tabla' => 'required',
            //'parametro1' => 'required',
            'operador1' => 'required_with_all:parametro1',
            'tipo_dato1' => 'required_with_all:parametro1,operador1',
            //'parametro2' => 'required',
            'operador2' => 'required_with_all:parametro2',
            'tipo_dato2' => 'required_with_all:parametro2,operador2',
            //'parametro3' => 'required',
            'operador3' => 'required_with_all:parametro3',
            'tipo_dato3' => 'required_with_all:parametro3,operador3',
            //'parametro4' => 'required',
            'operador4' => 'required_with_all:parametro4',
            'tipo_dato4' => 'required_with_all:parametro4,operador4',
            //'parametro5' => 'required',
            'operador5' => 'required_with_all:parametro5',
            'tipo_dato5' => 'required_with_all:parametro5,operador5',
            'sql' => 'required',
            'campos' => 'required_if:sql,""',
            'cobro_id' => 'required',
        ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function mount()
    {
        $this->nominas = Cobro::all();
    }

    public function prepararQuery($idReporte)
    {
        $this->exigirPermiso('reportes.lateral.ejecutar'); // SEGURIDAD: permiso verificado en el servidor
        $this->idReporte = $idReporte;
        $this->reset(['parametro1', 'parametro2', 'parametro3', 'parametro4', 'parametro5']);
        $this->reporteEjec = Reporte::find($idReporte);
        $this->dispatch('abrirModal', modal: "modalPrepararQuery");
    }

    public function ejecutarQuery()
    {

        $reporteEjec = Reporte::find($this->idReporte);

        $valor1 = $this->parametro1;
        $valor2 = $this->parametro2;
        $valor3 = $this->parametro3;
        $valor4 = $this->parametro4;
        $valor5 = $this->parametro5;
        $select = [];

        $modulo = $reporteEjec->modulo;
        $tabla = $reporteEjec->tabla;
        $campos = $reporteEjec->campos;

        $sql = $reporteEjec->sql;
        $variables = $reporteEjec->variables;

        $parametro1 = $reporteEjec->parametro1;
        $operador1 = $reporteEjec->operador1;
        $tipo_dato1 = $reporteEjec->tipo_dato1;
        
        $parametro2 = $reporteEjec->parametro2;
        $operador2 = $reporteEjec->operador2;
        $tipo_dato2 = $reporteEjec->tipo_dato2;

        $parametro3 = $reporteEjec->parametro3;
        $operador3 = $reporteEjec->operador3;
        $tipo_dato3 = $reporteEjec->tipo_dato3;

        $parametro4 = $reporteEjec->parametro4;
        $operador4 = $reporteEjec->operador4;
        $tipo_dato4 = $reporteEjec->tipo_dato4;

        $parametro5 = $reporteEjec->parametro5;
        $operador5 = $reporteEjec->operador5;
        $tipo_dato5 = $reporteEjec->tipo_dato5;

        $camposTodos = ($campos == "*") ? true : false; 

        if( $camposTodos == false){
            $camposMatriz = explode(",", $campos);
            foreach($camposMatriz as $campo)
            {
                array_push($select, trim($campo));
            }
        }else{
            $select = "*";
        }
       
        if(!empty($sql))
        {

            // SEGURIDAD: el valor ingresado por el usuario se envía como parámetro enlazado
            // (binding) y nunca se concatena al SQL. Antes se usaba str_replace, lo que
            // permitía inyección SQL desde el campo "parámetro 1".
            [$sqlEnlazado, $bindings] = $this->enlazarVariable($sql, (string) $variables, $valor1);

            try {
                $db = DB::connection()->getPdo();
                $sentencia = $db->prepare($sqlEnlazado);
                $sentencia->execute($bindings);

                $columnas = [];
                for ($i = 0; $i < $sentencia->columnCount(); $i++) {
                    $col = $sentencia->getColumnMeta($i);
                    $columnas[] = $col['name'];
                }
                $queryEjec = $sentencia->fetchAll(\PDO::FETCH_OBJ);
            } catch (\Throwable $e) {
                // Se registra el SQL con marcadores (sin el valor ingresado) para poder diagnosticar.
                \Illuminate\Support\Facades\Log::error('Error al ejecutar reporte', [
                    'reporte_id' => $this->idReporte,
                    'error' => $e->getMessage(),
                    'variable' => (string) $variables,
                    'marcadores' => count($bindings),
                    'sql' => $sqlEnlazado,
                ]);
                $this->dispatch('cerrarModal', modal: "modalPrepararQuery");
                $this->dispatch('alerta', titulo: "No fue posible ejecutar el reporte. Revise el parámetro ingresado.", icono: 'error');
                return;
            }

            $select = $columnas;
        
        }else{

            $queryEjec = DB::table($tabla)->select($select)
                ->when(!empty($parametro1), fn ($query) => 
                    $query->where($parametro1, $operador1, $valor1)
                )
                ->when(!empty($parametro2), fn ($query) => 
                    $query->where($parametro2, $operador2, $valor2)
                )
                ->when(!empty($parametro3), fn ($query) => 
                    $query->where($parametro3, $operador3, $valor3)
                )
                ->when(!empty($parametro4), fn ($query) => 
                    $query->where($parametro4, $operador4, $valor4)
                )
                ->when(!empty($parametro5), fn ($query) => 
                    $query->where($parametro5, $operador5, $valor5)
                )
                ->get();

        }

        if( count($queryEjec) == 0 )
        {
            $this->dispatch('cerrarModal', modal: "modalPrepararQuery");
            $this->dispatch('alerta', titulo: "No existen registros para la consulta ejecutada, favor confirma los parámetros de entrada");

        }elseif( count($queryEjec) > 0 ){
            
            $this->reset(['parametro1', 'parametro2', 'parametro3', 'parametro4', 'parametro5']);
            $this->dispatch('cerrarModal', modal: "modalPrepararQuery");
            return $this->exportar($modulo, $select, $queryEjec);
            
        }
    }
    
    /**
     * Reemplaza la variable del SQL guardado (por ejemplo {periodo}) por marcadores "?"
     * y devuelve los valores a enlazar, uno por cada marcador, en el mismo orden.
     *
     * El SQL se recorre carácter a carácter para distinguir texto entre comillas:
     *  - fuera de comillas:        periodo = {periodo}       -> periodo = ?
     *  - literal que es sólo ella: periodo = '{periodo}'     -> periodo = ?
     *  - dentro de un literal:     nombre LIKE '%{texto}%'   -> nombre LIKE CONCAT('%', ?, '%')
     * Un "?" dentro de comillas no es un marcador para PDO; por eso el caso del LIKE
     * producía "SQLSTATE[HY093]: Invalid parameter number" (había 1 valor y 0 marcadores).
     * CONCAT() existe en MySQL y en PostgreSQL.
     *
     * @return array{0: string, 1: array<int, mixed>}
     */
    private function enlazarVariable(string $sql, string $variable, $valor): array
    {
        if ($variable === '' || ! str_contains($sql, $variable)) {
            return [$sql, []];
        }

        // En PostgreSQL un parámetro dentro de CONCAT() no tiene tipo conocido: se declara texto.
        $marcadorTexto = DB::connection()->getDriverName() === 'pgsql' ? 'CAST(? AS TEXT)' : '?';

        $resultado = '';
        $bindings = [];
        $largo = strlen($sql);
        $i = 0;

        while ($i < $largo) {
            $caracter = $sql[$i];

            // Comentarios: se copian tal cual (un "?" o la variable ahí no deben contar).
            if ($caracter === '-' && ($sql[$i + 1] ?? '') === '-') {
                $fin = strpos($sql, "\n", $i);
                $fin = $fin === false ? $largo : $fin;
                $resultado .= substr($sql, $i, $fin - $i);
                $i = $fin;
                continue;
            }
            if ($caracter === '/' && ($sql[$i + 1] ?? '') === '*') {
                $fin = strpos($sql, '*/', $i + 2);
                $fin = $fin === false ? $largo : $fin + 2;
                $resultado .= substr($sql, $i, $fin - $i);
                $i = $fin;
                continue;
            }

            // Literal de texto '...' (las comillas internas se escriben '').
            if ($caracter === "'") {
                $j = $i + 1;
                $contenido = '';
                while ($j < $largo) {
                    if ($sql[$j] === "'" && ($sql[$j + 1] ?? '') === "'") {
                        $contenido .= "'";
                        $j += 2;
                        continue;
                    }
                    if ($sql[$j] === "'") {
                        break;
                    }
                    $contenido .= $sql[$j];
                    $j++;
                }
                $literalOriginal = substr($sql, $i, min($j + 1, $largo) - $i);
                $i = $j + 1;

                if (! str_contains($contenido, $variable)) {
                    $resultado .= $literalOriginal;
                    continue;
                }

                $partes = explode($variable, $contenido);
                $piezas = [];
                foreach ($partes as $n => $parte) {
                    if ($parte !== '') {
                        $piezas[] = "'".str_replace("'", "''", $parte)."'";
                    }
                    if ($n < count($partes) - 1) {
                        $piezas[] = $marcadorTexto;
                        $bindings[] = $valor;
                    }
                }
                // Literal que es sólo la variable ('{periodo}') -> "?" simple, igual que antes.
                $resultado .= $contenido === $variable ? '?' : 'CONCAT('.implode(', ', $piezas).')';
                continue;
            }

            // Identificador entre comillas dobles o backticks: se copia sin cambios.
            if ($caracter === '"' || $caracter === '`') {
                $fin = strpos($sql, $caracter, $i + 1);
                $fin = $fin === false ? $largo : $fin + 1;
                $resultado .= substr($sql, $i, $fin - $i);
                $i = $fin;
                continue;
            }

            // La variable fuera de comillas.
            if (substr_compare($sql, $variable, $i, strlen($variable)) === 0) {
                $resultado .= '?';
                $bindings[] = $valor;
                $i += strlen($variable);
                continue;
            }

            $resultado .= $caracter;
            $i++;
        }

        return [$resultado, $bindings];
    }

    public function exportar($modulo, $campos, $query)
    {
        return Excel::download(new GenericoExport($campos, $query), ucwords($modulo).'_'.date("Ymd_His").'.xlsx');
    }

    public function verDetalle($idReporte)
    {
        $this->exigirPermiso('reportes.lateral.editar'); // SEGURIDAD: permiso verificado en el servidor
        $this->idReporte = $idReporte;
        $this->reporteEjec = Reporte::find($idReporte);

        $this->cobro_id = $this->reporteEjec->cobro_id;
        $this->modulo = $this->reporteEjec->modulo;
        $this->titulo = $this->reporteEjec->titulo;
        $this->tabla = $this->reporteEjec->tabla;
        $this->campos = $this->reporteEjec->campos;
        $this->parametro1 = $this->reporteEjec->parametro1;
        $this->operador1 = $this->reporteEjec->operador1;
        $this->tipo_dato1 = $this->reporteEjec->tipo_dato1;
        $this->parametro2 = $this->reporteEjec->parametro2;
        $this->operador2 = $this->reporteEjec->operador2;
        $this->tipo_dato2 = $this->reporteEjec->tipo_dato2;
        $this->parametro3 = $this->reporteEjec->parametro3;
        $this->operador3 = $this->reporteEjec->operador3;
        $this->tipo_dato3 = $this->reporteEjec->tipo_dato3;
        $this->parametro4 = $this->reporteEjec->parametro4;
        $this->operador4 = $this->reporteEjec->operador4;
        $this->tipo_dato4 = $this->reporteEjec->tipo_dato4;
        $this->parametro5 = $this->reporteEjec->parametro5;
        $this->operador5 = $this->reporteEjec->operador5;
        $this->tipo_dato5 = $this->reporteEjec->tipo_dato5;
        $this->sql = $this->reporteEjec->sql;
        $this->variables = $this->reporteEjec->variables;
        $this->dispatch('abrirModal', modal: "formUpdateReporteModal");

    }

    public function updateReporte()
    {

        $this->validate($this->rules);

        Reporte::where("id", "=", $this->idReporte)
            ->update([
                'modulo' => $this->modulo,
                'titulo' => $this->titulo,
                'tabla' => $this->tabla,
                'campos' => $this->campos,
                'parametro1' => $this->parametro1,
                'operador1' => $this->operador1,
                'tipo_dato1' => $this->tipo_dato1,
                'parametro2' => $this->parametro2,
                'operador2' => $this->operador2,
                'tipo_dato2' => $this->tipo_dato2,
                'parametro3' => $this->parametro3,
                'operador3' => $this->operador3,
                'tipo_dato3' => $this->tipo_dato3,
                'parametro4' => $this->parametro4,
                'operador4' => $this->operador4,
                'tipo_dato4' => $this->tipo_dato4,
                'parametro5' => $this->parametro5,
                'operador5' => $this->operador5,
                'tipo_dato5' => $this->tipo_dato5,
                'sql' => $this->sql,
                'variables' => $this->variables,
                'updated_at' => now()
            ]);
        
        $this->reset([
                'modulo',
                'titulo',
                'tabla',
                'campos',
                'parametro1',
                'operador1',
                'tipo_dato1',
                'parametro2',
                'operador2',
                'tipo_dato2',
                'parametro3',
                'operador3',
                'tipo_dato3',
                'parametro4',
                'operador4',
                'tipo_dato4',
                'parametro5',
                'operador5',
                'tipo_dato5',
                'sql',
                'variables',
                'cobro_id'
        ]);

        $this->dispatch('cerrarModal', modal: "formUpdateReporteModal");
        $this->dispatch('alerta', titulo: 'El reporte se modificó correctamente.');
        $this->render();
    }

    public function render()
    {
        $reportes = Reporte::where("reportes.estado_id", "=", $this->estadoId)
                        ->when(!empty($this->tituloReporte), fn ($query) => 
                            $query->where('reportes.titulo', 'LIKE', '%' . $this->tituloReporte . '%')
                        )
                        ->get();

        return view('livewire.reporte.reporte-listado')->with('reportes', $reportes);
    }
}
