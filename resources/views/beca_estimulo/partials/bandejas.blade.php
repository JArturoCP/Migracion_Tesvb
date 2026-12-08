@push('scripts')
    <script>
        $(function () {
            const vista = $('[data-bandejas-beca]');
            const pestanas = vista.find('[role="tab"]');

            vista.find('[role="tablist"]').attr('aria-label', vista.attr('data-etiqueta-pestanas'));
            pestanas.each(function () {
                this.setAttribute('aria-controls', this.hash.slice(1));
                this.tabIndex = this.getAttribute('aria-selected') === 'true' ? 0 : -1;
                this.classList.add('tw:focus-visible:outline-2', 'tw:focus-visible:-outline-offset-2');
            });

            vista.find('table[data-mensaje-vacio]').each(function () {
                $(this).DataTable({
                    order: [[2, 'asc']],
                    language: { emptyTable: this.dataset.mensajeVacio }
                });
                $(this).closest('.tesvb-dt-scroll').attr({
                    tabindex: 0,
                    role: 'region',
                    'aria-label': this.getAttribute('aria-label')
                }).addClass('tw:focus-visible:outline-2 tw:focus-visible:-outline-offset-2');
            });

            pestanas.on('shown.bs.tab', function () {
                pestanas.attr('tabindex', '-1');
                this.tabIndex = 0;
                const tabla = vista.find(this.hash).find('table[data-mensaje-vacio]');
                if (tabla.length) tabla.DataTable().columns.adjust();
            }).on('keydown', function (event) {
                const indice = pestanas.index(this);
                const destinos = {
                    ArrowLeft: (indice + pestanas.length - 1) % pestanas.length,
                    ArrowRight: (indice + 1) % pestanas.length,
                    Home: 0,
                    End: pestanas.length - 1
                };
                if (!Object.hasOwn(destinos, event.key)) return;

                event.preventDefault();
                const destino = pestanas.eq(destinos[event.key]);
                destino.tab('show');
                destino[0].focus();
            });

            const formulario = vista.find('form[data-confirmacion]')[0];
            if (!formulario || !window.TNotify) return;

            const boton = formulario.querySelector('button[type="submit"]');
            formulario.addEventListener('submit', function (event) {
                // TNotify reanuda el envío únicamente después de confirmar.
                if (boton.disabled || !TNotify.confirmAction(event, formulario, formulario.dataset.confirmacion)) {
                    event.preventDefault();
                    return;
                }
                boton.disabled = true;
            });
            boton.disabled = false;
            window.addEventListener('pageshow', function (event) {
                if (event.persisted) boton.disabled = false;
            });
        });
    </script>
@endpush
