/*
 * Sustituye a pickadate ($(...).pickatime()). El campo pasa a ser <input type="time"> y lo atiende el selector
 * de hora estándar del sistema (resources/js/fechas.js: flatpickr en español, 24 horas). El valor se envía
 * igual que antes (HH:MM). Opciones que se traducen:
 *   min / max   ([h, m], 'HH:MM' o true = ahora)  -> atributos min / max
 *   interval    (minutos)                          -> step (fechas.js avanza los minutos de ese tanto)
 *   disable     ([[h, m], …] o [{from, to}, …])    -> si eligen una hora bloqueada se borra y se avisa
 *   onSet       (función)                          -> se llama al cambiar la hora, con { select: minutos }
 * Se ignoran las de apariencia (format, container, autoclose, vibrate, clear…). Volver a llamar .pickatime()
 * actualiza esas opciones (p. ej. el mínimo de la hora final cuando cambia la inicial).
 * $(x).pickatime('picker') devuelve un objeto con get/set/clear/open/close/on como el de pickadate.
 */
(function ($) {
    'use strict';
    if (!$ || !$.fn) { return; }

    var CLAVE = 'tesvbHora';

    function dos(n) { return (n < 10 ? '0' : '') + n; }

    // [h, m] | 'HH:MM' | 'h:mm a' | minutos | Date | true (ahora) -> minutos desde las 00:00, o null
    function minutos(v) {
        if (v === true) { var ahora = new Date(); return ahora.getHours() * 60 + ahora.getMinutes(); }
        if (v === null || v === undefined || v === false || v === '') { return null; }
        if (v instanceof Date) { return v.getHours() * 60 + v.getMinutes(); }
        if (Array.isArray(v)) { return Number(v[0]) * 60 + Number(v[1] || 0); }
        if (typeof v === 'number') { return v; }
        var r = /^\s*(\d{1,2}):(\d{2})(?::\d{2})?\s*(a\.?\s*m\.?|p\.?\s*m\.?)?\s*$/i.exec(String(v));
        if (!r) { return null; }
        var h = Number(r[1]) % 24;
        if (r[3]) { h = h % 12 + (/^p/i.test(r[3]) ? 12 : 0); }
        return h * 60 + Number(r[2]);
    }

    function texto(min) { return min === null ? '' : dos(Math.floor(min / 60) % 24) + ':' + dos(min % 60); }

    function bloqueada(lista, min) {
        return (lista || []).some(function (b) {
            if (b && !Array.isArray(b) && typeof b === 'object' && (b.from !== undefined || b.to !== undefined)) {
                var desde = minutos(b.from), hasta = minutos(b.to);
                return (desde === null || min >= desde) && (hasta === null || min <= hasta);
            }
            return minutos(b) === min;
        });
    }

    function escribir(input, min) {
        input.value = texto(min);
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function picker(input) {
        var api = {
            $node: $(input),
            get: function (que, formato) {
                var min = minutos(input.value);
                if (que === 'select' || que === 'value' || que === undefined) {
                    if (que === 'select' && !formato) { return min === null ? null : { pick: min, hour: Math.floor(min / 60), mins: min % 60 }; }
                    return texto(min);
                }
                if (que === 'min' || que === 'max') { return input.getAttribute(que); }
                return undefined;
            },
            set: function (que, valor) {
                if (que === 'select') { escribir(input, minutos(valor && valor.pick !== undefined ? valor.pick : valor)); }
                if (que === 'min' || que === 'max') { limite(input, que, valor); }
                if (que === 'disable') { ($.data(input, CLAVE) || {}).disable = valor || []; }
                if (que === 'clear') { escribir(input, null); }
                return api;
            },
            clear: function () { escribir(input, null); return api; },
            open: function () {
                setTimeout(function () {
                    var control = input.previousElementSibling;
                    var visible = control && control.classList.contains('tesvb-fecha-control') ? control.querySelector('.tesvb-fecha-visible') : null;
                    if (visible) { visible.click(); }
                }, 0);
                return api;
            },
            close: function () { return api; },
            on: function (evento, fn) {
                if (evento === 'set' && typeof fn === 'function') { ($.data(input, CLAVE) || {}).onSet = fn; }
                return api;
            },
        };
        return api;
    }

    function limite(input, atributo, valor) {
        var min = minutos(valor);
        if (min === null) { input.removeAttribute(atributo); } else { input.setAttribute(atributo, texto(min)); }
    }

    function iniciar(input, op) {
        var datos = $.data(input, CLAVE);
        var nuevo = !datos;
        datos = datos || {};
        $.data(input, CLAVE, datos);

        if (op.disable !== undefined) { datos.disable = op.disable || []; }
        if (op.onSet !== undefined) { datos.onSet = op.onSet; }
        if (op.min !== undefined) { limite(input, 'min', op.min); }
        if (op.max !== undefined) { limite(input, 'max', op.max); }
        if (op.interval !== undefined) {
            var paso = Number(op.interval);
            if (paso > 1) { input.setAttribute('step', String(paso * 60)); } else { input.removeAttribute('step'); }
        }
        if (!nuevo) { return; }

        // El valor guardado puede traer segundos (HH:MM:SS) o venir en 12 horas: se deja en HH:MM.
        var actual = minutos(input.value);
        input.setAttribute('data-hora-compat', '');
        input.setAttribute('autocomplete', 'off');
        if (input.type !== 'time') { input.type = 'time'; }
        input.value = texto(actual);

        input.addEventListener('change', function () {
            var d = $.data(input, CLAVE) || {}, min = minutos(input.value);
            if (min !== null && bloqueada(d.disable, min)) {
                escribir(input, null);
                if (window.TNotify) { window.TNotify.warning('Esa hora no está disponible. Elige otra.'); }
                return;
            }
            if (typeof d.onSet === 'function') { d.onSet.call(picker(input), { select: min }); }
        });
    }

    $.fn.pickatime = function (opcion) {
        var $campos = this.filter('input').not('.tesvb-fecha-visible'); // fechas.js copia las clases al texto visible
        if (opcion === 'picker') { return $campos.length ? picker($campos[0]) : undefined; }
        if (typeof opcion === 'string') {
            var args = Array.prototype.slice.call(arguments, 1);
            $campos.each(function () {
                var p = picker(this);
                if (typeof p[opcion] === 'function') { p[opcion].apply(p, args); }
            });
            return this;
        }
        var op = $.extend({}, opcion || {});
        $campos.each(function () { iniciar(this, op); });
        return this;
    };
})(window.jQuery);
