<script>
    (() => {
        const selector = '[data-panel-bloque="agenda"]';
        let agenda = document.querySelector(selector);
        if (!agenda) return;

        function programar(segundos = Number(agenda.dataset.actualizarEn)) {
            window.setTimeout(actualizar, Math.max(1, segundos) * 1000);
        }

        async function actualizar() {
            try {
                const respuesta = await fetch(location.pathname, { cache: 'no-store' });
                if (!respuesta.ok) {
                    if (respuesta.status >= 500) programar(60);
                    return;
                }
                const html = new DOMParser().parseFromString(await respuesta.text(), 'text/html');
                const nueva = html.querySelector(selector);
                if (!nueva) return;

                const foco = document.activeElement;
                const teniaFoco = agenda.contains(foco);
                const detalleEnFoco = foco.closest('details')?.dataset.agendaDetalle;
                const detalles = Array.from(nueva.querySelectorAll('details'));
                const abiertos = Array.from(agenda.querySelectorAll('details[open]'), el => el.dataset.agendaDetalle);
                for (const detalle of detalles) {
                    detalle.open = abiertos.includes(detalle.dataset.agendaDetalle);
                }

                agenda.replaceWith(nueva);
                agenda = nueva;
                if (teniaFoco) {
                    const destino = foco.matches('summary') ? detalles.find(el => el.dataset.agendaDetalle === detalleEnFoco)?.querySelector('summary')
                        : foco.matches('a') ? agenda.querySelector('a') : null;
                    (destino ?? agenda.querySelector('h3')).focus({ preventScroll: true });
                }
                programar();
            } catch {
                programar(60);
            }
        }

        programar();
    })();
</script>
