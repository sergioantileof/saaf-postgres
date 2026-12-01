<?php

use App\Models\TareasProgramada;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new \App\Jobs\Callbot\DispatchPendingCallsJob)
    ->everyFiveMinutes()
    ->timezone(config('callbot.dispatch.timezone'))
    ->between(config('callbot.dispatch.window_start'), config('callbot.dispatch.window_end'))
    ->name('callbot-dispatch')
    ->withoutOverlapping();

//Opcional: crear casos nuevos cada mañana desde la tabla de deudores
//Schedule::command('callbot:import-cases')->dailyAt('07:30')->timezone('America/Santiago');

// $tareas = TareasProgramada::where("estado_id", "=", 1)->get();

// if(!empty($tareas))
// {

//     foreach($tareas as $tarea)
//     {
//         $comando = $tarea->comando;
//         $periodicidad = $tarea->periodicidad;
//         $cron = $tarea->cron;
//         $segundo_plano = $tarea->segundo_plano;
//         if($segundo_plano == '0')
//         {
        
//             Schedule::command($comando)->cron($cron)->withoutOverlapping();
        
//         }elseif($segundo_plano == '1')
//         {

//             Schedule::command($comando)->cron($cron)->runInBackground();

//         }
//     }
    
// }

// Schedule::command('passport:purge')->dailyAt('08:45');
// Schedule::command('exportar:exportar-reporte-seguro-txt-command')->everyMinute();
// Schedule::command('subnomina:subnomina-eliminar-command')->everyMinute();
// Schedule::command('importar:importar-maestro-cuentas-command')->everyMinute()->runInBackground();
// Schedule::command('importar:importar-cca-command')->everyMinute();
// Schedule::command('importar:importar-remuneraciones-command')->everyMinute();
// Schedule::command('importar:importar-momina-rendicion-recaudador-command')->everyMinute();
// Schedule::command('importar:importar-rendicion-dinamica-command')->everyMinute();
// Schedule::command('importar:importar-transacciones-command')->everyMinute()->runInBackground();
// Schedule::command('app:cuadraturas-rendiciones-command')->everyMinute();
// Schedule::command('app:cuadraturas-sin-rendiciones-command')->everyMinute();
// Schedule::command('importar:importar-rendicion-cca-command')->everyMinute();
// Schedule::command('app:cuadraturas-informe-resumen-rendiciones-command')->everyMinute();
// Schedule::command('importar:importar-polizas-command')->everyMinute();//Proceso para leer el archivo que se agende para actualizar la table de Pólizas
// Schedule::command('exportar:exportar-reporte-informe-command')->everyMinute();
// Schedule::command('importar:importar-contactos-command')->everyMinute();
// Schedule::command('email:lee-email-bandeja-command')->everyTenMinutes();//everyTenMinutes
// Schedule::command('email:lee-email-bandeja-rezagado-viernes-command')->weeklyOn(1, '8:40');
// Schedule::command('email:lee-email-bandeja-rezagado-sabado-command')->weeklyOn(1, '8:50');
// Schedule::command('email:lee-email-bandeja-rezagado-domingo-command')->weeklyOn(1, '8:55');
// //Grupo del mismo proceso
// Schedule::command('email:emails-requerimientos-pendientes-command')->dailyAt('08:50');
// Schedule::command('email:emails-requerimientos-pendientes-command')->dailyAt('12:00');
// Schedule::command('email:emails-requerimientos-pendientes-command')->dailyAt('15:30');
// Schedule::command('email:emails-requerimientos-pendientes-command')->dailyAt('18:30');
// //Suscripciones
// Schedule::command('email:emails-resumen-suscripciones-campañas-command')->dailyAt('09:00');
// Schedule::command('email:emails-resumen-suscripciones-campañas-command')->dailyAt('12:00');
// Schedule::command('email:emails-resumen-suscripciones-campañas-command')->dailyAt('18:00');
// //Grupo del mismo proceso
// Schedule::command('email:emails-resumen-estados-campañas-command')->dailyAt('18:45');
// Schedule::command('generar:generar-archivos-debitos-command')->everyMinute();
// Schedule::command('exportar:exportar-requerimientos-carpetas-usuarios-command')->everyMinute();
// Schedule::command('importar:importar-nomina-command')->everyMinute();//Importa nóminas agendadas en la base de datos
// Schedule::command('importar:importar-formulario-digitaccion-command')->everyFiveMinutes();
// Schedule::command('importar:alodesk-importar-reporte-llamadas-command')->everyMinute();
// Schedule::command('importar:importar-tracking-emails-command')->everyMinute();
// Schedule::command('importar:importar-rendicion-command')->everyMinute();//Importación de nóminas de rendición de recaudación de HCD
// Schedule::command('api-carga:indicadores-carga-command')->monthlyOn(10, '08:45');
// Schedule::command('importar:importar-user-codigos-filtros-command')->everyMinute();
// Schedule::command('app:brevo-actualiza-eventos-command')->hourlyAt(10);
// Schedule::command('importar:importar-respuesta-recaudacion-command')->everyMinute();
//Schedule::command('importador:carga-cartola-santander-command')->dailyAt('15:40');
//Schedule::command('importador:carga-cartola-santander-command')->everyMinute();
//Schedule::command('importador:carga-cartola-santander-command')->everyMinute();
//Schedule::command('extraccion:extraccion-datos-nominas-command')->dailyAt('19:28');
//Schedule::command('transformar:transformar-datos-nominas-command')->dailyAt('22:53');
//Schedule::command('transformar:transformar-tiff-datos-nominas-command')->dailyAt('23:22');
//Schedule::command('importar:importar-actualizacion-nominas-command')->dailyAt('19:00');