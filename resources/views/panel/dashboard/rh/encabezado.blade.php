{{--
    Encabezado del dashboard de RECURSOS HUMANOS: el encabezado común del personal
    (panel/dashboard/encabezado → x-panel.hero-institucional, el mismo del alumno, consultas, finanzas, titulación,
    residencia y cómputo) con los datos de este rol.
    $encabezadoPerfil: ['cargo', 'unidad', 'departamento'] de App\Services\Panel\EncabezadoPersonal (vía PanelInicioComposer).
--}}
@include('panel.dashboard.encabezado', [
    'tituloId' => 'rh-saludo',
    'identidad' => ($encabezadoPerfil['departamento'] ?? null) ?: 'Recursos Humanos',
    'meta' => [
        'Cargo' => $encabezadoPerfil['cargo'] ?? null,
        'Unidad administrativa' => $encabezadoPerfil['unidad'] ?? null,
        'Periodo seleccionado' => Session::get('nombre_periodo') ?: 'No disponible',
    ],
])
