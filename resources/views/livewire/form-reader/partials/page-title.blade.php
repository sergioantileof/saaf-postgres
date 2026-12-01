{{-- Título de página + migas de pan, con el mismo formato de la plataforma ("Digitación » Detalle"). --}}
<div class="d-flex align-items-center justify-content-between mb-3" style="padding-top:.25rem">
    <h4 class="mb-0" style="font-size:1rem;font-weight:600;color:#495057">{{ $titulo }}</h4>
    <div style="font-size:.8125rem">
        <a href="{{ route('form-reader.index') }}" style="color:var(--fr-primary);text-decoration:none">Digitación</a>
        @foreach ($migas ?? [] as $miga)
            <span class="mx-1" style="color:#adb5bd">»</span>
            <span style="color:#495057;font-weight:500">{{ $miga }}</span>
        @endforeach
    </div>
</div>
