{{--
    Selector de fechas (resources/js/fechas.js: flatpickr en español) solo en las páginas que lo usan:
    las etiquetas de Vite quedan en un <template> (no descargan nada) y se agregan al <head> cuando hay,
    o aparece después (modales, AJAX), un campo de fecha u hora.
--}}
@once
    <template id="tesvb-fechas-recursos">@vite('resources/js/fechas.js')</template>
    <script>
        (function () {
            var selector = 'input[type=date], input[type=time], input[type=datetime-local], input[data-flatpickr-date]';
            var observador = null;
            function cargar() {
                var plantilla = document.getElementById('tesvb-fechas-recursos');
                if (!plantilla) { return true; }
                if (!document.querySelector(selector)) { return false; }
                if (observador) { observador.disconnect(); }
                plantilla.parentNode.removeChild(plantilla);
                Array.prototype.forEach.call(plantilla.content.childNodes, function (nodo) {
                    if (nodo.nodeType !== 1) { return; }
                    var copia = document.createElement(nodo.tagName);
                    Array.prototype.forEach.call(nodo.attributes, function (a) { copia.setAttribute(a.name, a.value); });
                    copia.text = nodo.text || '';
                    document.head.appendChild(copia);
                });
                return true;
            }
            function iniciar() {
                if (cargar() || !window.MutationObserver) { return; }
                var espera = null;
                observador = new MutationObserver(function () {
                    clearTimeout(espera);
                    espera = setTimeout(cargar, 50);
                });
                observador.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['type', 'data-flatpickr-date'] });
            }
            if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', iniciar); } else { iniciar(); }
        })();
    </script>
@endonce
