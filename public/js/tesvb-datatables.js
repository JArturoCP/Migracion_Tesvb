/*
 * TESVB DataTables: configuración común de todas las tablas del sistema.
 * Cargar después de jquery.dataTables(.min).js. Funciona con DataTables 1.10 y 1.13.
 *
 * - Textos en español (cada tabla puede sobrescribir solo los que necesite con su propio `language`).
 * - Menú de registros por página con opción "Todos".
 * - Las tablas anchas se desplazan horizontalmente dentro de su contenedor en lugar de desbordar la página.
 * - Las tablas comunes (table.table que no son DataTables) se colocan dentro de .table-responsive,
 *   también las que llegan después por AJAX.
 * - Panel (layouts/panel): las tablas que la pantalla no convirtió se vuelven DataTables solas
 *   (TesvbDataTables.auto). Ver "Inicialización automática" abajo.
 */
(function ($) {
    'use strict';

    if (!$ || !$.fn) { return; }

    /* ---------- Tablas comunes: scroll horizontal propio ---------- */
    function esDataTable(tabla) {
        return !!($.fn.dataTable && $.fn.dataTable.isDataTable && $.fn.dataTable.isDataTable(tabla));
    }

    function envolverTablas(raiz) {
        $(raiz || document).find('table.table').each(function () {
            var $t = $(this);
            if (esDataTable(this) || $t.closest('.table-responsive, .dataTables_wrapper, .tesvb-dt-scroll, .tesvb-tabla-scroll').length) { return; }
            $t.wrap('<div class="table-responsive tesvb-envuelta"></div>');
        });
    }

    // Después de los $(document).ready de las vistas, para no envolver tablas que se volverán DataTables.
    $(window).on('load', function () {
        envolverTablas(document);
        if (window.MutationObserver) {
            var pendiente = null;
            new MutationObserver(function () {
                clearTimeout(pendiente);
                pendiente = setTimeout(function () { envolverTablas(document); }, 300);
            }).observe(document.body, { childList: true, subtree: true });
        }
    });

    if (!$.fn.dataTable) { return; }

    var ESPANOL = {
        decimal: '',
        emptyTable: 'No hay datos disponibles en la tabla',
        info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
        infoEmpty: 'Mostrando 0 a 0 de 0 registros',
        infoFiltered: '(filtrado de _MAX_ registros en total)',
        infoPostFix: '',
        thousands: ',',
        lengthMenu: 'Mostrar _MENU_ registros',
        loadingRecords: 'Cargando...',
        processing: 'Procesando...',
        search: 'Buscar:',
        searchPlaceholder: 'Escribe para filtrar',
        zeroRecords: 'No se encontraron registros que coincidan con la búsqueda',
        paginate: {
            first: 'Primero',
            last: 'Último',
            next: 'Siguiente',
            previous: 'Anterior'
        },
        aria: {
            sortAscending: ': activar para ordenar la columna de forma ascendente',
            sortDescending: ': activar para ordenar la columna de forma descendente'
        }
    };

    $.extend(true, $.fn.dataTable.defaults, {
        language: ESPANOL,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Todos']]
    });

    // Al terminar de inicializar cada tabla: estilo común y desplazamiento horizontal propio.
    $(document).on('init.dt', function (e, settings) {
        if (!settings || !settings.nTable || e.namespace !== 'dt') { return; }
        var $tabla = $(settings.nTable);
        // Si la tabla ya estaba envuelta como tabla común, los controles de DataTables no deben desplazarse con ella.
        var $envoltura = $(settings.nTableWrapper).parent('.table-responsive.tesvb-envuelta');
        if ($envoltura.length) { $(settings.nTableWrapper).unwrap(); }
        $(settings.nTableWrapper).addClass('tesvb-dt');
        $tabla.addClass('tesvb-dt-tabla');
        var usaScrollPropio = settings.oScroll && (settings.oScroll.sX || settings.oScroll.sY);
        if (!usaScrollPropio && !$tabla.parent().hasClass('tesvb-dt-scroll')) {
            $tabla.wrap('<div class="tesvb-dt-scroll"></div>');
        }
    });
    /* ---------- Inicialización automática (panel) ----------
     * Después de los scripts de la pantalla, cada tabla del contenido que no es DataTable se convierte.
     *   - Encabezado: un <thead> de una o varias filas (con colspan/rowspan, si cada columna tiene una
     *     celda propia). Sin <thead>, las primeras filas del <tbody> solo de <th> pasan a un <thead>.
     *   - Hasta dos filas finales combinadas que ocupan todo el ancho (TOTALES…) pasan a un <tfoot>, y las
     *     filas de resumen solo de <th> al inicio del <tbody> pasan al <thead>.
     *   - Una fila única con una celda combinada ("No hay registros") se quita y su texto queda como
     *     mensaje de tabla vacía.
     *   - Con campos de formulario solo se ordena: sin páginas ni buscador, para que todos los campos
     *     sigan en el DOM y se envíen.
     *   - Hasta 10 filas: solo ordenar. Se conserva el orden del servidor (order: []) y las columnas de
     *     acciones o sin título no se ordenan.
     * No se convierten (no lo resisten sin cambiar su comportamiento):
     *   - data-sin-datatable en la tabla o en un contenedor (exclusión manual), tablas anidadas;
     *   - dentro de una app de Vue (la pantalla las inicializa; ver "Tablas que pinta Vue");
     *   - filas con colspan/rowspan o con distinto número de celdas (formatos de reporte);
     *   - sin filas (las llena un script) o si un script cambia sus filas a mano (html, append, remove…).
     * Si después la pantalla llama a .DataTable({...}) sobre una tabla convertida aquí, se destruye la
     * automática y se usa la de la pantalla. */
    var ACCIONES = /^(acci[oó]n(es)?|opci[oó]n(es)?|editar|eliminar|borrar|modificar|ver|detalles?|operaciones|herramientas)$/i;
    var CAMPOS = 'input:not([type=hidden]), select, textarea, input[type=hidden][name]';

    var original = $.fn.dataTable;
    $.fn.dataTable = function (opciones) {
        if (opciones && typeof opciones === 'object' && !$.isEmptyObject(opciones)) {
            this.each(function () {
                if (this.hasAttribute('data-tesvb-auto') && original.isDataTable(this)) {
                    new original.Api(this).destroy();
                    this.removeAttribute('data-tesvb-auto');
                }
            });
        }
        return original.apply(this, arguments);
    };
    $.extend($.fn.dataTable, original);

    function textoScripts() {
        var texto = '';
        $('script:not([src])').each(function () { texto += this.text + '\n'; });
        return texto;
    }

    // ¿Un script de la página cambia las filas de esta tabla a mano? (escuchar clics con .on(...) no cuenta)
    var MANIPULA = /\.(html|append|prepend|empty|remove|replaceWith|load)\s*\(|innerHTML|insertRow|deleteRow|\.rows\b|tbody|\btr\b/;
    function mencionado(id, scripts) {
        if (!id) { return false; }
        var marcas = ['#' + id + "'", '#' + id + '"', '#' + id + ' ', "'" + id + "'", '"' + id + '"'];
        for (var m = 0; m < marcas.length; m++) {
            for (var i = scripts.indexOf(marcas[m]); i !== -1; i = scripts.indexOf(marcas[m], i + 1)) {
                var resto = scripts.slice(i, i + 240), fin = resto.indexOf(';');
                if (MANIPULA.test(fin === -1 ? resto : resto.slice(0, fin))) { return true; }
            }
        }
        return false;
    }

    function enVue(nodo) {
        for (var n = nodo; n && n !== document.body; n = n.parentNode) {
            if (n.__vue__ || n.__vue_app__ || (n.hasAttribute && n.hasAttribute('x-ignore'))) { return true; }
        }
        return false;
    }

    function celdas(fila) {
        return $(fila).children('th, td');
    }

    function span(celda, atributo) {
        return Math.max(1, +celda.getAttribute(atributo) || 1);
    }

    // Número de columnas del encabezado si cada columna tiene una celda propia (colspan 1); si no, 0.
    function columnasEncabezado(filas) {
        var ocupadas = [], propias = [], total = 0;
        $(filas).each(function (f) {
            ocupadas[f] = ocupadas[f] || [];
            var c = 0;
            celdas(this).each(function () {
                while (ocupadas[f][c]) { c++; }
                var ancho = span(this, 'colspan'), alto = span(this, 'rowspan');
                for (var r = f; r < f + alto; r++) {
                    ocupadas[r] = ocupadas[r] || [];
                    for (var k = c; k < c + ancho; k++) { ocupadas[r][k] = true; }
                }
                if (ancho === 1) { propias[c] = true; }
                c += ancho;
            });
            total = Math.max(total, ocupadas[f].length);
        });
        for (var i = 0; i < total; i++) { if (!propias[i]) { return 0; } }
        return total;
    }

    // Por qué no se convirtió una tabla (diagnóstico en consola: TesvbDataTables.motivo(tabla)).
    var motivos = window.WeakMap ? new WeakMap() : null;
    function no(tabla, motivo) {
        if (motivos) { motivos.set(tabla, motivo); }
        return null;
    }

    // Devuelve las opciones para la tabla, o null si no se puede convertir. Solo cambia el DOM si se convierte.
    // modoVue: tabla que pinta Vue; no se revisan los scripts ni se mueve o quita ninguna fila.
    function preparar(tabla, scripts, modoVue) {
        var $t = $(tabla);
        if (original.isDataTable(tabla) || $t.closest('[data-sin-datatable], .dataTables_wrapper').length) { return no(tabla, 'excluida o ya es DataTable'); }
        if ($t.parents('table').length || $t.find('table').length) { return no(tabla, 'anidada'); }
        if (!modoVue && enVue(tabla)) { return no(tabla, 'vue'); }
        var $thead = $t.children('thead'), $tbody = $t.children('tbody'), $promover = null;
        if ($tbody.length !== 1 || $thead.length > 1) { return no(tabla, 'tbody/thead'); }
        if (!modoVue && (mencionado(tabla.id, scripts) || mencionado($tbody.attr('id'), scripts))) { return no(tabla, 'script cambia sus filas'); }
        if (!$thead.length) {
            // Encabezado escrito dentro del <tbody>: las primeras filas solo de <th> (las demás con algún <td>).
            if (modoVue) { return no(tabla, 'sin encabezado'); }
            var $todas = $tbody.children('tr'), inicio = 0;
            while (inicio < $todas.length && !$todas.eq(inicio).children('td').length) { inicio++; }
            var conDatos = true;
            $todas.slice(inicio).each(function () { if (!$(this).children('td').length) { conDatos = false; return false; } });
            if (!inicio || inicio > 3 || !conDatos) { return no(tabla, 'sin encabezado'); }
            $promover = $todas.slice(0, inicio);
        }
        var $cabecera = $promover || $thead.children('tr');
        var columnas = columnasEncabezado($cabecera);
        // Filas de resumen al inicio del <tbody> (solo <th>, todo el ancho, p. ej. "Total autorizado"):
        // se quedan arriba como parte del encabezado y no se ordenan con los datos.
        var $resumen = $();
        if (!modoVue && !$promover && columnas) {
            var $inicio = $tbody.children('tr');
            for (var r = 0; r < Math.min(3, $inicio.length - 1); r++) {
                if ($inicio.eq(r).children('td').length || ancho($inicio[r]) !== columnas) { break; }
                $resumen = $resumen.add($inicio[r]);
            }
        }
        var $filas = $tbody.children('tr').not($promover || []).not($resumen);
        if (!columnas || !$filas.length) { return no(tabla, columnas ? 'sin filas' : 'encabezado sin celda por columna'); }

        function normal(fila) {
            var $c = celdas(fila);
            return $c.length === columnas && !$c.filter(function () { return span(this, 'colspan') > 1 || span(this, 'rowspan') > 1; }).length;
        }
        function ancho(fila) {
            var total = 0, combinaFilas = false;
            celdas(fila).each(function () { total += span(this, 'colspan'); if (span(this, 'rowspan') > 1) { combinaFilas = true; } });
            return combinaFilas ? -1 : total;
        }

        var vacio = null, $pie = $();
        if ($filas.length === 1 && celdas($filas).length === 1 && columnas > 1) {
            if (modoVue) { return no(tabla, 'sin filas'); }
            vacio = $.trim($filas.text());
        } else {
            // Filas finales combinadas (TOTALES…) que ocupan todo el ancho: pasan a un <tfoot>.
            var fin = $filas.length;
            if (!modoVue && !$t.children('tfoot').length) {
                while (fin > 0 && $filas.length - fin < 2 && !normal($filas[fin - 1]) && ancho($filas[fin - 1]) === columnas) { fin--; }
            }
            if (!fin) { return no(tabla, 'filas con colspan/rowspan o celdas de menos'); }
            $pie = $filas.slice(fin);
            $filas = $filas.slice(0, fin);
            var bien = true;
            $filas.each(function () { if (!normal(this)) { bien = false; return false; } });
            if (!bien) { return no(tabla, 'filas con colspan/rowspan o celdas de menos'); }
        }

        // Columnas sin ordenar: la última fila del encabezado con una celda por columna o, si no, ninguna.
        var sinOrden = [], $ultima = $cabecera.last();
        if (celdas($ultima).length === columnas) {
            celdas($ultima).each(function (i) {
                var texto = $.trim($(this).text());
                if (!texto || ACCIONES.test(texto)) { sinOrden.push(i); }
            });
        }
        var opciones = { order: [], autoWidth: false, columnDefs: [{ orderable: false, targets: sinOrden }] };
        if (vacio !== null || $filas.length <= 10 || $tbody.find(CAMPOS).length) {
            $.extend(opciones, { paging: false, info: false, searching: false });
        }
        if (vacio !== null) { opciones.language = { emptyTable: vacio || ESPANOL.emptyTable }; }

        if ($promover) { $('<thead></thead>').append($promover).insertBefore($tbody); }
        if ($pie.length) { $('<tfoot></tfoot>').append($pie).insertAfter($tbody); }
        if ($resumen.length) { $t.children('thead').append($resumen); opciones.orderCellsTop = true; }
        if (vacio !== null) { $filas.remove(); }
        return opciones;
    }

    function auto(raiz) {
        var scripts = null;
        $(raiz || document).find('[data-panel-contenido] table, .tw-modal table, .tw-modal-compat table').each(function () {
            if (scripts === null) { scripts = textoScripts(); }
            var opciones = preparar(this, scripts);
            if (!opciones) { return; }
            var modo = original.ext.errMode;
            original.ext.errMode = 'throw';
            try {
                original.call($(this), opciones);
                this.setAttribute('data-tesvb-auto', '');
            } catch (e) {
                try { if (original.isDataTable(this)) { new original.Api(this).destroy(); } } catch (e2) { /* sin cambios */ }
                if (window.console) { console.warn('tesvb-datatables: no se pudo convertir la tabla', this, e); }
            } finally {
                original.ext.errMode = modo;
            }
        });
    }

    /* Tablas que pinta Vue (v-for). Vue necesita encontrar sus filas tal como las dejó, así que la
     * DataTable se quita antes de que Vue cambie la lista y se crea otra vez después, conservando la
     * búsqueda, el orden y la página. En la instancia de Vue (1 o 2):
     *   - al montar (ready en Vue 1, mounted en Vue 2): TesvbDataTables.vueTablas(this.$el);
     *   - al cambiar los datos de una lista: TesvbDataTables.actualizarVue(this, function () { this.datos = …; });
     * Las tablas que Vue pinta sin thead, con colspan o sin filas se quedan como tablas comunes. */
    var estados = window.WeakMap ? new WeakMap() : null;

    function quitar(tabla) {
        if (!tabla || !original.isDataTable(tabla)) { return; }
        var api = new original.Api(tabla);
        if (estados) { estados.set(tabla, { buscar: api.search(), orden: api.order(), pagina: api.page(), largo: api.page.len() }); }
        api.destroy();
    }

    function vue(tabla, extra) {
        if (!tabla) { return null; }
        quitar(tabla);
        var opciones = preparar(tabla, '', true);
        if (!opciones) { return null; }
        var previo = estados && estados.get(tabla), api, modo = original.ext.errMode;
        original.ext.errMode = 'throw';
        try {
            api = original.call($(tabla), $.extend(opciones, extra || {})).api();
        } catch (e) {
            try { if (original.isDataTable(tabla)) { new original.Api(tabla).destroy(); } } catch (e2) { /* sin cambios */ }
            if (window.console) { console.warn('tesvb-datatables: no se pudo convertir la tabla de Vue', tabla, e); }
            return null;
        } finally {
            original.ext.errMode = modo;
        }
        if (previo && opciones.paging !== false) {
            api.page.len(previo.largo).search(previo.buscar).order(previo.orden).draw(false);
            if (previo.pagina < api.page.info().pages) { api.page(previo.pagina).draw(false); }
        } else if (previo && previo.orden && previo.orden.length) {
            api.order(previo.orden).draw(false);
        }
        return api;
    }

    function tablasDe(el) {
        return $(el).find('table').filter(function () { return !$(this).parents('table').length; });
    }

    function vueTablas(el) {
        tablasDe(el).each(function () { vue(this); });
    }

    function quitarTablas(el) {
        tablasDe(el).each(function () { quitar(this); });
    }

    function actualizarVue(vm, cambio) {
        quitarTablas(vm.$el);
        cambio.call(vm);
        vm.$nextTick(function () { vueTablas(vm.$el); });
    }

    function iniciarAuto() {
        if (!document.querySelector('[data-panel-contenido]')) { return; }
        auto(document);
        if (window.MutationObserver) {
            var espera = null;
            new MutationObserver(function (cambios) {
                var hayTabla = cambios.some(function (c) {
                    return Array.prototype.some.call(c.addedNodes, function (n) {
                        return n.nodeType === 1 && (n.tagName === 'TABLE' || (n.querySelector && n.querySelector('table')));
                    });
                });
                if (!hayTabla) { return; }
                clearTimeout(espera);
                espera = setTimeout(function () { auto(document); }, 400);
            }).observe(document.body, { childList: true, subtree: true });
        }
    }

    window.TesvbDataTables = {
        auto: auto, vue: vue, quitar: quitar, vueTablas: vueTablas, quitarTablas: quitarTablas, actualizarVue: actualizarVue,
        motivo: function (tabla) { return motivos && motivos.get(tabla); }
    };
    // setTimeout: después de los $(window).on('load') de la pantalla, que también crean DataTables.
    // Respaldo: si algún recurso de la página nunca termina de cargar, 'load' no llega; se inicia igual
    // 2 s después de DOMContentLoaded.
    var iniciado = false;
    function iniciarUnaVez() { if (!iniciado) { iniciado = true; iniciarAuto(); } }
    if (document.readyState === 'complete') { setTimeout(iniciarUnaVez, 0); }
    else {
        $(window).on('load', function () { setTimeout(iniciarUnaVez, 0); });
        $(function () { setTimeout(iniciarUnaVez, 2000); });
    }
})(window.jQuery);
