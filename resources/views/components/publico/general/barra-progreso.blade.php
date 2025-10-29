@props(['titulo', 'porcentaje'])
<div class="row py-2">
    <div class="mx-auto col-xl-3 text-center">
        <span class="text-primary my-1" style="font-size: 12px;">Proceso de Contratación</span>
        <div class="progress progress-lg mb-5 custom-progress-3 progress-animate" role="progressbar" aria-valuenow="{{$porcentaje}}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-secondary" style="width: {{$porcentaje}}%">
                <div class="progress-bar-value secondary">{{$porcentaje}}%</div>
            </div>
        </div>    
    </div>
</div>