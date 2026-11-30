{{--
    Encabezado de los dashboards (/inicio y /ingles): el encabezado institucional (x-panel.hero-institucional), con los
    colores del logo del TESVB y el logo original en claro / -oscuro en oscuro. Es el MISMO para los 13 dashboards:
    el personal (panel/dashboard/{consultas,finanzas,titulacion,residencia,computo,rh,escolar,desarrollo,jefe_division,
    docente,directivo}/encabezado), el alumno (panel/dashboard/estudiante/bienvenida) y el profesor de inglés
    (ingles/inicio_ingles/inicio_ingles); cada uno solo le pasa sus datos.

    $tituloId: id del <h1>; $identidad: nombre del rol, área o carrera (bajo el nombre); $meta: [etiqueta => valor]
    (null no se muestra); $nombreEncabezado (opcional): por omisión, el nombre de la sesión (gnral_personales.nombre).
--}}
<div class="tw:col-span-12" data-panel-hero data-panel-bienvenida>
    <x-panel.hero-institucional
        :titulo-id="$tituloId"
        :nombre="$nombreEncabezado ?? Session::get('nombre')"
        :identidad="$identidad"
        :meta="$meta"
        :logo="is_file(public_path('img/TESVB.png')) ? asset('img/TESVB.png') : null"
        :logo-oscuro="is_file(public_path('img/TESVB-oscuro.png')) ? asset('img/TESVB-oscuro.png') : null" />
</div>
