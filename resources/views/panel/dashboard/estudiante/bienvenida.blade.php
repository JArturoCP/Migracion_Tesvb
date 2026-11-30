{{--
    Encabezado del dashboard del ALUMNO: el encabezado común de los dashboards (panel/dashboard/encabezado →
    x-panel.hero-institucional) con sus datos: nombre, carrera, semestre registrado y periodo seleccionado ($estudiante).
--}}
@include('panel.dashboard.encabezado', [
    'tituloId' => 'estudiante-saludo',
    'nombreEncabezado' => $estudiante['nombre'] ?: null,
    'identidad' => $estudiante['carrera'] ?? 'Carrera no disponible',
    'meta' => [
        'Semestre registrado' => $estudiante['semestre'] ?: null,
        'Periodo seleccionado' => $estudiante['periodo'] ?? 'No disponible',
    ],
])
