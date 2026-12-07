<?php

namespace App\Services\FormReader\Cotizacion;

use App\Models\FormDocument;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;

/**
 * Excel del JSON "Cotización": el mismo contenido que entrega CotizacionJsonBuilder,
 * en una planilla.
 *
 * Hojas:
 *  - Cotización: una fila por dato, en el mismo orden del JSON.
 *      Sección   = clave de primer nivel (General para los datos sueltos: IdOrigenCotizacion, TipoVentaID…)
 *      Campo     = ruta dentro de la sección (Sexo.TipoID, CoberturasSeleccionadas[1].Cobertura.Id…)
 *      Ruta JSON = ruta completa (Titular.Sexo.TipoID), para buscarla en el JSON
 *      Valor / Tipo (texto, número, booleano, nulo, lista vacía)
 *  - Errores: los mensajes del arreglo Errores.
 *  - JSON: el JSON completo, una línea por fila (idéntico al archivo JSON Personalizado).
 *
 * Los textos se escriben como texto (no como fórmula ni número), así un valor que empiece
 * con "=" no se ejecuta en Excel y se conservan ceros a la izquierda ("0", "01").
 */
class CotizacionExcelExporter
{
    private const AZUL = '181C40';      // azul marino de la plataforma

    private const MORADO = '8673E0';    // color principal del lector de formularios

    private const GRIS = 'EFF0F4';

    /**
     * Genera el archivo y devuelve su ruta temporal (el llamador debe borrarlo).
     */
    public function generar(FormDocument $document, array $cotizacion): string
    {
        $libro = new Spreadsheet();
        $libro->getProperties()
            ->setCreator('SAAF · Lectura de formularios')
            ->setTitle('Cotización OCR '.$document->original_name)
            ->setSubject('JSON Cotización en Excel');

        $this->hojaCotizacion($libro->getActiveSheet(), $document, $cotizacion);
        $this->hojaErrores($libro->createSheet(), (array) ($cotizacion['Errores'] ?? []));
        $this->hojaJson($libro->createSheet(), $cotizacion);
        $libro->setActiveSheetIndex(0);

        $ruta = tempnam(sys_get_temp_dir(), 'cotizacion_');
        if ($ruta === false) {
            throw new RuntimeException('No se pudo crear el archivo temporal del Excel.');
        }

        (new Xlsx($libro))->save($ruta);
        $libro->disconnectWorksheets();

        return $ruta;
    }

    /**
     * JSON aplanado: [[sección, campo, ruta, valor, tipo], ...] en el orden del JSON.
     *
     * @return array<int, array{0:string, 1:string, 2:string, 3:mixed, 4:string}>
     */
    public static function aplanar(array $cotizacion): array
    {
        $filas = [];
        foreach ($cotizacion as $clave => $valor) {
            if (is_array($valor)) {
                self::recorrer((string) $clave, '', $valor, $filas);
            } else {
                $filas[] = ['General', (string) $clave, (string) $clave, $valor, self::tipo($valor)];
            }
        }

        return $filas;
    }

    // ------------------------------------------------------------------ hojas

    private function hojaCotizacion(Worksheet $hoja, FormDocument $document, array $cotizacion): void
    {
        $hoja->setTitle('Cotización');

        $hoja->setCellValueExplicit('A1', 'Cotización OCR', DataType::TYPE_STRING);
        $hoja->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB(self::AZUL);
        $this->texto($hoja, 'A2', 'Archivo: '.$document->original_name);
        $this->texto($hoja, 'A3', 'Documento: '.$document->uuid.'   ·   Generado: '.now()->format('d-m-Y H:i'));
        $hoja->getStyle('A2:A3')->getFont()->setSize(9)->getColor()->setRGB('878A99');

        $encabezados = ['Sección', 'Campo', 'Ruta JSON', 'Valor', 'Tipo'];
        $filaInicio = 5;
        foreach ($encabezados as $i => $titulo) {
            $this->texto($hoja, Coordinate::stringFromColumnIndex($i + 1).$filaInicio, $titulo);
        }
        $this->estiloEncabezado($hoja, 'A'.$filaInicio.':E'.$filaInicio);

        $fila = $filaInicio;
        $seccionAnterior = null;
        foreach (self::aplanar($cotizacion) as [$seccion, $campo, $ruta, $valor, $tipo]) {
            $fila++;
            $this->texto($hoja, 'A'.$fila, $seccion);
            $this->texto($hoja, 'B'.$fila, $campo);
            $this->texto($hoja, 'C'.$fila, $ruta);
            $this->valor($hoja, 'D'.$fila, $valor, $tipo);
            $this->texto($hoja, 'E'.$fila, $tipo);

            // Separador visual entre secciones.
            if ($seccionAnterior !== null && $seccion !== $seccionAnterior) {
                $hoja->getStyle('A'.$fila.':E'.$fila)->getBorders()->getTop()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB(self::MORADO);
            }
            if ($tipo === 'nulo' || $tipo === 'lista vacía') {
                $hoja->getStyle('D'.$fila.':E'.$fila)->getFont()->getColor()->setRGB('A0A4B8');
            }
            $seccionAnterior = $seccion;
        }

        $hoja->getStyle('A'.($filaInicio + 1).':A'.$fila)->getFont()->setBold(true)->getColor()->setRGB(self::AZUL);
        $hoja->getStyle('A'.$filaInicio.':E'.$fila)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $hoja->getStyle('D'.($filaInicio + 1).':D'.$fila)->getAlignment()->setWrapText(true)->setHorizontal(Alignment::HORIZONTAL_LEFT);

        foreach (['A' => 18, 'B' => 42, 'C' => 52, 'D' => 48, 'E' => 12] as $col => $ancho) {
            $hoja->getColumnDimension($col)->setWidth($ancho);
        }
        $hoja->setAutoFilter('A'.$filaInicio.':E'.$fila);
        // Impresión: horizontal, ajustada al ancho de la página, repitiendo el encabezado.
        $hoja->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)->setFitToWidth(1)->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd($filaInicio, $filaInicio);
        $hoja->freezePane('A'.($filaInicio + 1));
    }

    private function hojaErrores(Worksheet $hoja, array $errores): void
    {
        $hoja->setTitle('Errores');
        $this->texto($hoja, 'A1', 'N°');
        $this->texto($hoja, 'B1', 'Detalle');
        $this->estiloEncabezado($hoja, 'A1:B1');

        if ($errores === []) {
            $this->texto($hoja, 'B2', 'Sin errores.');
            $hoja->getStyle('B2')->getFont()->setItalic(true)->getColor()->setRGB('3FB68B');
        }
        foreach (array_values($errores) as $i => $mensaje) {
            $hoja->setCellValue('A'.($i + 2), $i + 1);
            $this->texto($hoja, 'B'.($i + 2), is_scalar($mensaje) ? (string) $mensaje : json_encode($mensaje, JSON_UNESCAPED_UNICODE));
        }

        $hoja->getColumnDimension('A')->setWidth(6);
        $hoja->getColumnDimension('B')->setWidth(120);
        $hoja->getStyle('B:B')->getAlignment()->setWrapText(true);
        $hoja->freezePane('A2');
    }

    private function hojaJson(Worksheet $hoja, array $cotizacion): void
    {
        $hoja->setTitle('JSON');
        $json = json_encode($cotizacion, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        foreach (explode("\n", (string) $json) as $i => $linea) {
            $this->texto($hoja, 'A'.($i + 1), $linea);
        }
        $hoja->getColumnDimension('A')->setWidth(110);
        $hoja->getStyle('A:A')->getFont()->setName('Consolas')->setSize(10);
    }

    // ------------------------------------------------------------------ apoyo

    private static function recorrer(string $seccion, string $camino, array $valor, array &$filas): void
    {
        $rutaBase = self::ruta($seccion, $camino);

        if ($valor === []) {
            $filas[] = [$seccion, $camino === '' ? '(sin elementos)' : $camino, $rutaBase, null, 'lista vacía'];

            return;
        }

        $esLista = array_is_list($valor);
        foreach ($valor as $clave => $hijo) {
            // Listas numeradas desde 1, como se leen en el formulario: [1], [2]…
            $paso = $esLista ? '['.((int) $clave + 1).']' : (string) $clave;
            $sub = $camino === '' ? $paso : ($esLista ? $camino.$paso : $camino.'.'.$paso);

            if (is_array($hijo)) {
                self::recorrer($seccion, $sub, $hijo, $filas);
            } else {
                $filas[] = [$seccion, $sub, self::ruta($seccion, $sub), $hijo, self::tipo($hijo)];
            }
        }
    }

    /** "Titular" + "Sexo.TipoID" → "Titular.Sexo.TipoID"; "Errores" + "[1]" → "Errores[1]". */
    private static function ruta(string $seccion, string $camino): string
    {
        if ($camino === '') {
            return $seccion;
        }

        return $seccion.(str_starts_with($camino, '[') ? '' : '.').$camino;
    }

    private static function tipo($valor): string
    {
        return match (true) {
            $valor === null => 'nulo',
            is_bool($valor) => 'booleano',
            is_int($valor), is_float($valor) => 'número',
            default => 'texto',
        };
    }

    private function valor(Worksheet $hoja, string $celda, $valor, string $tipo): void
    {
        match ($tipo) {
            'número' => $hoja->setCellValueExplicit($celda, $valor, DataType::TYPE_NUMERIC),
            'booleano' => $this->texto($hoja, $celda, $valor ? 'true' : 'false'),
            'nulo', 'lista vacía' => $this->texto($hoja, $celda, $tipo === 'nulo' ? 'null' : '[]'),
            default => $this->texto($hoja, $celda, (string) $valor),
        };

        // Números enteros sin separador de miles (RUT, IDs).
        if ($tipo === 'número' && is_int($valor)) {
            $hoja->getStyle($celda)->getNumberFormat()->setFormatCode('0');
        }
    }

    private function texto(Worksheet $hoja, string $celda, string $texto): void
    {
        $hoja->setCellValueExplicit($celda, $texto, DataType::TYPE_STRING);
    }

    private function estiloEncabezado(Worksheet $hoja, string $rango): void
    {
        $estilo = $hoja->getStyle($rango);
        $estilo->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $estilo->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::AZUL);
        $estilo->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $hoja->getRowDimension((int) preg_replace('/\D/', '', explode(':', $rango)[0]))->setRowHeight(20);
    }
}
