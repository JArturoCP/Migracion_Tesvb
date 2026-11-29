/*
 * Vistas responsivas sin tocar cada blade: toda tabla que no esté ya dentro de un contenedor con
 * desplazamiento horizontal se envuelve en .tesvb-auto-scroll, así en el celular se desliza en vez
 * de desbordar la pantalla. También cubre las tablas que llegan después por AJAX (fragmentos, modales).
 */
const CLASE = 'tesvb-auto-scroll';

function tieneScroll(tabla) {
    for (let el = tabla.parentElement; el && el !== document.body; el = el.parentElement) {
        if (el.classList.contains(CLASE)) return true;
        const x = getComputedStyle(el).overflowX;
        if (x === 'auto' || x === 'scroll') return true;
        // DataTables con scrollX y tablas anidadas ya se acomodan dentro de su contenedor
        if (el.classList.contains('dataTables_wrapper') || el.tagName === 'TABLE') return true;
    }
    return false;
}

function envolver(raiz = document) {
    raiz.querySelectorAll('table').forEach((tabla) => {
        if (tabla.closest('[data-sin-scroll]') || tieneScroll(tabla)) return;
        const caja = document.createElement('div');
        caja.className = CLASE;
        tabla.parentNode.insertBefore(caja, tabla);
        caja.appendChild(tabla);
    });
}

export default function iniciarResponsivo() {
    const correr = () => envolver();
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', correr);
    else correr();

    let pendiente = false;
    new MutationObserver((cambios) => {
        if (pendiente || !cambios.some((c) => [...c.addedNodes].some((n) => n.nodeType === 1 && (n.tagName === 'TABLE' || n.querySelector?.('table'))))) return;
        pendiente = true;
        requestAnimationFrame(() => {
            pendiente = false;
            envolver();
        });
    }).observe(document.body, { childList: true, subtree: true });
}
