{{--
    Sugerencias para la descripción de una actividad (antes js/autocomplete.js, que dependía de Bootstrap 5).
    Se incluye junto a cada campo que lo usa; la función se carga una sola vez:
    @include('investigacion.actividades.autocompletar', ['campo' => 'autocomplete'.$mes['codigo'], 'sugerencias' => $actividades_lista])
--}}
@once
    @push('scripts')
        <script type="text/javascript">
            window.autocompletarActividad = function (campo, datos) {
                if (!campo || campo.dataset.autocompletar) { return; }
                campo.dataset.autocompletar = '1';
                campo.setAttribute('autocomplete', 'off');
                campo.parentNode.classList.add('tw:relative');
                var lista = document.createElement('div');
                lista.className = 'tw:absolute tw:z-50 tw:mt-1 tw:max-h-60 tw:overflow-auto tw:rounded-lg tw:border tw:border-gray-200 tw:bg-white tw:py-1 tw:shadow-theme-lg tw:dark:border-gray-800 tw:dark:bg-gray-900';
                lista.setAttribute('role', 'listbox');
                lista.hidden = true;
                campo.insertAdjacentElement('afterend', lista);
                function cerrar() { lista.hidden = true; lista.innerHTML = ''; }
                campo.addEventListener('input', function () {
                    var q = campo.value.trim().toLowerCase();
                    cerrar();
                    if (q.length < 2) { return; }
                    datos.filter(function (d) { return d.toLowerCase().indexOf(q) > -1 && d.toLowerCase() !== q; }).slice(0, 5).forEach(function (d) {
                        var op = document.createElement('button');
                        op.type = 'button';
                        op.setAttribute('role', 'option');
                        op.className = 'tw:block tw:w-full tw:px-3 tw:py-2 tw:text-left tw:text-sm tw:text-gray-700 tw:hover:bg-gray-50 tw:dark:text-gray-300 tw:dark:hover:bg-white/5';
                        op.textContent = d;
                        op.addEventListener('mousedown', function (e) { e.preventDefault(); campo.value = d; cerrar(); campo.focus(); });
                        lista.appendChild(op);
                    });
                    lista.style.left = campo.offsetLeft + 'px';
                    lista.style.top = (campo.offsetTop + campo.offsetHeight) + 'px';
                    lista.style.width = campo.offsetWidth + 'px';
                    lista.hidden = !lista.children.length;
                });
                campo.addEventListener('keydown', function (e) { if (e.key === 'Escape') { cerrar(); } });
                campo.addEventListener('blur', cerrar);
            };
        </script>
    @endpush
@endonce
@push('scripts')
    <script type="text/javascript">
        window.autocompletarActividad(document.getElementById(@json($campo)), @json(collect($sugerencias ?? [])->pluck('descripcion')->filter()->unique()->values()));
    </script>
@endpush
