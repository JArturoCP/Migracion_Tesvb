{{--
    Encabezado del dashboard del DOCENTE: el encabezado común del personal
    (panel/dashboard/encabezado → x-panel.hero-institucional, el mismo de los demás dashboards) con los datos del docente.
    $encabezadoPerfil: ['cargo', 'unidad', 'departamento'] de App\Services\Panel\EncabezadoPersonal (vía PanelInicioComposer).
--}}
@include('panel.dashboard.encabezado', [
    'tituloId' => 'docente-saludo',
    'identidad' => ($encabezadoPerfil['departamento'] ?? null) ?: 'Docente',
    'meta' => [
        'Cargo' => $encabezadoPerfil['cargo'] ?? null,
        'Unidad administrativa' => $encabezadoPerfil['unidad'] ?? null,
        'Periodo seleccionado' => Session::get('nombre_periodo') ?: 'No disponible',
    ],
])
