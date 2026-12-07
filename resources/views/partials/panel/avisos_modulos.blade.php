{{--
    Avisos de los módulos traídos de NuevosModulosTesvb (Planeaciones, Investigación):
      - muestra con TNotify lo que los controladores dejaron con App\Support\Toastr (sesión 'modulos_avisos')
        y los flash 'toast_success' / 'toast_error' de las vistas originales;
      - define window.toastr con la API de toastr.js (success/error/warning/info) sobre TNotify, para los
        scripts de las vistas que lo llamaban directamente.
    Requiere partials.panel.recursos_app (TNotify).
--}}
@php
    $avisosModulos = session('modulos_avisos', []);
    if (session()->has('toast_success')) {
        $avisosModulos[] = ['success', session('toast_success')];
    }
    if (session()->has('toast_error')) {
        $avisosModulos[] = ['error', session('toast_error')];
    }
    $avisosModulos = array_values(array_filter($avisosModulos, fn ($a) => trim((string) ($a[1] ?? '')) !== ''));
@endphp
@push('scripts')
    <script>
        (function () {
            function avisar(tipo, mensaje, titulo) {
                var texto = [titulo, mensaje].filter(Boolean).join(': ');
                if (window.TNotify && typeof window.TNotify[tipo] === 'function') {
                    window.TNotify[tipo](texto);
                }
            }
            if (!window.toastr || !window.toastr.__panel) {
                window.toastr = {
                    __panel: true,
                    options: {},
                    success: function (m, t) { avisar('success', m, t); },
                    error: function (m, t) { avisar('error', m, t); },
                    warning: function (m, t) { avisar('warning', m, t); },
                    info: function (m, t) { avisar('info', m, t); },
                    clear: function () {},
                    remove: function () {}
                };
            }
            var avisos = @json($avisosModulos);
            document.addEventListener('DOMContentLoaded', function () {
                avisos.forEach(function (a) { avisar(a[0], a[1]); });
            });
        })();
    </script>
@endpush
