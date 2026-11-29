// Animaciones de interacción del panel (complementan las de CSS en resources/css/panel/componentes.css).
//
// - Métricas del dashboard ([data-panel-valor]): el número cuenta desde 0 hasta su valor al entrar en pantalla,
//   con el mismo formato que imprime la vista (1,234 o $1,234.50).
// - Cambio de modo claro/oscuro: los colores se funden en vez de cambiar de golpe (clase tw-cambio-tema ~0.3 s).
//
// Con "reducir movimiento" del sistema operativo no se anima nada.

const reducir = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function contar(el) {
    const texto = el.textContent.trim();
    const m = texto.match(/^(\$?)([\d,]+)(?:\.(\d+))?$/);
    if (!m) return;
    const decimales = m[3] ? m[3].length : 0;
    const final = parseFloat(m[2].replace(/,/g, '') + (m[3] ? '.' + m[3] : ''));
    if (!(final > 0)) return;
    const formato = (v) => m[1] + v.toLocaleString('en-US', { minimumFractionDigits: decimales, maximumFractionDigits: decimales });
    const duracion = Math.min(900, 450 + final * 3);
    let inicio;
    const paso = (t) => {
        inicio ??= t;
        const p = Math.min(1, (t - inicio) / duracion);
        const suave = 1 - Math.pow(1 - p, 3);
        el.textContent = p < 1 ? formato(decimales ? final * suave : Math.round(final * suave)) : texto;
        if (p < 1) requestAnimationFrame(paso);
    };
    // El primer cuadro pone el 0: si la pestaña está oculta (sin cuadros) el número se queda en su valor real.
    requestAnimationFrame(paso);
}

function contadores() {
    const valores = document.querySelectorAll('[data-panel-valor]');
    if (!valores.length || reducir()) return;
    if (!('IntersectionObserver' in window)) { valores.forEach(contar); return; }
    const io = new IntersectionObserver((entradas) => {
        for (const e of entradas) {
            if (!e.isIntersecting) continue;
            io.unobserve(e.target);
            contar(e.target);
        }
    }, { threshold: 0.4 });
    valores.forEach((v) => io.observe(v));
}

function transicionTema() {
    // El layout alterna la clase "dark" en <body> (Alpine, darkMode). El observador corre antes del
    // siguiente cálculo de estilos, así que la transición ya está puesta cuando cambian los colores.
    let ultimo = document.body.classList.contains('dark');
    let t;
    new MutationObserver(() => {
        const ahora = document.body.classList.contains('dark');
        if (ahora === ultimo) return;
        ultimo = ahora;
        if (reducir()) return;
        document.documentElement.classList.add('tw-cambio-tema');
        clearTimeout(t);
        t = setTimeout(() => document.documentElement.classList.remove('tw-cambio-tema'), 350);
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
}

export default function iniciarAnimaciones() {
    contadores();
    transicionTema();
}
