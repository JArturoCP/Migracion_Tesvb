{{--
    Encabezado del dashboard de RESIDENCIAS PROFESIONALES: el encabezado común del personal
    (panel/dashboard/encabezado → x-panel.hero-institucional, el mismo del alumno, consultas, finanzas y titulación) con los
    datos de este rol.
    $encabezadoPerfil: ['cargo', 'unidad', 'departamento'] de App\Services\Panel\EncabezadoPersonal (vía PanelInicioComposer).
--}}
@include('panel.dashboard.encabezado', [
    'tituloId' => 'residencia-saludo',
    'identidad' => ($encabezadoPerfil['departamento'] ?? null) ?: 'Residencias Profesionales',
    'meta' => [
        'Cargo' => $encabezadoPerfil['cargo'] ?? null,
        'Unidad administrativa' => $encabezadoPerfil['unidad'] ?? null,
        'Periodo seleccionado' => Session::get('nombre_periodo') ?: 'No disponible',
    ],
])
