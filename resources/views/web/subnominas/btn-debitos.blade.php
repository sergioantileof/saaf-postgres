<div class="inline-block">
    @can('nominas.subnominas.ver.debitos.detalle')
        <a class="btn btn-secondary m-1" href="{{ route('subnominas.debitos.detalle', $value) }}">Ver Detalle</a>
    @endcan
    @can('nominas.subnominas.ver.sin.envios')
        <button type="button" class="btn btn-secondary m-1" wire:click="verEnviosEmails('{{$row['rut']}}', '{{$row['contrato']}}')">Ver Envíos</button>
    @endcan
</div>
