<!DOCTYPE html>
<html lang="en">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<head>
<style>

    @page{
        margin: 0.5cm 1.5cm 1.5cm 1.0cm;/*b-l-r-t*/
        font-size: 15px;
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
    table
    {
    border-collapse:unset;   
    }
</style>
</head>
<body>
    <p>{!! $asunto !!}</p>

    {!! $cuerpo !!}
</body>
</html>