const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');

// resources/js/rutas_post.js con un DOM mínimo: qué URLs se envían por POST y cómo.
async function cargar() {
    const escuchas = {};
    const formularios = [];
    const prefiltros = [];
    const interceptores = [];
    globalThis.location = new URL('http://tesvb.test/inicio');
    globalThis.window = {
        jQuery: {ajaxPrefilter: (f) => prefiltros.push(f)},
        axios: {interceptors: {request: {use: (f) => interceptores.push(f)}}},
    };
    globalThis.document = {
        addEventListener: (tipo, f) => { escuchas[tipo] = f; },
        querySelector: (sel) => (sel === 'meta[name="csrf-token"]' ? {getAttribute: () => 'TOKEN'} : null),
        createElement: (tag) => {
            const el = {tag, style: {}, hijos: [], appendChild(h) { this.hijos.push(h); }, submit() { formularios.push(this); }};
            return el;
        },
        body: {appendChild() {}},
    };
    const codigo = fs.readFileSync('resources/js/rutas_post.js', 'utf8');
    await import('data:text/javascript,' + encodeURIComponent(codigo) + '%0A//' + Math.random());
    return {modulo: globalThis.window.TesvbPost, escuchas, formularios, prefiltros, interceptores};
}

test('reconoce las acciones POST y deja pasar las pantallas', async () => {
    const {modulo} = await cargar();
    for (const url of ['/aulas/estados/5', '/oficios/aceptado/12', 'http://tesvb.test/enviar_carga/3',
        '/titulacion/enviar_modificaciones/7/falta%20firma', '/servicios_escolares/actualizaCalificacion']) {
        assert.equal(modulo.esRutaPost(url), true, url);
    }
    for (const url of ['/generales/aulas', '/aulas/estados', '/aulas/estados/5/extra', '/inicio',
        'https://otro.example/aulas/estados/5', '/oficios/modificar/3']) {
        assert.equal(modulo.esRutaPost(url), false, url);
    }
});

test('ir() envía un formulario POST con el token y los parámetros de la URL', async () => {
    const {modulo, formularios} = await cargar();
    modulo.ir('/oficios/aceptado/3?motivo=ok');
    assert.equal(formularios.length, 1);
    const f = formularios[0];
    assert.equal(f.method, 'POST');
    assert.equal(f.action, 'http://tesvb.test/oficios/aceptado/3');
    assert.deepEqual(f.hijos.map((h) => [h.name, h.value]), [['_token', 'TOKEN'], ['motivo', 'ok']]);
});

test('un enlace a una acción se envía por POST; uno cancelado por la pantalla, no', async () => {
    const {escuchas, formularios} = await cargar();
    const enlace = (href) => ({getAttribute: () => href, hasAttribute: () => false, target: ''});
    const clic = (href, cancelado = false) => {
        const e = {button: 0, defaultPrevented: cancelado, target: {closest: () => enlace(href)}, preventDefault() { this.defaultPrevented = true; }};
        escuchas.click(e);
        return e;
    };
    assert.equal(clic('/aulas/estados/1').defaultPrevented, true);
    assert.equal(formularios.length, 1);
    clic('/aulas/estados/1', true);
    clic('/generales/aulas');
    assert.equal(formularios.length, 1);
});

test('$.get y axios.get a una acción salen como POST con la cabecera CSRF', async () => {
    const {prefiltros, interceptores} = await cargar();
    const ajax = {type: 'GET', url: '/aulas/estados/2'};
    prefiltros[0](ajax);
    assert.equal(ajax.type, 'POST');
    assert.equal(ajax.headers['X-CSRF-TOKEN'], 'TOKEN');
    const pantalla = {type: 'GET', url: '/generales/aulas'};
    prefiltros[0](pantalla);
    assert.equal(pantalla.type, 'GET');

    const cfg = interceptores[0]({method: 'get', url: '/oficios/rechazado/4'});
    assert.equal(cfg.method, 'post');
    assert.equal(cfg.headers['X-CSRF-TOKEN'], 'TOKEN');
});
