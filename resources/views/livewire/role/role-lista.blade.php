<div>
    <select class="form-select" id="rol_id" name="rol_id" wire:model.live="rol_id">
        <option value="">Elegir rol...</option>
        @foreach ($roles as $rol)
        <option value="{{$rol->id}}">{{ucwords($rol->name)}}</option>            
        @endforeach
    </select>
</div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush