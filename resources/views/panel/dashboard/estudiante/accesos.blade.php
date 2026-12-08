<section aria-labelledby="estudiante-accesos" data-panel-bloque="accesos">
    <h2 id="estudiante-accesos" class="td-heading">Accesos rápidos</h2>
    <ul class="td-access-grid" role="list">
        @foreach($estudiante['accesos'] as $acceso)
            <li>
                @if($acceso['url'])
                    <a href="{{ $acceso['url'] }}" class="td-access" data-panel-acceso>
                        @include('panel.dashboard.estudiante.acceso', ['detalle' => $acceso['detalle']])
                    </a>
                @else
                    <div class="td-access td-access--unavailable">
                        @include('panel.dashboard.estudiante.acceso', ['detalle' => 'Acceso no disponible'])
                    </div>
                @endif
            </li>
        @endforeach
    </ul>
</section>
