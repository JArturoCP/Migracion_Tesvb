// Gráficas del dashboard de /inicio (ApexCharts).
// Las opciones vienen de TailAdmin Free 2.5.1 (MIT): src/js/components/ecommerce/monthly-sales-chart.js,
// monthly-target-chart.js y statistics-chart.js. Solo cambian los datos, que llegan desde Blade en el
// atributo data-datos (JSON generado en el servidor; nunca se inventan valores).
// ApexCharts se carga solo si la página tiene gráficas.

const esOscuro = () => document.documentElement.classList.contains('dark') || document.body.classList.contains('dark');
const fuente = 'var(--tesvb-font-family)';
// Animación corta; se desactiva si el sistema pide reducir movimiento.
const animaciones = { enabled: !window.matchMedia('(prefers-reduced-motion: reduce)').matches, speed: 450, animateGradually: { enabled: true, delay: 60 }, dynamicAnimation: { enabled: true, speed: 300 } };

// Números: "1,234"; con datos.moneda (dashboard de Finanzas): pesos MXN ("$1,234.00", o sin centavos en ejes y etiquetas).
const numero = (val) => Number(val).toLocaleString('es-MX');
const pesos = (val, decimales = 2) => Number(val).toLocaleString('es-MX', { style: 'currency', currency: 'MXN', minimumFractionDigits: decimales, maximumFractionDigits: decimales });

const opcionesBarras = ({ serie, categorias, valores, moneda }) => ({
    colors: ['#8F1D32'],
    chart: { fontFamily: fuente, animations: animaciones, type: 'bar', height: 200, toolbar: { show: false } },
    plotOptions: {
        bar: { horizontal: false, columnWidth: '38%', borderRadius: 8, borderRadiusApplication: 'around', dataLabels: { position: 'top' } },
    },
    dataLabels: {
        enabled: true,
        formatter: (val) => (moneda ? pesos(val, 0) : numero(val)),
        offsetY: -20,
        style: { fontSize: '12px', fontFamily: fuente, fontWeight: 400, colors: [esOscuro() ? '#D1D5DB' : '#364153'] },
        dropShadow: { enabled: false },
    },
    stroke: { show: false },
    series: [{ name: serie, data: valores }],
    xaxis: {
        categories: categorias,
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: { style: { colors: esOscuro() ? '#9CA3AF' : '#364153', fontFamily: fuente } },
    },
    legend: { show: false },
    yaxis: { min: 0, max: Math.max(...valores) * 1.15 || 1, tickAmount: 4, labels: { show: false } },
    grid: {
        borderColor: esOscuro() ? '#2A2A2E' : '#F3F4F6',
        strokeDashArray: 0,
        padding: { left: -10, right: 0 },
        yaxis: { lines: { show: true } },
        xaxis: { lines: { show: false } },
    },
    fill: {
        type: 'gradient',
        gradient: {
            type: 'vertical', shadeIntensity: 1, opacityFrom: 1, opacityTo: 1, stops: [0, 100],
            colorStops: [{ offset: 0, color: '#C25A6D', opacity: 1 }, { offset: 100, color: '#8F1D32', opacity: 1 }],
        },
    },
    tooltip: { x: { show: true }, y: { formatter: (val) => (moneda ? pesos(val) : numero(val)) } },
});

const opcionesRadial = ({ valor, etiqueta }) => ({
    series: [valor],
    colors: ['#DC9AA6'],
    chart: { fontFamily: fuente, animations: animaciones, type: 'radialBar', height: 330, sparkline: { enabled: true } },
    plotOptions: {
        radialBar: {
            startAngle: -90,
            endAngle: 90,
            hollow: { size: '80%' },
            track: { background: esOscuro() ? '#27272A' : '#E8EAEE', strokeWidth: '100%', margin: 5 },
            dataLabels: {
                name: { show: false },
                value: {
                    fontSize: '36px', fontWeight: '600', offsetY: -40,
                    color: esOscuro() ? '#FFFFFF' : '#1D2939',
                    formatter: (val) => `${Number(val).toLocaleString('es-MX', { maximumFractionDigits: 2 })}%`,
                },
            },
        },
    },
    fill: {
        type: 'gradient',
        gradient: {
            shade: 'light', type: 'horizontal', shadeIntensity: 0.5, gradientToColors: ['#8F1D32'],
            inverseColors: false, opacityFrom: 1, opacityTo: 1, stops: [0, 100],
            colorStops: [{ offset: 0, color: '#DC9AA6', opacity: 1 }, { offset: 100, color: '#8F1D32', opacity: 1 }],
        },
    },
    stroke: { lineCap: 'round' },
    labels: [etiqueta],
});

const coloresLinea = ['#8F1D32', '#DC9AA6'];

const seriesLinea = (datos, pestana) => {
    const series = pestana === 'general' ? datos.series : datos.series.filter((s) => s.clave === pestana);
    return {
        series: series.map((s) => ({ name: s.nombre, data: s.valores })),
        colors: series.map((s) => coloresLinea[datos.series.indexOf(s)] ?? '#8F1D32'),
    };
};

const opcionesLinea = (datos, pestana = 'general') => {
    const { series, colors } = seriesLinea(datos, pestana);
    return {
        series,
        colors,
        legend: { show: false },
        chart: { fontFamily: fuente, animations: animaciones, height: 310, type: 'area', toolbar: { show: false } },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.55, opacityTo: 0 } },
        stroke: { curve: 'straight', width: series.map(() => 2) },
        markers: { size: 0, strokeColors: '#fff', strokeWidth: 2, hover: { size: 6 } },
        grid: {
            borderColor: esOscuro() ? '#2A2A2E' : '#F3F4F6',
            strokeDashArray: 0,
            xaxis: { lines: { show: false } },
            yaxis: { lines: { show: true } },
        },
        dataLabels: { enabled: false },
        tooltip: {
            enabled: true,
            shared: true,
            intersect: false,
            custom({ series: valores, dataPointIndex, w }) {
                const categoria = w.config.xaxis?.categories?.[dataPointIndex] ?? '';
                const filas = w.config.series
                    .map((s, i) => {
                        const v = valores[i]?.[dataPointIndex];
                        if (v === undefined || v === null) return '';
                        return `<div class="tw:flex tw:items-center tw:justify-between tw:gap-3">
                            <div class="tw:flex tw:items-center tw:gap-1.5">
                                <span class="tw:size-1.5 tw:rounded-full tw:shrink-0" style="background-color: ${w.config.colors[i] || '#8F1D32'}"></span>
                                <span class="tw:text-xs tw:text-gray-800 tw:dark:text-white/90">${s.name}</span>
                                <span class="tw:text-xs tw:font-medium tw:text-gray-400 tw:dark:text-gray-500">:</span>
                            </div>
                            <span class="tw:text-xs tw:font-medium tw:text-gray-800 tw:dark:text-white/90">${datos.moneda ? pesos(v) : numero(v)}</span>
                        </div>`;
                    })
                    .join('');
                return `<div class="tw:min-w-32.5 tw:p-2 tw:bg-white tw:dark:bg-gray-900 tw:rounded-lg tw:shadow-theme-md tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:space-y-1">
                    <p class="tw:mb-1 tw:text-[10px] tw:leading-4 tw:text-gray-500 tw:dark:text-gray-400">${categoria}</p>${filas}</div>`;
            },
        },
        xaxis: {
            type: 'category',
            categories: datos.categorias,
            axisBorder: { show: false },
            axisTicks: { show: false },
            tooltip: { enabled: false },
            labels: { style: { colors: esOscuro() ? '#9CA3AF' : '#364153', fontFamily: fuente } },
        },
        yaxis: {
            min: 0,
            labels: {
                style: { fontSize: '12px', colors: [esOscuro() ? '#9CA3AF' : '#6B7280'] },
                formatter: (val) => (datos.moneda ? pesos(Math.round(val), 0) : Math.round(val).toLocaleString('es-MX')),
            },
        },
    };
};

// Dona (dashboard de Planeación y Consultas): mismos colores de marca que las otras gráficas.
const opcionesDona = ({ etiquetas, valores }) => ({
    series: valores,
    labels: etiquetas,
    colors: ['#8F1D32', esOscuro() ? '#C25A6D' : '#ECC7CE', '#F59E0B', '#22C55E'],
    chart: { fontFamily: fuente, animations: animaciones, type: 'donut', height: 260 },
    legend: { show: false },
    stroke: { colors: [esOscuro() ? '#101828' : '#FFFFFF'], width: 2 },
    dataLabels: { enabled: false },
    plotOptions: {
        pie: {
            donut: {
                size: '72%',
                labels: {
                    show: true,
                    value: {
                        fontSize: '28px', fontWeight: '600', color: esOscuro() ? '#FFFFFF' : '#1D2939',
                        formatter: (val) => Number(val).toLocaleString('es-MX'),
                    },
                    name: { color: esOscuro() ? '#9CA3AF' : '#667085' },
                    total: {
                        show: true, label: 'Total', color: esOscuro() ? '#9CA3AF' : '#667085',
                        formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0).toLocaleString('es-MX'),
                    },
                },
            },
        },
    },
    tooltip: { y: { formatter: (val) => Number(val).toLocaleString('es-MX') } },
});

// Barras HORIZONTALES (dashboard del alumno): para nombres largos (materias). El nombre completo va a la izquierda en
// varias líneas (sin girar, cortar ni scroll horizontal); el valor, al final de la barra. Mismo guinda que "barras";
// en modo oscuro, un guinda más claro. datos: { serie, categorias, valores, maximo? (tope del eje, p. ej. 100) }.
const lineasEtiqueta = (texto, ancho = 20) => {
    const lineas = [];
    String(texto).split(/\s+/).forEach((palabra) => {
        const ultima = lineas[lineas.length - 1];
        if (ultima !== undefined && (ultima + ' ' + palabra).length <= ancho) {
            lineas[lineas.length - 1] = ultima + ' ' + palabra;
        } else {
            lineas.push(palabra);
        }
    });
    return lineas;
};

const opcionesBarrasH = ({ serie, categorias, valores, maximo }) => {
    const etiquetas = categorias.map((c) => lineasEtiqueta(c));
    const renglones = etiquetas.reduce((total, l) => total + Math.max(l.length, 2), 0);
    const [claro, oscuro] = esOscuro() ? ['#E8B4BE', '#C25A6D'] : ['#C25A6D', '#8F1D32'];
    return {
        colors: [oscuro],
        chart: { fontFamily: fuente, animations: animaciones, type: 'bar', height: Math.max(180, renglones * 17 + 50), toolbar: { show: false } },
        plotOptions: {
            bar: { horizontal: true, barHeight: '62%', borderRadius: 6, borderRadiusApplication: 'end', dataLabels: { position: 'top' } },
        },
        dataLabels: {
            enabled: true,
            formatter: (val) => numero(val),
            offsetX: 30,
            style: { fontSize: '12px', fontFamily: fuente, fontWeight: 500, colors: [esOscuro() ? '#E5E7EB' : '#364153'] },
            dropShadow: { enabled: false },
        },
        stroke: { show: false },
        series: [{ name: serie, data: valores }],
        xaxis: {
            categories: etiquetas,
            min: 0,
            // 12 % de aire a la derecha para que el valor de la barra más larga no se corte.
            max: (maximo ?? Math.max(...valores)) * 1.12 || 1,
            tickAmount: 4,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { show: false },
        },
        yaxis: {
            labels: {
                maxWidth: 240,
                offsetX: -4,
                style: { fontSize: '12px', fontFamily: fuente, colors: [esOscuro() ? '#D1D5DB' : '#364153'] },
            },
        },
        legend: { show: false },
        grid: {
            borderColor: esOscuro() ? '#2A2A2E' : '#F3F4F6',
            strokeDashArray: 0,
            padding: { left: 12, right: 44 },
            xaxis: { lines: { show: true } },
            yaxis: { lines: { show: false } },
        },
        fill: {
            type: 'gradient',
            gradient: {
                type: 'horizontal', shadeIntensity: 1, opacityFrom: 1, opacityTo: 1, stops: [0, 100],
                colorStops: [{ offset: 0, color: claro, opacity: 1 }, { offset: 100, color: oscuro, opacity: 1 }],
            },
        },
        tooltip: {
            x: { formatter: (val, { dataPointIndex }) => categorias[dataPointIndex] ?? val },
            y: { formatter: (val) => numero(val) },
        },
    };
};

const constructores = { barras: opcionesBarras, 'barras-h': opcionesBarrasH, radial: opcionesRadial, linea: (d) => opcionesLinea(d), dona: opcionesDona };

export default async function iniciarGraficas() {
    const contenedores = document.querySelectorAll('[data-grafica]');
    if (!contenedores.length) return;

    const { default: ApexCharts } = await import('apexcharts');
    const graficas = [];

    contenedores.forEach((el) => {
        const tipo = el.dataset.grafica;
        const construir = constructores[tipo];
        if (!construir) return;
        let datos;
        try {
            datos = JSON.parse(el.dataset.datos);
        } catch (e) {
            return;
        }
        const grafica = new ApexCharts(el, construir(datos));
        grafica.render();
        graficas.push({ tipo, datos, grafica, pestana: 'general' });
    });

    // Pestañas de la gráfica de línea (partials: panel/dashboard/linea.blade.php).
    window.addEventListener('grafica-pestana', (evento) => {
        graficas
            .filter((g) => g.tipo === evento.detail.grafica)
            .forEach((g) => {
                g.pestana = evento.detail.pestana;
                g.grafica.updateOptions(opcionesLinea(g.datos, g.pestana));
            });
    });

    // Modo oscuro: actualizar colores como en la plantilla.
    const observador = new MutationObserver(() => {
        graficas.forEach((g) => {
            const opciones = g.tipo === 'linea' ? opcionesLinea(g.datos, g.pestana) : constructores[g.tipo](g.datos);
            g.grafica.updateOptions(opciones);
        });
    });
    observador.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    observador.observe(document.body, { attributes: true, attributeFilter: ['class'] });
}
