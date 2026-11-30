{{--
    Encabezado del dashboard del DIRECTIVO: el encabezado común de los dashboards (panel/dashboard/encabezado →
    x-panel.hero-institucional) con los mismos datos que ya mostraba: su nombre (sesión) y el periodo seleccionado.
--}}
@include('panel.dashboard.encabezado', [
    'tituloId' => 'directivo-saludo',
    'identidad' => 'Dirección',
    'meta' => [
        'Periodo seleccionado' => Session::get('nombre_periodo') ?: 'No disponible',
    ],
])
