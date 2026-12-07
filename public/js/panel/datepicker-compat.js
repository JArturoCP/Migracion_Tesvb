/*
 * Sustituye a bootstrap-datepicker. Las pantallas siguen llamando $(...).datepicker({...}), pero el campo pasa
 * al calendario estándar del sistema (resources/js/fechas.js: flatpickr en español, el mismo de los
 * input type="date"). El adaptador solo traduce las opciones a atributos que entiende fechas.js:
 *   format / data-date-format -> data-flatpickr-date (se muestra siempre dd/mm/aaaa y se envía en el formato original)
 *   startDate / endDate       -> min / max (en el formato del campo)
 *   daysOfWeekDisabled        -> data-flatpickr-dias-inhabiles
 *   minViewMode >= 1          -> se guarda el día 1 del mes elegido (antes solo se elegía el mes)
 * y emite el evento changeDate (e.date) que usan las pantallas para enlazar fechas.
 * Métodos: getDate, setDate, update, setStartDate, setEndDate, setDaysOfWeekDisabled, clearDates, show, hide,
 * destroy y remove. Un .input-daterange enlaza sus dos campos (el inicio limita al fin y viceversa).
 */
(function ($) {
    'use strict';
    if (!$ || !$.fn) { return; }

    var FORMATOS = { 'dd/mm/yyyy': 'd/m/Y', 'dd-mm-yyyy': 'd-m-Y', 'yyyy/mm/dd': 'Y/m/d', 'yyyy-mm-dd': 'Y-m-d' };
    var CLAVE = 'tesvbDatepicker';

    function dos(n) { return (n < 10 ? '0' : '') + n; }

    function formatear(fecha, formato) {
        if (!fecha) { return ''; }
        var d = dos(fecha.getDate()), m = dos(fecha.getMonth() + 1), y = String(fecha.getFullYear());
        switch (formato) {
            case 'd/m/Y': return d + '/' + m + '/' + y;
            case 'd-m-Y': return d + '-' + m + '-' + y;
            case 'Y/m/d': return y + '/' + m + '/' + d;
            default: return y + '-' + m + '-' + d;
        }
    }

    function crear(y, m, d) {
        var fecha = new Date(Number(y), Number(m) - 1, Number(d));
        return fecha.getFullYear() === Number(y) && fecha.getMonth() === Number(m) - 1 && fecha.getDate() === Number(d) ? fecha : null;
    }

    // Acepta Date, fechas relativas de bootstrap-datepicker (0, 0d, +1d, -2m, +1y, today) y texto dd?mm?aaaa o aaaa?mm?dd.
    function leer(texto) {
        if (texto instanceof Date) { return isNaN(texto) ? null : new Date(texto.getFullYear(), texto.getMonth(), texto.getDate()); }
        if (texto === null || texto === undefined) { return null; }
        var s = String(texto).trim(), r;
        if (!s) { return null; }
        if (/^(today|hoy)$/i.test(s)) { s = '0d'; }
        if (/^[+-]?\d+$/.test(s)) { s += 'd'; }
        if ((r = /^([+-]?\d+)([dwmy])$/i.exec(s))) {
            var hoy = new Date(), n = Number(r[1]), u = r[2].toLowerCase();
            var base = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
            if (u === 'd') { base.setDate(base.getDate() + n); }
            if (u === 'w') { base.setDate(base.getDate() + 7 * n); }
            if (u === 'm') { base.setMonth(base.getMonth() + n); }
            if (u === 'y') { base.setFullYear(base.getFullYear() + n); }
            return base;
        }
        if ((r = /^(\d{1,2})[\/.-](\d{1,2})[\/.-](\d{4})/.exec(s))) { return crear(r[3], r[2], r[1]); }
        if ((r = /^(\d{4})[\/.-](\d{1,2})[\/.-](\d{1,2})/.exec(s))) { return crear(r[1], r[2], r[3]); }
        return null;
    }

    function campos($elementos) {
        return $elementos.map(function () {
            return $(this).is('input') ? this : $(this).find('input').not('[type=hidden]').get();
        }).not('.tesvb-fecha-visible'); // fechas.js copia las clases del campo al texto visible: ese no cuenta
    }

    function formatoDe(input) {
        var op = $.data(input, CLAVE);
        return op ? op.formato : 'Y-m-d';
    }

    function valor(input) { return leer(input.value); }

    function escribir(input, fecha) {
        input.value = formatear(fecha, formatoDe(input));
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function limite(input, atributo, fecha) {
        var leida = leer(fecha);
        if (leida) { input.setAttribute(atributo, formatear(leida, formatoDe(input))); } else { input.removeAttribute(atributo); }
    }

    function diasInhabiles(input, dias) {
        var lista = Array.isArray(dias) ? dias : String(dias || '').split(/[\s,]+/);
        lista = lista.filter(function (d) { return d !== '' && !isNaN(d); }).map(Number);
        if (lista.length) { input.setAttribute('data-flatpickr-dias-inhabiles', lista.join(',')); } else { input.removeAttribute('data-flatpickr-dias-inhabiles'); }
    }

    function iniciar(input, op) {
        var previas = $.data(input, CLAVE) || {};
        if (previas.iniciado) { return; } // como bootstrap-datepicker: la primera inicialización manda
        var $i = $(input);
        var formatoTexto = String(op.format || $i.attr('data-date-format') || previas.formatoTexto || 'dd/mm/yyyy').toLowerCase();
        var formato = input.type === 'date' ? 'Y-m-d' : (FORMATOS[formatoTexto] || 'd/m/Y');
        var datos = $.extend({}, previas, { formato: formato, formatoTexto: formatoTexto });
        if (op.minViewMode !== undefined) { datos.mes = Number(op.minViewMode) >= 1 || /^(months|years)$/.test(op.minViewMode); }
        $.data(input, CLAVE, datos);

        input.setAttribute('data-datepicker-compat', '');
        input.setAttribute('autocomplete', 'off');
        if (input.type !== 'date') { input.setAttribute('data-flatpickr-date', formato); }

        var inicio = op.startDate !== undefined ? op.startDate : $i.attr('data-date-start-date');
        var fin = op.endDate !== undefined ? op.endDate : $i.attr('data-date-end-date');
        if (inicio !== undefined) { limite(input, 'min', inicio); }
        if (fin !== undefined) { limite(input, 'max', fin); }
        var dias = op.daysOfWeekDisabled !== undefined ? op.daysOfWeekDisabled : $i.attr('data-date-days-of-week-disabled');
        if (dias !== undefined) { diasInhabiles(input, dias); }

        datos.iniciado = true;
        input.addEventListener('change', function () {
            var d = $.data(input, CLAVE), fecha = valor(input);
            if (d && d.mes && fecha && fecha.getDate() !== 1) {
                fecha.setDate(1);
                escribir(input, fecha);
                return;
            }
            $(input).trigger($.Event('changeDate', {
                date: fecha, dates: fecha ? [fecha] : [],
                format: function (f) { return formatear(fecha, f ? FORMATOS[String(f).toLowerCase()] : formatoDe(input)); },
            }));
        });
    }

    function enlazarRango(contenedor) {
        var par = $(contenedor).find('input').not('[type=hidden], .tesvb-fecha-visible').get();
        if (par.length < 2 || $.data(contenedor, CLAVE)) { return; }
        $.data(contenedor, CLAVE, true);
        par[0].addEventListener('change', function () { limite(par[1], 'min', valor(par[0])); });
        par[1].addEventListener('change', function () { limite(par[0], 'max', valor(par[1])); });
    }

    function mostrar(input) {
        setTimeout(function () {
            var control = input.previousElementSibling;
            var visible = control && control.classList.contains('tesvb-fecha-control') ? control.querySelector('.tesvb-fecha-visible') : null;
            if (visible) { visible.click(); }
        }, 0);
    }

    $.fn.datepicker = function (opcion) {
        var args = Array.prototype.slice.call(arguments, 1);
        var $campos = campos(this);

        if (typeof opcion === 'string') {
            switch (opcion) {
                case 'getDate':
                case 'getUTCDate':
                    return $campos.length ? valor($campos[0]) : null;
                case 'getDates':
                    return $campos.map(function () { return valor(this); }).get();
                case 'setDate':
                case 'setUTCDate':
                case 'setDates':
                case 'update':
                    if (args.length) { $campos.each(function () { escribir(this, leer(args[0])); }); }
                    return this;
                case 'clearDates':
                    $campos.each(function () { escribir(this, null); });
                    return this;
                case 'setStartDate':
                    $campos.each(function () { limite(this, 'min', args[0]); });
                    return this;
                case 'setEndDate':
                    $campos.each(function () { limite(this, 'max', args[0]); });
                    return this;
                case 'setDaysOfWeekDisabled':
                    $campos.each(function () { diasInhabiles(this, args[0]); });
                    return this;
                case 'show':
                    if ($campos.length) { mostrar($campos[0]); }
                    return this;
                case 'destroy':
                case 'remove':
                    $campos.each(function () {
                        $.removeData(this, CLAVE);
                        this.removeAttribute('data-datepicker-compat');
                        this.removeAttribute('data-flatpickr-date');
                    });
                    return this;
                default: // hide, place, setDatesDisabled…: el calendario estándar se encarga
                    return this;
            }
        }

        var op = $.extend({}, opcion || {});
        $campos.each(function () { iniciar(this, op); });
        this.filter('.input-daterange').each(function () { enlazarRango(this); });
        return this;
    };
    $.fn.datepicker.Constructor = function () {};
    $.fn.datepicker.defaults = {};
    $.fn.datepicker.dates = {};
})(window.jQuery);
