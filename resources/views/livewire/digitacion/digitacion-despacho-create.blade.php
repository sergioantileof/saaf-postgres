<div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Crear Despacho
                    </div>
                </div>
                <div class="card-body">
                    <x-jet.msj-sesion />

                    <form wire:submit="crearDespacho">
                        <div class="row py-2">
                            <div class="col-sm-12 col-md-8 col-xl-8 my-2">
                                <label for="nomina_id" class="form-label">Nómina</label>
                                <select class="form-select @error('nominaId') is-invalid @enderror" id="nomina_id" wire:model="nominaId">
                                    <option value="">Elegir Nómina</option>
                                    @foreach ($nominas as $nomina)
                                        <option value="{{ $nomina->id }}">{{ ucwords($nomina->titulo) }}</option>
                                    @endforeach
                                </select>
                                @error('nominaId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-sm-12 col-md-4 col-xl-4 my-2">
                                <label for="cantidad_documentos" class="form-label">Cantidad Documentos</label>
                                <input class="form-control @error('cantidadDocumentos') is-invalid @enderror" type="number" min="1" step="1"
                                       id="cantidad_documentos" wire:model="cantidadDocumentos" placeholder="Ej: 120">
                                @error('cantidadDocumentos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="float-end my-2">
                            <button type="submit" class="btn btn-secondary-light mt-1" wire:loading.attr="disabled" wire:target="crearDespacho">
                                <span wire:loading.remove wire:target="crearDespacho">Crear Despacho</span>
                                <span wire:loading wire:target="crearDespacho">Generando…</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Historial: permite volver a descargar el PDF --}}
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Despachos generados</div>
                </div>
                <div class="card-body">
                    @if ($despachos === null)
                        <div class="alert alert-danger mb-0">No se pudo cargar el historial de despachos.</div>
                    @elseif ($despachos->isEmpty())
                        <p class="text-muted mb-0">Aún no hay despachos generados.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table text-nowrap table-hover">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Fecha</th>
                                        <th>Nómina</th>
                                        <th class="text-end">Documentos</th>
                                        <th>Código de barras</th>
                                        <th>Generado por</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($despachos as $despacho)
                                        <tr wire:key="despacho-{{ $despacho->id }}">
                                            <td>{{ $despacho->id }}</td>
                                            <td>{{ $despacho->created_at?->timezone(config('app.timezone'))->format('d-m-Y H:i') }}</td>
                                            <td>{{ ucwords($despacho->nomina->titulo ?? '—') }}</td>
                                            <td class="text-end">{{ number_format($despacho->cantidad_documentos, 0, ',', '.') }}</td>
                                            <td><code>{{ $despacho->codigo_barra ?? '—' }}</code></td>
                                            <td>{{ $despacho->user ? trim($despacho->user->name.' '.$despacho->user->lastname) : '—' }}</td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-primary-light"
                                                        wire:click="descargar({{ $despacho->id }})" wire:loading.attr="disabled" wire:target="descargar({{ $despacho->id }})">
                                                    <i class="ti ti-download"></i> PDF
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2">{{ $despachos->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@push('js')
<script>
    Livewire.on('alerta', function (msj) {
        Swal.fire('Mensaje', msj.titulo, msj.icono || 'info');
    });
</script>
@endpush
</div>
