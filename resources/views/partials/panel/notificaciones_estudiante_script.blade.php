<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('campanaEstudiantil', () => {
        let solicitud = null;
        let canal = null;
        let consultaDiferida = false;
        let consultaProgramada = null;
        const iconos = { institucional: 'conversacion', becas: 'medalla', carga_academica: 'formularios' };

        return {
            abierto: false,
            estado: 'inicial',
            total: null,
            totalParcial: false,
            avisos: [],

            init() {
                consultaDiferida = this.$root.dataset.consultaInicial === 'si';
                this.programarConsultaDiferida();

                try {
                    canal = new BroadcastChannel('tesvb-contexto-panel');
                    canal.onmessage = ({ data }) => {
                        if (data === 'cerrar-sesion') this.limpiarAlSalir();
                    };
                } catch {
                    // La caducidad y la restauración siguen comprobándose en esta pestaña.
                }
            },

            destroy() {
                this.cancelar();
                canal?.close();
            },

            programarConsultaDiferida() {
                if (!consultaDiferida || consultaProgramada !== null || document.readyState !== 'complete') return;

                consultaProgramada = window.setTimeout(() => {
                    consultaProgramada = null;
                    if (!document.hidden && document.hasFocus()) this.consultar();
                }, 0);
            },

            cancelarConsultaProgramada() {
                window.clearTimeout(consultaProgramada);
                consultaProgramada = null;
            },

            cancelar() {
                this.cancelarConsultaProgramada();
                solicitud?.abort();
                solicitud = null;
            },

            limpiar(estado = 'inicial') {
                this.$refs.insignia.hidden = true;
                this.total = null;
                this.totalParcial = false;
                this.avisos = [];
                this.estado = estado;
            },

            iniciarContexto() {
                this.$refs.panel.hidden = true;
                this.cancelar();
                this.limpiar();
                this.abierto = false;
            },

            suspenderContexto() {
                consultaDiferida ||= solicitud !== null || this.total !== null;
                this.iniciarContexto();
            },

            alRestaurar(evento) {
                if (!evento.persisted) return;
                this.suspenderContexto();
                consultaDiferida = true;
                this.programarConsultaDiferida();
            },

            limpiarAlSalir() {
                consultaDiferida = false;
                this.iniciarContexto();
            },

            alSalir(evento) {
                const formulario = evento.target;
                if (!(formulario instanceof HTMLFormElement) || formulario.method !== 'post'
                    || formulario.action !== this.$root.dataset.salir) return;

                this.limpiarAlSalir();
                canal?.postMessage('cerrar-sesion');
            },

            alternar() {
                if (this.abierto) {
                    this.cerrar();
                    return;
                }

                this.$refs.panel.hidden = false;
                this.abierto = true;
                this.consultar();
            },

            cerrar(devolverFoco = false) {
                if (!this.abierto) return;

                const focoDentro = this.$refs.panel.contains(document.activeElement);
                this.cancelar();
                this.abierto = false;
                this.avisos = [];
                if (devolverFoco || focoDentro) this.$refs.campana.focus({ preventScroll: true });
            },

            async consultar() {
                consultaDiferida = false;
                this.cancelarConsultaProgramada();
                if (solicitud !== null) return;

                const actual = new AbortController();
                solicitud = actual;
                this.avisos = [];
                this.estado = 'cargando';

                try {
                    const respuesta = await fetch(this.$root.dataset.endpoint, {
                        headers: { Accept: 'application/json' },
                        credentials: 'same-origin',
                        cache: 'no-store',
                        redirect: 'error',
                        signal: actual.signal,
                    });
                    if (solicitud !== actual) return;
                    if (respuesta.status === 401 || respuesta.status === 403) {
                        this.limpiar(respuesta.status === 401 ? 'sesion' : 'sin_acceso');
                        if (respuesta.status === 401) window.location.replace(this.$root.dataset.login);
                        return;
                    }
                    if (!respuesta.ok) throw new Error();

                    const datos = await respuesta.json();
                    if (solicitud !== actual) return;
                    if (datos?.ambito !== this.$root.dataset.ambito) {
                        this.limpiar('sesion');
                        return;
                    }
                    if (!['disponible', 'parcial'].includes(datos.estado)
                        || !Array.isArray(datos.avisos) || datos.total_vigentes !== datos.avisos.length) {
                        throw new Error();
                    }

                    const identificadores = new Set();
                    const permitidos = [
                        this.$root.dataset.becas,
                        this.$root.dataset.carga,
                    ];
                    const lista = [];
                    for (const aviso of datos.avisos) {
                        if (!aviso || typeof aviso.id !== 'string' || identificadores.has(aviso.id)
                            || typeof aviso.titulo !== 'string' || typeof aviso.mensaje !== 'string') {
                            throw new Error();
                        }
                        identificadores.add(aviso.id);
                        if (aviso.categoria === 'institucional' && this.$root.dataset.institucional !== 'si') continue;

                        lista.push({
                            id: aviso.id,
                            titulo: aviso.titulo,
                            mensaje: aviso.mensaje,
                            icono: Object.hasOwn(iconos, aviso.categoria) && iconos[aviso.categoria] === aviso.icono
                                ? aviso.icono : 'paginas',
                            periodo: typeof aviso.periodo === 'string' ? aviso.periodo : '',
                            fecha: aviso.semantica_fecha === 'inicio_programado' ? this.fechaVisible(aviso.fecha) : '',
                            destino: permitidos.includes(aviso.destino) ? aviso.destino : null,
                            accionable: aviso.accionable === true,
                        });
                    }
                    this.total = lista.length;
                    this.estado = datos.estado;
                    this.totalParcial = datos.estado === 'parcial';
                    this.$refs.insignia.hidden = !this.contadorVisible;
                    // Una revalidación en segundo plano no deja mensajes ocultos en el DOM.
                    this.avisos = this.abierto ? lista : [];
                } catch {
                    if (solicitud === actual) this.limpiar('error');
                } finally {
                    if (solicitud === actual) solicitud = null;
                }
            },

            fechaVisible(fecha) {
                if (typeof fecha !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(fecha)) return '';
                const [anio, mes, dia] = fecha.split('-');
                return dia + '/' + mes + '/' + anio;
            },

            get contadorVisible() {
                return this.total > 0;
            },

            get etiquetaContador() {
                if (!this.contadorVisible) return '';
                if (this.totalParcial) {
                    return this.total === 1 ? '1 aviso vigente disponible' : this.total + ' avisos vigentes disponibles';
                }
                return this.total === 1 ? '1 aviso vigente' : this.total + ' avisos vigentes';
            },

            get mensajeEstado() {
                if (this.estado === 'cargando') return 'Consultando tus avisos…';
                if (this.estado === 'parcial') return 'Algunos avisos no están disponibles en este momento.';
                if (this.estado === 'error') return 'No fue posible consultar tus avisos.';
                if (this.estado === 'sesion') return 'La sesión cambió. Vuelve al inicio para consultar tus avisos.';
                if (this.estado === 'sin_acceso') return 'Esta sesión no tiene acceso a los avisos estudiantiles.';
                if (this.estado === 'disponible' && this.total === 0) return 'No tienes avisos vigentes.';
                return '';
            },
        };
    });
}, { once: true });
</script>
