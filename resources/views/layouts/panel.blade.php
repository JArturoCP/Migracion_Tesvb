{{--
    Layout del nuevo diseño (TailAdmin + Tailwind v4) para /inicio y para las pantallas migradas.
    Ofrece las mismas secciones que layouts/app.blade.php (title y content), más:
      @push('cabeza')   librerías que la pantalla necesita ANTES de su contenido (jQuery, Vue de Tutorías,
                        DataTables, FullCalendar, Highcharts…), en el mismo orden en que las cargaba su layout;
      @push('scripts')  scripts al final del <body>;
      @section('sin_pie') para no mostrar el pie institucional (lo usa /inicio);
    Modo oscuro en todas las pantallas (botón del header, localStorage.darkMode; partials/panel/modo_oscuro).
    @section('modo_oscuro') ya no es necesaria (se conserva sin efecto en /inicio e /ingles).
    No carga Bootstrap. Después de las librerías va el puente (partials/panel/puente): modales, pestañas y
    colapsables con data-toggle / data-dismiss y $('#id').modal('show'|'hide') sin Bootstrap.
    El contenido usa la base .tw-modulo (resources/css/panel/modulo.css) y los componentes x-panel.*.
    Estructura igual a la del marco de los módulos (layouts/marco.blade.php): scroll de la página completa,
    sidebar sticky y header sticky. Clases de Tailwind con prefijo tw: (resources/css/marco.css).
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @empty($vistaPreviaDashboard)
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endempty
    <title>@yield('title') · TESVB</title>
    @include('partials.favicon')

    @include('partials.panel.modo_oscuro')

    @stack('cabeza')
    @include('partials.panel.puente')

    @include('layouts.tipografia')
    @vite(['resources/css/marco.css', 'resources/js/panel.js'])
@include('partials.panel.fechas')
    @include('partials.panel.tema_estudiantil')
    @stack('styles')
</head>
<body
    x-data="{ page: 'inicio', loaded: true, darkMode: false, stickyMenu: false, sidebarToggle: false, scrollTop: false }"
    x-init="(() => {
        try { darkMode = JSON.parse(localStorage.getItem('darkMode')) ?? false; } catch (e) { darkMode = false; }
        $watch('darkMode', value => { try { localStorage.setItem('darkMode', JSON.stringify(value)); } catch (e) {} });
    })()"
    class="tw-modulo tw:bg-gray-50 @yield('body_class')"
    :class="{ 'dark tw:bg-gray-900': darkMode === true }"
>
    <div class="tw:flex tw:min-h-screen" data-panel-marco>
        @include('partials.panel.sidebar')

        <div class="tw:relative tw:flex tw:min-w-0 tw:flex-1 tw:flex-col tw:overflow-x-clip" data-panel-area>
            <main id="main-content">
                @include('partials.panel.header')

                <div class="tw:mx-auto tw:max-w-(--tw-breakpoint-2xl) tw:p-4 tw:pb-20 tw:md:p-6 tw:md:pb-6" data-panel-contenido data-tema-estudiantil="tailadmin">
                    @yield('content')
                </div>
            </main>

            @unless (View::hasSection('sin_pie'))
                @include('partials.panel.pie')
            @endunless
        </div>
    </div>

    {{-- Modal de cambio de periodo: misma condición que layouts/app.blade.php (@section part_modal_periodos). --}}
    @if (empty($vistaPreviaDashboard) && !Auth::guest())
        @include('partials.panel.periodos')
    @endif

    @stack('scripts')
    @yield('scripts')
    {{-- Tablas: si la pantalla tiene tablas y no cargó DataTables (recursos_app con datatables), después de la
         carga se traen jQuery (si falta), DataTables y public/js/tesvb-datatables.js, que las convierte. --}}
    <script>
        (function () {
            var hecho = false;
            function cargarTablas() {
                if (hecho) { return; }
                hecho = true;
                if (window.TesvbDataTables || !document.querySelector('[data-panel-contenido] table')) { return; }
                var pendientes = [];
                if (!window.jQuery) { pendientes.push('/js/jquery.min.js'); }
                if (!(window.jQuery && jQuery.fn.dataTable)) { pendientes.push(@json(asset('vendor/datatables/1.13.6/jquery.dataTables.min.js')), '/js/accent-neutralise.js'); }
                pendientes.push(@json(asset('js/tesvb-datatables.js') . '?v=' . filemtime(public_path('js/tesvb-datatables.js'))));
                (function siguiente() {
                    var src = pendientes.shift();
                    if (!src) { return; }
                    var s = document.createElement('script');
                    s.src = src;
                    s.onload = siguiente;
                    document.head.appendChild(s);
                })();
            }
            // Después de la carga; si algún recurso nunca termina, 2 s después de DOMContentLoaded.
            window.addEventListener('load', cargarTablas);
            document.addEventListener('DOMContentLoaded', function () { setTimeout(cargarTablas, 2000); });
        })();
    </script>
</body>
</html>
