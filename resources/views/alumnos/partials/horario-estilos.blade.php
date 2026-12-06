@push('styles')
<style>
    .horario-pantalla {
        --horario-tarjeta: var(--tw-color-white);
        --horario-fondo: var(--tw-color-white);
        --horario-superficie: var(--tw-color-gray-50);
        --horario-ocupado: var(--tw-color-gray-100);
        --horario-borde: var(--tw-color-gray-200);
        --horario-cuadricula: var(--tw-color-gray-300);
        --horario-texto: var(--tw-color-gray-700);
        --horario-titulo: var(--tw-color-gray-900);
        --horario-secundario: var(--tw-color-gray-600);
        --horario-foco: var(--tema-visual-focus, var(--tw-color-brand-500));
        --horario-acento: var(--tema-visual-link, var(--tw-color-brand-500));
        --horario-alerta: var(--tw-color-amber-800);
        --horario-alerta-fondo: var(--tw-color-amber-50);
        --horario-alerta-borde: var(--tw-color-amber-200);
        --horario-info: var(--tw-color-sky-800);
        --horario-info-fondo: var(--tw-color-sky-50);
        --horario-info-borde: var(--tw-color-sky-200);
        color: var(--horario-texto);
        color-scheme: light;
    }

    :where(.dark) .horario-pantalla {
        --horario-tarjeta: rgb(255 255 255 / 0.03);
        --horario-fondo: var(--tw-color-gray-900);
        --horario-superficie: var(--tw-color-gray-800);
        --horario-ocupado: rgb(255 255 255 / 0.05);
        --horario-borde: var(--tw-color-gray-800);
        --horario-cuadricula: var(--tw-color-gray-700);
        --horario-texto: var(--tw-color-gray-200);
        --horario-titulo: var(--tw-color-gray-100);
        --horario-secundario: var(--tw-color-gray-300);
        --horario-foco: var(--tema-visual-focus, var(--tw-color-brand-300));
        --horario-acento: var(--tema-visual-link, var(--tw-color-brand-300));
        --horario-alerta: var(--tw-color-amber-200);
        --horario-alerta-fondo: color-mix(in srgb, var(--tw-color-amber-500) 15%, var(--horario-fondo));
        --horario-alerta-borde: color-mix(in srgb, var(--tw-color-amber-500) 40%, var(--horario-fondo));
        --horario-info: var(--tw-color-sky-200);
        --horario-info-fondo: color-mix(in srgb, var(--tw-color-sky-500) 10%, var(--horario-fondo));
        --horario-info-borde: color-mix(in srgb, var(--tw-color-sky-500) 40%, var(--horario-fondo));
        color-scheme: dark;
    }

    .horario-pantalla .horario-contenedor {
        background-color: var(--horario-tarjeta);
        border-color: var(--horario-borde);
    }

    .horario-pantalla .horario-titulo {
        background-color: var(--horario-superficie);
        border-color: var(--horario-borde);
    }

    .horario-pantalla :is(h1, h2) { color: var(--horario-titulo); }
    .horario-pantalla .horario-mensaje {
        color: var(--horario-info);
        background-color: var(--horario-info-fondo);
        border-color: var(--horario-info-borde);
    }
    .horario-pantalla .horario-mensaje-aviso {
        color: var(--horario-alerta);
        background-color: var(--horario-alerta-fondo);
        border-color: var(--horario-alerta-borde);
    }

    .horario-documento {
        background-color: var(--horario-fondo);
        margin-top: 24px;
    }
    .horario-documento .horario-encabezado { text-align: center; margin-bottom: 18px; }
    .horario-documento .horario-logo { display: inline-block; width: 170px; height: auto; }
    .horario-documento .horario-logo-oscuro,
    .dark .horario-documento .horario-logo-claro { display: none; }
    .dark .horario-documento .horario-logo-oscuro { display: inline-block; }
    .horario-documento h2 { font-size: 17px; font-weight: bold; margin: 12px 0 8px; line-height: 1.4; }
    .horario-documento .horario-grupo { font-size: 12px; font-weight: bold; }
    .horario-documento .horario-vigencia { text-align: right; font-size: 12px; margin-bottom: 8px; }
    .horario-documento .horario-scroll { overflow-x: auto; }
    .horario-documento table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 0; }
    .horario-documento .horario-tabla { min-width: 960px; }
    .horario-documento :is(th, td) {
        border: 1px solid var(--horario-cuadricula);
        padding: 7px 6px;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: break-word;
        vertical-align: middle;
    }
    .horario-documento th {
        background-color: var(--horario-superficie);
        color: var(--horario-titulo);
        font-weight: normal;
        text-align: center;
    }
    .horario-documento .horario-hora { width: 100px; text-align: center; white-space: nowrap; }
    .horario-documento .horario-total { width: 58px; text-align: center; }
    .horario-documento .horario-tabla td.horario-total,
    .horario-documento .horario-ocupado { background-color: var(--horario-ocupado); }
    .horario-documento .horario-clase + .horario-clase {
        border-top: 1px dashed var(--horario-cuadricula);
        margin-top: 6px;
        padding-top: 6px;
    }
    .horario-documento .horario-conflicto { background-color: var(--horario-alerta-fondo); }
    .horario-documento .horario-aviso { color: var(--horario-alerta); font-size: 10px; display: block; margin-top: 3px; }
    .horario-documento .horario-docentes { max-width: 900px; margin: 24px auto 0; }
    .horario-documento .horario-docentes caption { text-align: left; padding: 0 0 8px; font-size: 13px; }
    .horario-documento .horario-nota { color: var(--horario-secundario); font-size: 12px; margin: 10px 0 0; }

    .horario-pantalla .horario-documento .dataTables_wrapper { color: var(--horario-texto); }
    .horario-pantalla .horario-documento :is(.dataTables_info, .dataTables_length label, .dataTables_filter label, table.dataTable td.dataTables_empty) {
        color: var(--horario-secundario);
    }
    .horario-pantalla .horario-documento :is(.dataTables_length select, .dataTables_filter input) {
        background-color: var(--horario-fondo);
        border-color: var(--horario-cuadricula);
        color: var(--horario-texto);
    }
    .horario-pantalla .horario-documento .dataTables_filter input::placeholder {
        color: var(--horario-secundario);
        opacity: 1;
    }
    .horario-pantalla .horario-documento .dataTables_paginate .paginate_button:not(.current) {
        background-color: var(--horario-superficie);
        border-color: var(--horario-cuadricula);
        color: var(--horario-texto);
    }
    .horario-pantalla .horario-documento .dataTables_paginate .paginate_button.current {
        background-color: var(--tw-color-brand-500);
        color: var(--tw-color-white);
    }
    .horario-pantalla .horario-documento .dataTables_paginate .paginate_button:not(.disabled, .current):hover,
    .horario-pantalla .horario-documento table.dataTable thead th:is(.sorting, .sorting_asc, .sorting_desc):hover {
        background-color: var(--tema-visual-soft, var(--horario-ocupado));
        color: var(--horario-acento);
    }
    .horario-pantalla .horario-documento .dataTables_paginate .paginate_button.disabled {
        background-color: var(--horario-fondo);
        color: var(--horario-secundario);
        opacity: 1;
    }
    .horario-pantalla .horario-documento table.dataTable thead th.sorting::after { color: var(--horario-secundario); }
    .horario-pantalla .horario-documento table.dataTable thead th:is(.sorting_asc, .sorting_desc)::after { color: var(--horario-acento); }
    .horario-pantalla .horario-documento table.dataTable thead th.horario-total { padding-inline: 5px 17px; }
    .horario-pantalla .horario-documento table.dataTable thead th.horario-total::after { right: 5px; }
    .horario-pantalla .horario-documento :is(.horario-scroll, .paginate_button, input, select, th[tabindex]):focus-visible {
        outline: 2px solid var(--horario-foco);
        outline-offset: -2px;
    }

    @media (max-width: 640px) {
        .horario-pantalla .horario-documento :is(.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate) {
            float: none;
            padding-inline: 4px;
            text-align: left;
        }
        .horario-pantalla .horario-documento .dataTables_filter label { display: flex; white-space: normal; }
        .horario-pantalla .horario-documento .dataTables_filter input { flex: 1; min-width: 0; }
    }

    @media print {
        .horario-pantalla,
        :where(.dark) .horario-pantalla {
            --horario-tarjeta: #fff;
            --horario-fondo: #fff;
            --horario-superficie: #f5f5f5;
            --horario-ocupado: #fff;
            --horario-borde: #555;
            --horario-cuadricula: #555;
            --horario-texto: #222;
            --horario-titulo: #222;
            --horario-secundario: #555;
            --horario-acento: var(--horario-secundario);
            --horario-alerta: #795000;
            --horario-alerta-fondo: #fff3cd;
            --horario-info: #222;
            --horario-info-fondo: #fff;
            color-scheme: light;
        }
        .horario-pantalla .horario-documento .horario-logo-claro { display: inline-block; }
        .horario-pantalla .horario-documento .horario-logo-oscuro { display: none; }
        .horario-pantalla .horario-documento .dataTables_paginate .paginate_button.current {
            background-color: var(--horario-superficie);
            color: var(--horario-texto);
        }
    }
</style>
@endpush
