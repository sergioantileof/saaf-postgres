<div>
    <div class="row">
        <div class="col-xl-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Socios</div>
                </div> 
                <div class="card-body">
                    <div class="card-text">
                        Busca tus clientes 
                    </div>
                </div>
                <div class="card-footer">
                    @can('recaudacion.app.menu.socios')
                        <a href="{{route('recaudacion.menu.socios')}}" class="btn btn-primary-light d-grid">Acceder</a>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Recaudar</div>
                </div> 
                <div class="card-body">
                    <div class="card-text">
                        Registra la recaudación
                    </div>
                </div>
                <div class="card-footer">
                    @can('recaudacion.app.menu.recaudar')
                        <a href="{{route('recaudacion.menu.recaudar')}}" class="btn btn-secondary-light d-grid">Acceder</a>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Seguimiento</div>
                </div> 
                <div class="card-body">
                    <div class="card-text">
                        Revisa la información del proceso de recaudación
                    </div>
                </div>
                <div class="card-footer">
                    @can('recaudacion.app.menu.seguimiento')
                        <a href="{{route('recaudacion.menu.seguimiento')}}" class="btn btn-success-light d-grid">Acceder</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
