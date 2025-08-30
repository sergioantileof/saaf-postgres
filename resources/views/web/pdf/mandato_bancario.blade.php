<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<style>

    @page{
        margin: 0.5cm 1.5cm 1.5cm 1.0cm;/*b-l-r-t*/
        font-size: 11px;
    }

    body{
        color: #999;
    }

    .boxCheck{
        border:1px solid #008EDD; 
        width:13px; 
        height:13px; 
        display:inline-block;
        text-align: center;
        padding-bottom: 2px;
        font-size: 12px;
        margin-top: 2px; 
    }

    .boxCuenta{
        border:1px solid #008EDD; 
        width:360px; 
        height:26px; 
        display:inline-block;
        padding: 3px;
        padding-left: 10px; 
    }

    .boxNombreTitular{
        border:1px solid #008EDD; 
        width:500px; 
        height:26px; 
        display:inline-block;
        padding: 3px;
        padding-left: 10px; 
    }

    .boxRut{
        border:1px solid #008EDD; 
        width:130px; 
        height:26px; 
        display:inline-block;
        padding: 3px;
        padding-left: 10px; 
    }

    .boxIdentificador{
        border:1px solid #008EDD; 
        width:150px; 
        height:26px; 
        display:inline-block;
        padding: 3px; 
        padding-left: 10px;      
    }

    .boxPagoPrima{
        background-color: #008EDD;        
        border:1px solid #008EDD; 
        color: white;
        font-weight: bold;
        width:100%; 
        height:30px; 
        padding: 3px;        
    }

    .boxDia{
        border:1px solid #008EDD;
        width:40px;
        height:26px; 
        display:inline-block;
        padding: 3px;
        padding-left: 10px; 
    }

    .boxMes{
        border:1px solid #008EDD;
        width:40px;
        height:26px; 
        display:inline-block;
        padding: 3px;
        padding-left: 10px; 
    }

    .boxAnio{
        border:1px solid #008EDD;
        width:75px;
        height:26px; 
        display:inline-block;
        padding: 3px;
        padding-left: 10px; 
    }

    .tablaPagoPrima{
        border:1px solid #008EDD; 
        padding: 0px;
    }

</style>
</head>
<body>
    <div style="border: 0px solid blue;">
        <table style="width:100%">
            <tr>
                <td style="width: 70%; padding-top: 15px;">
                    Cod Banco: 0491-001 / Cod CCA: 1051090000
                </td>
                <td style="width: 30%;">
                    <img src="{{asset('assets/images/brand-logos/logo-metlife.jpg')}}" width="200" alt="MetLife">
                </td>
            </tr>
        </table>
    </div>
    
    <br>

    <div style="border: 0px solid blue;">
        <table style="width:80%">
            <tr>
                <td>
                    <p>
                        <strong>
                            AUTORIZACIÓN DE DESCUENTO EN CUENTA CORRIENTE BANCARIA PARA PAGO A METLIFE CHILE SEGUROS DE VIDA S.A. (PAC)
                        </strong>
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <br>

    <div style="border: 0px solid blue;">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th style="width: 60%;">Número de Cuenta</th>
                    <th style="width: 40%;">Tipo de Cuenta</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="width: 60%;">
                        <table style="width:100%">
                            <tr>
                                <td>
                                    <div class="boxCuenta">
                                        @empty(!$datos['numero_cuenta']) {{$datos['numero_cuenta']}} @endempty
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 40%;">
                        <table style="width:100%">
                            <tr>
                                <td><div class="boxCheck">@if($datos['tipo_cuenta'] == 'corriente') X @else &nbsp; @endempty</div> Cuenta Corriente</td>
                                <td><div class="boxCheck">@if($datos['tipo_cuenta'] == 'vista') X @else &nbsp; @endempty</div> Cuenta Vista</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="border: 0px solid blue;">
        <table>
            <thead>
                <tr>
                    <th>Nombre del Titular/Mandante</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="boxNombreTitular">
                            {{strtoupper($datos['cliente'])}}
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="border: 0px solid blue;">
        <table>
            <thead>
                <tr>
                    <th>Rut</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <table style="width:100%">
                            <div class="boxRut">
                                {{strtoupper($datos['rut'])}}-{{strtoupper($datos['dv'])}}
                            </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="border: 0px solid blue;">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Selecciona el Banco</th>
                    <th>&nbsp;</th>
                    <th>ID de Cobros</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="width: 70%;">
                        <table style="width:100%">
                            <tr>
                                <td><div class="boxCheck">@if($datos['banco'] == '016') X @else &nbsp; @endempty</div> BCI</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '012') X @else &nbsp; @endempty</div> Estado</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '039') X @else &nbsp; @endempty</div> Itaú Corpbanca</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '014') X @else &nbsp; @endempty</div> Scotiabank</td>
                            </tr>
                            <tr>
                                <td><div class="boxCheck">@if($datos['banco'] == '028') X @else &nbsp; @endempty</div> BICE</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '051') X @else &nbsp; @endempty</div> Falabella</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '037') X @else &nbsp; @endempty</div> Santander</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '999') X @else &nbsp; @endempty</div> Scotiabank Azul</td>
                            </tr>
                            <tr>
                                <td><div class="boxCheck">@if($datos['banco'] == '001') X @else &nbsp; @endempty</div> Chile (Edwards-<br>Citibank)</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '009') X @else &nbsp; @endempty</div> Internacional</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '888') X @else &nbsp; @endempty</div> Santander Banefe</td>
                                <td><div class="boxCheck">@if($datos['banco'] == '049') X @else &nbsp; @endempty</div> Security</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 10%;">
                        &nbsp;
                    </td>
                    <td style="width: 20%;">
                        <table style="width:100%">
                            <tr>
                                <td style="width: 5%;">1.</td>
                                <td style="width: 95%;"><div class="boxIdentificador">@empty(!$datos['identificador1']) {{$datos['identificador1']}} @else &nbsp; @endempty</div></td>
                            </tr>
                            <tr>
                                <td style="width: 5%;">2.</td>
                                <td style="width: 95%;"><div class="boxIdentificador">@empty(!$datos['identificador2']) {{$datos['identificador2']}} @else &nbsp; @endempty</div></td>
                            </tr>
                            <tr>
                                <td style="width: 5%;">3.</td>
                                <td style="width: 95%;"><div class="boxIdentificador">@empty(!$datos['identificador3']) {{$datos['identificador3']}} @else &nbsp; @endempty</div></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <br>

    <div class="tablaPagoPrima" style="border: 0px solid blue;">
        <table style="width: 100%;">
            <tr>
                <td class="boxPagoPrima">
                    PAGO DE PRIMA RECURRENTE
                </td>
            </tr>
            <tr>
                <td style="width:100%; border: #008EDD 1px solid; margin: 0px; padding: 3px;">
                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 25%;"><div class="boxCheck">x</div> Mensual Indefinida</td>
                            <td style="width: 25%;"><div class="boxCheck"></div> Trimestral Indefinida</td>
                            <td style="width: 25%;"><div class="boxCheck"></div> Semestral Indefinida</td>
                            <td style="width: 25%;"><div class="boxCheck"></div> Anual Indefinida</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <br>

    <div style="border: 0px solid blue;">
        <ol>
            <li>
                Por el presente instrumento el "Mandante", ya individualizado, otorga mandato mercantil al "Banco", para que pague a MetLife Chile Seguros de Vida S.A., Rut: 99.289.000-2, el monto de las primas, impuestos, u otros cobros asociados.
            </li>
            <li>
                El Mandante mantendrá fondos disponibles en la cuenta bancaria, incluidos los de su línea de crédito automática y/o sobregiro si la tuviera, para cubrir estos cargos. De no estar disponibles los fondos faculta al mandatario para debitar las primas convenidas tan pronto existan montos suficientes.
            </li>
            <li>
                El presente mandato afecta al conjunto de pólizas y renovaciones celebradas con la Compañía durante la vigencia de este, y autoriza su pago mediante la modalidad PAC.
            </li>
            <li>
                El monto de la prima y su modalidad de pago, se encuentran insertas en las condiciones particulares de cada póliza. Comenzando a regir el mandato desde su otorgamiento y por un plazo indefinido.
            </li>
            <li>
                El Mandato expira por cierre de la cuenta de cargo o por revocación del mandante.
            </li>
            <li>
                La compañía queda liberada de cualquier responsabilidad respecto de la institución recaudadora salvo en la entrega de información para los cobros respectivos, liberando a esta última de toda responsabilidad.
            </li>
            <li>
                Si cualquiera de las primas no fuere pagada, la institución recaudadora no tendrá responsabilidad alguna, debiendo el mandante procurar el pago directamente a la compañía.
            </li>
            <li>
                MetLife Chile Seguros de Vida S.A., no asume ninguna responsabilidad frente a reclamos que se formulen por la imposibilidad de efectuar el cargo, cuando ello ha sido consecuencia de la falta de fondos.
            </li>
        </ol>
    </div>

    <div style="border: 0px solid blue;">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>&nbsp;</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="width: 30%;">
                        <table style="width:100%">
                            <tr>
                                <td><div class="boxDia">{{$datos['d']}}</td>
                                <td>/</td>
                                <td><div class="boxMes">{{$datos['m']}}</td>
                                <td>/</td>
                                <td><div class="boxAnio">{{$datos['a']}}</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 40%;">
                        __________________________________________
                    </td>
                    <td style="width: 30%;">
                        ________________
                    </td>
                </tr>
                <tr>
                    <td style="width: 30%;">
                        <table style="width:100%">
                            <tr>
                                <td>Día</td>
                                <td>&nbsp;</td>
                                <td>Mes</td>
                                <td>&nbsp;</td>
                                <td>Año</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 40%;">&nbsp;&nbsp;Firma del mandante según registro en el banco</td>
                    <td style="width: 30%;">Huella Digital</td>
                </tr>
            </tbody>
        </table>
    </div>

    <br>

    <div style="border: 0px solid blue;">
        <table>
            <thead>
                <tr style="text-align: center;width: 100%;">
                    <th><img src="{{asset('assets/images/brand-logos/linea-logo-metlife.jpg')}}" width="90%" alt="MetLife"></th>
                </tr>
            </thead>
            <tbody>
                <tr style="text-align: center; font-size: 9px;">
                    <td>
                        MetLife Chile Seguros de Vida S.A. - Agustinas 640, piso 1, Santiago - 600 390 3000 - www.metlife.cl
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>