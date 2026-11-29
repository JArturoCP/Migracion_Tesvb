// Rutas que modifican datos y solo aceptan POST (routes/web.php). Las pantallas las llamaban con GET
// (enlaces, window.location, $.get); este módulo las sigue enviando, ahora por POST y con el token CSRF:
//
// - Clic en un enlace <a href> hacia una de estas rutas → formulario POST oculto (respeta preventDefault de la pantalla).
// - $.get / $.getJSON / $.ajax de jQuery y axios.get → la petición sale como POST con la cabecera X-CSRF-TOKEN.
// - Formularios con method="get" hacia estas rutas → se envían por POST.
// - Desde los scripts de las pantallas: TesvbPost.ir(url) en lugar de window.location.href = url.
//
// Se carga con resources/js/carga.js (layouts/panel, layouts/marco y layouts/app).

const RUTAS = [
    'activar',
    'admin/examen/delete/{id_examen_egel}',
    'admin/examen_general/delete/{id_examen_egel}',
    'admin/examen_general/pregunta/delete/{id_pregunta}',
    'admin/examen_general/respuesta/delete/{id_respuesta}/{id_examen_egel}',
    'admin/pregunta/delete/{id_pregunta}',
    'admin/respuesta/delete/{id_respuesta}/{id_examen_egel}',
    'agrega/act/{tipo}/{id}/{n}',
    'agrega/reticulas/{name}',
    'agregando/cantidad/{iddis}/{cant}',
    'ajax/{arreglo}',
    'ambiental/enviar_aceptacion_documentacion/{id_documentacion_encar}',
    'ambiental/enviar_correciones_documentacion/{id_documentacion_encar}',
    'aprobar_act/{hr}/{act}',
    'auditorias/auditores/{auditore}/edit',
    'auditorias/auditores_asignados/{auditores_asignado}',
    'auditorias/delete_observacion/{id}',
    'auditorias/procesos/{proceso}/edit',
    'aulas/estados/{id}',
    'beca_estimulo/enviar_solicitud/{id_alumno}/{descuento_estimulo}/{promedio}/{id_semestre}',
    'beca_estimulo/escolares/auto_verificar',
    'beca_estimulo/escolares/verificar_beca/{id_autorizar}/{autorizacion}',
    'beca_estimulo/escolares/verificar_beca_profesionales/{id_autorizar}/{autorizacion}',
    'cambiar/caso/{idh}/{caso}',
    'constancias_si/{arreglo}',
    'docentes/abreviaciones/{abrevia}',
    'docentes/cargos/{cargo}/{abre}',
    'docentes/perfiles/{perfil}',
    'docentes/situaciones/{situacion}/{abre}',
    'duales/enviar_carga/{id}',
    'ed_sub/{arreglo}',
    'edita_jefe_aceptar/{arreglo}',
    'edita_planeacion/{arreglo}',
    'edita_sub_aceptar/{arreglo}',
    'encuestas_adeudo/enviar_datos_encuesta/{id_carrera}/{id_alumno}',
    'encuestas_satisfaccion/guardar_periodo_year_residencia',
    'enviar_carga/{id}',
    'enviar_carga_jefe_division/{id}',
    'especialidades/modificacion_especialidad/{id_especialidad}/{especialidad}',
    'incidencias/enviar_evidencia_fecha/{id__evid}',
    'incidencias/historial_director/aceptado/{id_solicitud}',
    'incidencias/historial_docentesSo/oficio/aceptado/{id_solicitud}',
    'incidencias/historial_docentesSo/oficio/enviar/{id_solicitud}',
    'incidencias/historial_docentesSo/oficio/rechazado/{id_solicitud}',
    'incidencias/validacion_acad_finanzas/aceptado/{id_solicitud}',
    'incidencias/validacion_acad_finanzas/rechazado/{id_solicitud}',
    'incidencias/validar_evid_autorizar/{id_evid}',
    'incidencias/validar_evid_rechazar/{id_evid}',
    'ingles/profesores/activar_grupo_prof/{id_nivel}/{id_grupo}',
    'ingles/profesores/desactivar_grupo_prof/{id_nivel}/{id_grupo}',
    'ingles_horarios/agregar_horario_semana/{id_semana}/{id_grupo}/{id_profesor}/{id_niveles}',
    'ingles_horarios/eliminar_horario_semana/{id_registro_horario}/{id_grupo}/{id_profesor}/{id_niveles}',
    'ingles_horarios/enviar_carga_academica_ingles/{id_nivel}/{id_grupo}/{id_tipo_curso}',
    'ingles_horarios/seleccionar_grupo_carga/{id_hrs_niveles_grupo}/{numero}',
    'insercion_datos/{arreglo}',
    'insertar/{arreglo}',
    'insertaralumno_materia/{arreglo}',
    'modifica_datos/{c}/{hm}/{hmi}',
    'notificaciones/redireccionar/validar',
    'oficios/aceptado/{id_oficio}',
    'oficios/aceptadosubdireccion/{id_oficio}',
    'oficios/modificar_oficio/comisionado/{id_oficio_comisionado}',
    'oficios/rechazado/{id_oficio}',
    'oficios/rechazadosubdireccion/{id_oficio}',
    'oficios/solicitudenviar/{id_oficio}',
    'plan/modificacion_plan/{id_plan}/{plan}',
    'registrar_alumno_adeudo/{id_carrera}/{id_alumno}/{comentario}',
    'requisitos/enviar_autorizacion_documentacion/{id_requisitos}',
    'requisitos/enviar_correcciones_alumno/{id_requisitos}',
    'residencia/enviar_anteproyecto_alumno/{id_anteproyecto}/{id_profesor}',
    'reticulass_elimina/{id}',
    'servicios_escolares/acciones/{id_docente}/{id_materia}/generar_periodo',
    'servicios_escolares/actualizaCalificacion',
    'servicios_escolares/duales/enviar_carga/{id}',
    'servicios_escolares/genperiodoSumativas',
    'servicios_escolares/modificaCalificacionSumativa',
    'servicios_escolares/periodoSumativas/{id_periodo_sum}/modifica',
    'sgc/procesoAgenda/create',
    'titulacion/enviar_autorizacion/{id_reg_dato_alum}',
    'titulacion/enviar_modificaciones/{id_reg_dato_alum}/{comentario_modificacion}',
    'tutorias/asignatutores/{id}/destroy',
    'tutorias/evaluacion_tutor/estado/activa',
    'tutorias/evaluacion_tutor/estado/desactiva'
];

const PATRONES = RUTAS.map((uri) => new RegExp(
    '^/' + uri.split('/').map((s) => (/^\{.*\}$/.test(s) ? '[^/]+' : s.replace(/[.*+?^$()|[\]\\]/g, '\\$&'))).join('/') + '/?$',
));

function rutaDe(url) {
    try {
        const u = new URL(url, location.href);
        return u.origin === location.origin ? u : null;
    } catch (e) {
        return null;
    }
}

export function esRutaPost(url) {
    const u = rutaDe(url);
    if (!u) return false;
    let ruta = u.pathname;
    try { ruta = decodeURIComponent(ruta); } catch (e) { /* se usa tal cual */ }
    return PATRONES.some((p) => p.test(ruta) || p.test(u.pathname));
}

function token() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content');
    const campo = document.querySelector('input[name="_token"]');
    return campo ? campo.value : '';
}

// Envía la ruta por POST como navegación normal (la respuesta reemplaza la página, igual que antes con GET).
// Los parámetros de la cadena de consulta viajan como campos del formulario.
export function ir(url) {
    let u;
    try { u = new URL(url, location.href); } catch (e) { window.location.href = url; return; }
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = u.origin + u.pathname;
    form.style.display = 'none';
    const campos = [['_token', token()], ...u.searchParams];
    for (const [nombre, valor] of campos) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = nombre;
        input.value = valor;
        form.appendChild(input);
    }
    document.body.appendChild(form);
    form.submit();
}

function iniciar() {
    // Enlaces: se revisa después de los manejadores de la pantalla para respetar sus confirmaciones.
    document.addEventListener('click', (e) => {
        if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest ? e.target.closest('a[href]') : null;
        if (!a || a.hasAttribute('download') || (a.target && a.target !== '_self')) return;
        const href = a.getAttribute('href');
        if (!esRutaPost(href)) return;
        if (e.defaultPrevented) return;
        e.preventDefault();
        ir(href);
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') return;
        if (!esRutaPost(form.getAttribute('action') || location.href)) return;
        form.method = 'post';
        if (!form.querySelector('input[name="_token"]')) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = token();
            form.appendChild(input);
        }
    }, true);

    const $ = window.jQuery;
    if ($ && $.ajaxPrefilter) {
        $.ajaxPrefilter((opciones) => {
            const metodo = (opciones.type || opciones.method || 'GET').toUpperCase();
            if (metodo !== 'GET' || !esRutaPost(opciones.url)) return;
            opciones.type = 'POST';
            opciones.method = 'POST';
            opciones.headers = { ...(opciones.headers || {}), 'X-CSRF-TOKEN': token() };
        });
    }

    // axios (pantallas Vue): igual que jQuery.
    const ax = window.axios;
    if (ax && ax.interceptors) {
        ax.interceptors.request.use((config) => {
            if ((config.method || 'get').toLowerCase() === 'get' && esRutaPost(config.url)) {
                config.method = 'post';
                config.headers = { ...(config.headers || {}), 'X-CSRF-TOKEN': token() };
            }
            return config;
        });
    }

    window.TesvbPost = { ir, esRutaPost };
}

if (!window.TesvbPost) iniciar();
