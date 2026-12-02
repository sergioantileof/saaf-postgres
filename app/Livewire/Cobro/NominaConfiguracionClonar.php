<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use App\Models\ColumnaInforme;
use App\Models\ColumnaInformeDetalle;
use App\Models\ColumnaInformeFiltro;
use App\Models\ColumnaInformeHoja;
use App\Models\ColumnaNomina;
use App\Models\Grafico;
use App\Models\GraficoColumna;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class NominaConfiguracionClonar extends Component
{
    public User $user;
    public Cobro|Collection $nominas;
    public int $nominaId;
    public ColumnaNomina|Collection $columnasTipos;
    public ColumnaInforme|Collection $columnasInformes;
    public Grafico|Collection $columnasGraficos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $userEmpresaId;
    public int $nomina_id;

    public function mount()
    {
        $this->user = Auth::user();
        $this->userEmpresaId = $this->user->empresa_id;
        $this->nominas = Cobro::where("estado_id", "=", 1)->whereNotIn("id", [$this->nominaId])->orderBy("titulo", "asc")->get();
        $this->columnasTipos = ColumnaNomina::select("tipo", DB::Raw("COUNT(*) as cantidad"))->where("cobro_id", "=", $this->nominaId)->whereNotIn("tipo", ["reporte"])->distinct("tipo")->groupBy("tipo")->get();
        $this->columnasInformes = ColumnaInforme::where("cobro_id", "=", $this->nominaId)->get();
        $this->columnasGraficos = Grafico::where("columnable_id", "=", $this->nominaId)->get();

    }

    public function generarCopiado(string $valor, string $tabla)
    {

        $guardados = 0;

        if(empty($this->nomina_id))
        {
            $this->dispatch('alerta', titulo:'Debes seleccionar la nómina a la que se le asignarán las configuraciones.', icono:'error');

        }else
        {
         
            if($tabla == 'nominas')
            {
            
                $columnas = ColumnaNomina::where("cobro_id", "=", $this->nominaId)->where("tipo", "=", $valor)->get();

                foreach($columnas as $columna)
                {

                    $existe = ColumnaNomina::where("cobro_id", "=", $this->nomina_id)->where("tipo", "=", $valor)->where("columna_id", "=", $columna->columna_id)->count();

                    if($existe == 0)
                    {

                        ColumnaNomina::create(
                        [
                            'modulo' => $columna->modulo,
                            'tipo' => $columna->tipo,
                            'cobro_id' => $this->nomina_id,
                            'rendicion_recaudador_id' => $columna->rendicion_recaudador_id,
                            'columna_id' => $columna->columna_id,
                            'indice' => $columna->indice,
                            'titulo' => $columna->titulo,
                            'formato' => $columna->formato,
                            'formateo_entrada' => $columna->formateo_entrada,
                            'formateo_salida' => $columna->formateo_salida,
                            'editable' => $columna->editable,
                            'hoja_excel' => $columna->hoja_excel,
                            'formateo_matriz' => $columna->formateo_matriz,
                            'origen' => $columna->origen,
                            'valor_fijo' => $columna->valor_fijo,
                            'valor_matriz' => $columna->valor_matriz,
                            'inicio' => $columna->inicio,
                            'ancho' => $columna->ancho,
                            'grilla' => $columna->grilla,
                            'key' => $columna->key,
                            'key_cuadratura' => $columna->key_cuadratura,
                            'nulo' => $columna->nulo,
                            'tipo_input' => $columna->tipo_input,
                            'enlace_sql' => $columna->enlace_sql,
                            'base_campo' => $columna->base_campo,
                            'proceso' => $columna->proceso,
                            'columnable_id' => $columna->columnable_id,
                            'columnable_type' => $columna->columnable_type,
                            'categoria' => $columna->categoria,
                            'auxiliar_nombre' => $columna->auxiliar_nombre,
                            'auxiliar_campo' => $columna->auxiliar_campo,
                            'campo_cuadratura' => $columna->campo_cuadratura,
                            'estado_id' => $columna->estado_id,
                        ]);
                        
                        $guardados++;

                    }
                }

            }

            if($tabla == 'informes')
            {

                $columnaInforme = ColumnaInforme::where("id", "=", $valor)->first();
                $columnasInformesDetalles = ColumnaInformeDetalle::where("columnainforme_id", "=", $valor)->get();
                $columnasInformesFiltros = ColumnaInformeFiltro::where("columna_informe_id", "=", $valor)->get();
                $columnasInformesHojas = ColumnaInformeHoja::where("columna_informe_id", "=", $valor)->get();
                $columnas = ColumnaNomina::where("cobro_id", "=", $this->nominaId)->where("tipo", "=", "reporte")->get();



                $existeCN = ColumnaInforme::where("cobro_id", "=", $this->nomina_id)->where("tipo", "=", $columnaInforme->tipo)->where("titulo", "=", $columnaInforme->titulo)->first();
                if(empty($existeCN))
                {
                    $informe = ColumnaInforme::create(
                    [
                        'cobro_id' => $this->nomina_id,
                        'tipo' => $columnaInforme->tipo,
                        'titulo' => $columnaInforme->titulo,
                        'titulo_reporte' => $columnaInforme->titulo_reporte,
                        'ruta_disco' => $columnaInforme->ruta_disco,
                        'metodo_entrega' => $columnaInforme->metodo_entrega,
                        'formato' => $columnaInforme->formato,
                        'separador' => $columnaInforme->separador,
                        'disco_id' => $columnaInforme->disco_id,
                        'estado_id' => $columnaInforme->estado_id,
                        'created_at' => $columnaInforme->created_at,
                        'updated_at' => $columnaInforme->updated_at
                    ]);

                    $columnainforme_id = $informe->id;
                }else
                {
                    $columnainforme_id = $existeCN->id;
                }

                foreach($columnas as $columna)
                {
                    $existe = ColumnaNomina::where("cobro_id", "=", $this->nomina_id)->where("tipo", "=", $valor)->where("columna_id", "=", $columna->columna_id)->count();
                    if($existe == 0)
                    {

                        ColumnaNomina::create(
                        [
                            'modulo' => $columna->modulo,
                            'tipo' => $columna->tipo,
                            'cobro_id' => $this->nomina_id,
                            'rendicion_recaudador_id' => $columna->rendicion_recaudador_id,
                            'columna_id' => $columna->columna_id,
                            'indice' => $columna->indice,
                            'titulo' => $columna->titulo,
                            'formato' => $columna->formato,
                            'formateo_entrada' => $columna->formateo_entrada,
                            'formateo_salida' => $columna->formateo_salida,
                            'editable' => $columna->editable,
                            'hoja_excel' => $columna->hoja_excel,
                            'formateo_matriz' => $columna->formateo_matriz,
                            'origen' => $columna->origen,
                            'valor_fijo' => $columna->valor_fijo,
                            'valor_matriz' => $columna->valor_matriz,
                            'inicio' => $columna->inicio,
                            'ancho' => $columna->ancho,
                            'grilla' => $columna->grilla,
                            'key' => $columna->key,
                            'key_cuadratura' => $columna->key_cuadratura,
                            'nulo' => $columna->nulo,
                            'tipo_input' => $columna->tipo_input,
                            'enlace_sql' => $columna->enlace_sql,
                            'base_campo' => $columna->base_campo,
                            'proceso' => $columna->proceso,
                            'columnable_id' => $columnainforme_id,
                            'columnable_type' => $columna->columnable_type,
                            'categoria' => $columna->categoria,
                            'auxiliar_nombre' => $columna->auxiliar_nombre,
                            'auxiliar_campo' => $columna->auxiliar_campo,
                            'campo_cuadratura' => $columna->campo_cuadratura,
                            'estado_id' => $columna->estado_id,
                        ]);
                        
                        $guardados++;

                    }
                }

                foreach($columnasInformesDetalles as $columnaInformeDetalle)
                {
                    $existeID = ColumnaInformeDetalle::where("columnainforme_id", "=", $columnainforme_id)->where("cobro_id", "=", $this->nomina_id)->where("columna_id", "=", $columnaInformeDetalle->columna_id)->count();
                    if($existeID == 0)
                    {

                        ColumnaInformeDetalle::create(
                        [
                            'cobro_id' => $this->nomina_id,
                            'columna_id' => $columnaInformeDetalle->columna_id,
                            'columnainforme_id' => $columnainforme_id,
                            'tipo' => $columnaInformeDetalle->tipo,
                            'titulo' => $columnaInformeDetalle->titulo,
                            'accion' => $columnaInformeDetalle->accion,
                            'accion_nombre' => $columnaInformeDetalle->accion_nombre,
                            'estado_id' => 1,
                            'created_at' => NOW(),
                            'updated_at' => NOW(),
                        ]);
                        
                        $guardados++;

                    }
                }

                foreach($columnasInformesFiltros as $columnaInformeFiltro)
                {
                    $existeIF = ColumnaInformeFiltro::where("columna_informe_id", "=", $columnainforme_id)->where("columna_id", "=", $columnaInformeFiltro->columna_id)->count();
                    if($existeIF == 0)
                    {

                        ColumnaInformeFiltro::create(
                        [
                            'columna_informe_id' => $columnainforme_id,
                            'rendicion_recaudador_id' => $columnaInformeFiltro->rendicion_recaudador_id,
                            'columna_id' => $columnainforme_id,
                            'titulo' => $columnaInformeFiltro->titulo,
                            'operador' => $columnaInformeFiltro->operador,
                            'valor' => $columnaInformeFiltro->valor,
                            'tipo' => $columnaInformeFiltro->tipo,
                            'requerido' => $columnaInformeFiltro->requerido,
                            'accion' => $columnaInformeFiltro->accion,
                            'tipo_filtro' => $columnaInformeFiltro->tipo_filtro,
                            'estado_id' => 1,
                            'created_at' => NOW(),
                            'updated_at' => NOW(),
                        ]);
                        
                        $guardados++;

                    }
                }

                foreach($columnasInformesHojas as $columnaInformeHoja)
                {
                    $existeIH = ColumnaInformeHoja::where("columna_informe_id", "=", $columnainforme_id)->where("titulo", "=", $columnaInformeHoja->titulo)->count();
                    if($existeIH == 0)
                    {
                        ColumnaInformeHoja::create(
                        [
                            'columna_informe_id' => $columnainforme_id,
                            'titulo' => $columnaInformeHoja->titulo,
                            'fila_inicio' => $columnaInformeHoja->fila_inicio,
                            'relleno_celda' => $columnaInformeHoja->relleno_celda,
                            'logo' => $columnaInformeHoja->logo,
                            'union' => $columnaInformeHoja->union,
                            'estado_id' => 1,
                            'created_at' => NOW(),
                            'updated_at' => NOW(),
                        ]);
                        
                        $guardados++;

                    }
                }
            }
            
            if($tabla == 'graficos')
            {

                $grafico = Grafico::where("id", "=", $valor)->first();
                $columnasGraficos = GraficoColumna::where("grafico_id", "=", $valor)->get();

                $existeG = Grafico::where("columnable_id", "=", $this->nomina_id)->where("titulo", "=", $grafico->titulo)->first();
                
                if(empty($existeG))
                {

                    $graf = Grafico::create(
                    [
                        'titulo' => $grafico->titulo,
                        'tipo' => $grafico->tipo,
                        'colores' => $grafico->colores,
                        'alto' => $grafico->alto,
                        'espacio' => $grafico->espacio,
                        'tituloX' => $grafico->tituloX,
                        'tituloY' => $grafico->tituloY,
                        'limite_registros' => $grafico->limite_registros,
                        'columnable_id' => $this->nomina_id,
                        'columnable_type' => $grafico->columnable_type,
                        'estado_id' => 1,
                        'created_at' => NOW(),
                        'updated_at' => NOW()
                    ]);

                    $grafico_id = $graf->id;
                    
                }else
                {
                    $grafico_id = $existeG->id;
                }

                foreach($columnasGraficos as $columnaGrafico)
                {
                    $existeGC = GraficoColumna::where("grafico_id", "=", $grafico_id)->where("columna_id", "=", $columnaGrafico->columna_id)->where("titulo", "=", $columnaGrafico->titulo)->count();
                    if($existeGC == 0)
                    {

                        GraficoColumna::create(
                        [
                            'modulo' => $columnaGrafico->modulo,
                            'grafico_id' => $grafico_id,
                            'columna_id' => $columnaGrafico->columna_id,
                            'titulo' => $columnaGrafico->titulo,
                            'indice' => $columnaGrafico->indice,
                            'categoria' => $columnaGrafico->categoria,
                            'estado_id' => 1,
                            'created_at' => NOW(),
                            'updated_at' => NOW(),
                        ]);

                        $guardados++;
                    }
                }
            }

            if($guardados > 0)
            {
                $this->dispatch('alerta', titulo:'Se realizó con éxito el copiado de la configuración, se crearon ' . $guardados . ' columnas de ' . ucwords($valor) . '.', icono:'success');
            }else
            {
                $this->dispatch('alerta', titulo:'No se grabó ninguna configuración, posiblemente los campos ya están configurados.', icono:'info');
            }

            $this->reset(['nomina_id']);

        }
        $this->mount();
    }

    public function render()
    {
        return view('livewire.cobro.nomina-configuracion-clonar');
    }
}
