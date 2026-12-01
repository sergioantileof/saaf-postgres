<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="fw-semibold fs-18 mb-0">Bienvenido al sistema de administración.</p>
            <span class="fs-semibold text-muted">Realice un completo seguimiento de las actividad relacionadas a las Campañas de Cobranzas.</span>
        </div>
    </x-slot>

    <div class="row">
        @livewire('graficos.llamado.header-filtro', ['cobro_id' => $cobro_id, 'periodos' => $periodos, 'periodoActual' => $periodoActual, 'nomina' => $nomina, 'subnomina' => $subnomina, 'posicionA' => $posicionA, 'subnominaAnterior' => $subnominaAnterior, 'posicionB' => $posicionB])
    </div>

    <div class="row">
        @livewire('graficos.llamado.box-informacion03', ['subnomina' => $subnomina, 'posicionA' => $posicionA])
        @livewire('graficos.llamado.box-informacion01', ['estados' => $estados, 'periodoAnterior' => $periodoAnterior, 'cobro_id' => $cobro_id, 'periodoActual' => $periodoActual, 'nomina' => $nomina, 'campo1' => $campo1, 'funcion2' => $funcion2, 'funcion3' => $funcion3])        
        @livewire('graficos.llamado.box-informacion02', ['funcion1' => $funcion1, 'formato1' => $formato1, 'periodoFiltroCall' => $periodoFiltroCall, 'periodoAnterior' => $periodoAnterior,  'cobro_id' => $cobro_id, 'subnominaId' => $subnominaId])
    </div>

    <div class="row">
        @livewire('graficos.llamado.zona-grafico01', ['formato2' => $formato2, 'funcion1' => $funcion1, 'cobro_id' => $cobro_id, 'subnominaId' => $subnominaId, 'inicioMesLlamas' => $inicioMesLlamas])
    </div>
    
    <div class="row">
        @livewire('graficos.llamado.zona-grafico02', ['periodoBitacoraInicio' => $periodoBitacoraInicio, 'periodoBitacoraFin' => $periodoBitacoraFin, 'periodoActual' => $periodoActual, 'cobro_id' => $cobro_id])        
    </div>

    <div class="row">
        @livewire('graficos.llamado.zona-tabla01', ['periodoBitacoraInicio' => $periodoBitacoraInicio, 'periodoBitacoraFin' => $periodoBitacoraFin, 'periodoActual' => $periodoActual, 'cobro_id' => $cobro_id, 'subnominaId' => $subnominaId])   
    </div>

    <div class="row">        
        @livewire('graficos.llamado.zona-tabla02', ['cobro_id' => $cobro_id, 'subnominaId' => $subnominaId]) 
    </div>
</x-app-layout>