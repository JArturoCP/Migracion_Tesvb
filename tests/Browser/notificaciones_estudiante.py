import argparse
import subprocess
import tempfile
from pathlib import Path
from urllib.parse import urlparse, unquote
import json
import mimetypes
import re
from playwright.sync_api import sync_playwright, expect

parser = argparse.ArgumentParser(description="Comprueba la campana con Laravel y datos sintéticos.")
parser.add_argument("--salida", type=Path, help="Directorio de fixtures y capturas. Por defecto se crea un temporal.")
parser.add_argument("--chrome", help="Ejecutable de Chrome; por defecto utiliza el Chromium de Playwright.")
parser.add_argument("--antes", type=Path, help="Captura opcional del HTML anterior al cambio, generada con el mismo marco.")
parser.add_argument("--comparar-con", type=Path, help="HTML sintético de 4B.2 para capturar el antes y después.")
opciones = parser.parse_args()
work = (opciones.salida or Path(tempfile.mkdtemp(prefix="tesvb-campana-"))).resolve()
work.mkdir(parents=True, exist_ok=True)
repo = Path(__file__).resolve().parents[2]
public = (repo / "public").resolve()
subprocess.run(["php", str(repo / "tests/Browser/notificaciones_fixture.php"), str(work)], check=True)

origin = "http://tesvb-4b2.test"
names = {
    "A": work / "4b2-alumno-a.html",
    "B": work / "4b2-alumno-b.html",
    "demo": work / "4b2-alumno-demo.html",
    "antes": opciones.antes,
    "anterior": opciones.comparar_con,
    "consulta-inicial": work / "4b2-alumno-consulta-inicial.html",
    "apagados": work / "4b2-alumno-apagados.html",
}
scope = {k: re.search(r'data-ambito="([a-f0-9]{64})"', names[k].read_text(encoding="utf-8")).group(1)
         for k in ("A", "B")}

def aviso(n=1, titulo="Carga académica autorizada", mensaje="Consulta tu carga del periodo vigente.", destino="/checar_carga", categoria="carga_academica", icono="formularios"):
    return dict(id=f"{n:064x}", version=f"{n:064x}", categoria=categoria, tipo="estado_actual",
                titulo=titulo, mensaje=mensaje, icono=icono, prioridad=30, fecha=None,
                semantica_fecha=None, periodo="Periodo de prueba", vigencia={"criterio":"periodo_academico_vigente","hasta":None},
                destino=destino, accionable=False)

def respuesta(avisos, estado="disponible", cuenta="A"):
    return dict(ambito=scope[cuenta], estado=estado, total_vigentes=len(avisos), avisos=avisos)

def preparar(page, usuario="A", oscura=False, inicial=None, color=None):
    state = {"calls": 0, "status": 200, "payload": inicial or respuesta([]), "intercept": True}
    page.on("pageerror", lambda error: state.setdefault("errors", []).append(str(error)))

    def servir(route):
        url = urlparse(route.request.url)
        if url.netloc != "tesvb-4b2.test":
            return route.abort()
        if url.path == "/panel/notificaciones":
            state["calls"] += 1
            assert route.request.method == "GET" and route.request.headers["accept"] == "application/json"
            return route.fulfill(status=state["status"], json=state["payload"], headers={"Cache-Control": "private, no-store"})
        if url.path == "/login":
            return route.fulfill(content_type="text/html; charset=utf-8", body="<h1>Inicio de sesión de prueba</h1>")
        if url.path == "/":
            html = names[usuario].read_text(encoding="utf-8")
            if color is not None:
                html = html.replace("--tema-visual-color: #28734b", f"--tema-visual-color: {color}")
            if oscura:
                html = html.replace('class="tw-modulo"', 'class="tw-modulo dark tw:bg-gray-900"')
            return route.fulfill(content_type="text/html; charset=utf-8", body=html)

        path = (public / unquote(url.path).lstrip("/")).resolve()
        if path.is_relative_to(public) and path.is_file():
            mime = "application/javascript" if path.suffix == ".js" else mimetypes.guess_type(path)[0]
            return route.fulfill(status=200, content_type=mime or "application/octet-stream", path=str(path))
        return route.fulfill(status=404, body="Recurso fuera de la fixture")

    page.route("**/*", servir)
    return state

def campana(page):
    return page.get_by_role("button", name=re.compile(r"^Notificaciones"))

def insignia(page):
    return campana(page).locator(".panel-avisos__contador")

def panel(page):
    return page.locator("#panel-notificaciones-estudiante")

def abrir(page):
    campana(page).click()
    expect(campana(page)).to_have_attribute("aria-expanded", "true")
    expect(panel(page)).to_be_visible()


def comprobar_contraste(page):
    contraste = page.evaluate("""() => {
        const ctx = document.createElement('canvas').getContext('2d', {willReadFrequently:true});
        const luma = (color) => {
            ctx.clearRect(0, 0, 1, 1); ctx.fillStyle = color; ctx.fillRect(0, 0, 1, 1);
            const [r,g,b] = [...ctx.getImageData(0,0,1,1).data].slice(0,3).map(c => {
                c /= 255; return c <= .04045 ? c / 12.92 : ((c+.055)/1.055)**2.4;
            });
            return .2126*r+.7152*g+.0722*b;
        };
        const fondo = luma(getComputedStyle(document.querySelector('.panel-avisos__panel')).backgroundColor);
        const contrastePanel = ['.panel-avisos__mensaje','.panel-avisos__accion[href]'].map(sel => {
            const frente = luma(getComputedStyle(document.querySelector(sel)).color);
            return (Math.max(fondo,frente)+.05)/(Math.min(fondo,frente)+.05);
        });
        const insignia = getComputedStyle(document.querySelector('.panel-avisos__contador'));
        const frenteInsignia = luma(insignia.color), fondoInsignia = luma(insignia.backgroundColor);
        return [...contrastePanel, (Math.max(frenteInsignia,fondoInsignia)+.05)/(Math.min(frenteInsignia,fondoInsignia)+.05)];
    }""")
    assert min(contraste) >= 4.5, contraste
    assert page.locator(".panel-avisos__contenido").evaluate(
        "(el) => parseFloat(getComputedStyle(el).paddingInlineStart) >= 12")


with sync_playwright() as playwright:
    browser = playwright.chromium.launch(executable_path=opciones.chrome, headless=True)
    try:
        ctx = browser.new_context(viewport={"width": 1280, "height": 800})
        if opciones.antes:
            anterior = ctx.new_page()
            antes = preparar(anterior, "antes")
            anterior.goto(origin, wait_until="networkidle")
            abrir(anterior)
            expect(panel(anterior)).to_contain_text("Historial no disponible")
            panel(anterior).screenshot(path=str(work / "4b2-campana-inicial.png"))
            anterior.close()

        page = ctx.new_page()
        datos = preparar(page)
        page.goto(origin, wait_until="networkidle")
        assert datos["calls"] == 0
        expect(campana(page)).to_have_accessible_name("Notificaciones")
        expect(panel(page)).to_be_hidden()
        datos["payload"] = respuesta([aviso()])
        campana(page).focus()
        page.keyboard.press("Enter")
        expect(panel(page)).to_be_visible()
        expect(campana(page)).to_have_accessible_name("Notificaciones, 1 aviso vigente")
        expect(campana(page)).to_have_attribute("aria-expanded", "true")
        expect(panel(page)).to_have_attribute("id", campana(page).get_attribute("aria-controls"))
        expect(panel(page)).to_match_aria_snapshot('''
            - region "Notificaciones":
              - heading "Notificaciones"
              - button "Cerrar notificaciones"
              - status: 1 aviso vigente
              - list:
                - listitem:
                  - heading "Carga académica autorizada"
                  - link /Ver en el módulo/
        ''')
        page.keyboard.press("Tab")
        expect(page.get_by_role("button", name="Cerrar notificaciones")).to_be_focused()
        page.keyboard.press("Escape")
        expect(panel(page)).to_be_hidden()
        expect(campana(page)).to_have_attribute("aria-expanded", "false")
        expect(campana(page)).to_be_focused()
        abrir(page)
        expect(panel(page).get_by_role("link", name=re.compile("Carga académica autorizada"))).to_have_attribute("href", "/checar_carga")
        page.mouse.click(1000, 530)
        expect(panel(page)).to_be_hidden()

        datos["payload"] = respuesta([])
        abrir(page)
        expect(panel(page)).to_contain_text("No tienes avisos vigentes")
        expect(campana(page)).to_have_accessible_name("Notificaciones")
        expect(insignia(page)).to_be_hidden()
        page.keyboard.press("Escape")

        datos["payload"] = respuesta([aviso()], "parcial")
        abrir(page)
        expect(panel(page)).to_contain_text("Algunos avisos no están disponibles en este momento")
        expect(panel(page)).to_contain_text("Carga académica autorizada")
        expect(insignia(page)).to_be_visible()
        expect(insignia(page)).to_have_text("1+")
        expect(campana(page)).to_have_accessible_name("Notificaciones, 1 aviso vigente disponible")
        expect(campana(page)).to_have_attribute("title", "Disponibilidad parcial")
        page.keyboard.press("Escape")
        datos["payload"] = respuesta([], "parcial")
        abrir(page)
        expect(panel(page)).to_contain_text("Algunos avisos no están disponibles en este momento")
        expect(panel(page)).not_to_contain_text("No tienes avisos vigentes")
        expect(campana(page)).to_have_accessible_name("Notificaciones")
        expect(insignia(page)).to_be_hidden()
        page.keyboard.press("Escape")

        datos["status"] = 503
        abrir(page)
        expect(panel(page)).to_contain_text("No fue posible consultar tus avisos")
        expect(insignia(page)).to_be_hidden()
        datos["status"] = 200
        datos["payload"] = respuesta([aviso(titulo="<b>Título seguro</b>", destino="https://untrusted.test/", icono="svg-no-autorizado")])
        panel(page).get_by_role("button", name="Reintentar").click()
        expect(panel(page)).to_contain_text("<b>Título seguro</b>")
        assert panel(page).locator("b").count() == 0 and panel(page).get_by_role("link").count() == 0
        assert panel(page).locator(".panel-avisos__icono svg:visible").count() == 1
        page.keyboard.press("Escape")

        institucional = aviso(3, "Aviso institucional", "Texto general sintético", None, "institucional", "conversacion")
        datos["payload"] = respuesta([institucional, aviso()])
        abrir(page)
        expect(panel(page)).not_to_contain_text("Texto general sintético")
        expect(campana(page)).to_have_accessible_name("Notificaciones, 1 aviso vigente")

        datos["payload"] = respuesta([aviso(titulo="Aviso de otra cuenta")], cuenta="B")
        page.evaluate("window.dispatchEvent(new PageTransitionEvent('pageshow',{persisted:true}))")
        expect(panel(page)).to_be_hidden()
        expect(campana(page)).to_have_accessible_name("Notificaciones")
        expect(insignia(page)).to_be_hidden()
        abrir(page)
        expect(panel(page)).to_contain_text("La sesión cambió")
        expect(panel(page)).not_to_contain_text("Aviso de otra cuenta")
        expect(panel(page)).not_to_contain_text("Carga académica autorizada")
        datos["status"] = 403
        page.keyboard.press("Escape")
        abrir(page)
        expect(panel(page)).to_contain_text("Esta sesión no tiene acceso")
        expect(insignia(page)).to_be_hidden()
        page.keyboard.press("Escape")
        datos["status"] = 401
        with page.expect_navigation():
            campana(page).click()
        expect(page.get_by_role("heading", name="Inicio de sesión de prueba")).to_be_visible()
        page.close()

        apagados = ctx.new_page()
        datos = preparar(apagados, "apagados")
        apagados.goto(origin, wait_until="networkidle")
        assert datos["calls"] == 0
        expect(campana(apagados)).to_be_enabled()
        abrir(apagados)
        expect(panel(apagados)).to_contain_text("No tienes avisos vigentes")
        expect(insignia(apagados)).to_be_hidden()
        apagados.close()

        precarga = ctx.new_page()
        datos = preparar(precarga, "consulta-inicial", inicial=respuesta([aviso()]))
        precarga.goto(origin, wait_until="networkidle")
        expect(insignia(precarga)).to_be_visible()
        expect(campana(precarga)).to_have_accessible_name("Notificaciones, 1 aviso vigente")
        expect(panel(precarga)).to_be_hidden()
        expect(panel(precarga).locator("li")).to_have_count(0)
        assert datos["calls"] == 1
        abrir(precarga)
        expect(panel(precarga)).to_contain_text("Carga académica autorizada")
        assert datos["calls"] == 2
        precarga.close()

        pendiente = ctx.new_page()
        preparar(pendiente, "consulta-inicial")
        pendiente.add_init_script("""window.entregas = []; const original = window.fetch;
        window.fetch = (url, options) => url === '/panel/notificaciones'
          ? new Promise((resolve) => window.entregas.push({resolve, signal: options.signal}))
          : original(url, options);""")
        pendiente.goto(origin, wait_until="networkidle")
        pendiente.wait_for_function("entregas.length === 1")
        expect(insignia(pendiente)).to_be_hidden()
        expect(campana(pendiente)).to_have_accessible_name("Notificaciones")
        abrir(pendiente)
        expect(panel(pendiente)).to_contain_text("Consultando tus avisos")
        assert pendiente.evaluate("entregas.length === 1 && !entregas[0].signal.aborted")
        pendiente.evaluate("(datos) => entregas[0].resolve({ ok:true, status:200, json:async()=>datos })",
                           respuesta([aviso(), aviso(2, titulo="Segundo aviso de prueba")]))
        expect(insignia(pendiente)).to_have_text("2")
        expect(panel(pendiente)).to_contain_text("Segundo aviso de prueba")
        assert pendiente.evaluate("entregas.length === 1")

        pendiente.evaluate("""() => {
            Object.defineProperty(document, 'hidden', { configurable: true, value: true });
            window.dispatchEvent(new Event('blur'));
            document.dispatchEvent(new Event('visibilitychange'));
        }""")
        expect(panel(pendiente)).to_be_hidden()
        expect(insignia(pendiente)).to_be_hidden()
        expect(panel(pendiente).locator("li")).to_have_count(0)
        assert pendiente.evaluate("entregas.length === 1")
        pendiente.evaluate("""() => {
            delete document.hidden;
            document.dispatchEvent(new Event('visibilitychange'));
            window.dispatchEvent(new Event('focus'));
            window.dispatchEvent(new Event('focus'));
        }""")
        pendiente.wait_for_function("entregas.length === 2")
        expect(insignia(pendiente)).to_be_hidden()
        pendiente.evaluate("(datos) => entregas[1].resolve({ ok:true, status:200, json:async()=>datos })",
                           respuesta([aviso(titulo="Aviso revalidado")]))
        expect(insignia(pendiente)).to_have_text("1")
        expect(panel(pendiente).locator("li")).to_have_count(0)
        assert pendiente.evaluate("entregas.length === 2")
        pendiente.evaluate("""() => {
            window.dispatchEvent(new Event('blur'));
            window.dispatchEvent(new Event('focus'));
        }""")
        pendiente.wait_for_function("entregas.length === 3")
        pendiente.evaluate("(datos) => entregas[2].resolve({ ok:true, status:200, json:async()=>datos })",
                           respuesta([aviso(titulo="Otra cuenta")], cuenta="B"))
        expect(insignia(pendiente)).to_be_hidden()
        expect(campana(pendiente)).to_have_accessible_name("Notificaciones")
        expect(panel(pendiente).locator("li")).to_have_count(0)
        pendiente.close()

        # Simula una entrega tardía que ignora .abort() para verificar la protección por orden.
        page = ctx.new_page()
        datos = preparar(page)
        page.add_init_script("""window.entregas = []; const original = window.fetch;
        window.fetch = (url, options) => url === '/panel/notificaciones'
          ? new Promise((resolve) => window.entregas.push({resolve, signal: options.signal}))
          : original(url, options);""")
        page.goto(origin, wait_until="networkidle")
        abrir(page)
        expect(panel(page)).to_contain_text("Consultando tus avisos")
        page.keyboard.press("Escape")
        assert page.evaluate("entregas[0].signal.aborted")
        abrir(page)
        page.evaluate("(datos) => entregas[1].resolve({ ok:true, status:200, json:async()=>datos })",
                      respuesta([aviso(titulo="Respuesta actual")]))
        expect(panel(page)).to_contain_text("Respuesta actual")
        page.evaluate("(datos) => entregas[0].resolve({ ok:true, status:200, json:async()=>datos })",
                      respuesta([aviso(titulo="Respuesta anterior")]))
        expect(panel(page)).not_to_contain_text("Respuesta anterior")
        expect(panel(page)).to_contain_text("Respuesta actual")
        page.evaluate("""() => {
          const f = document.createElement('form'); f.method='post'; f.action='/logout';
          document.body.append(f); f.addEventListener('submit', e=>e.preventDefault());
          f.requestSubmit();
        }""")
        expect(panel(page)).to_be_hidden()
        expect(campana(page)).to_have_accessible_name("Notificaciones")
        page.close()

        demo = ctx.new_page()
        preparar(demo, "demo", inicial=json.loads((work / "4b2-endpoint-a.json").read_text(encoding="utf-8")))
        demo.goto(origin, wait_until="networkidle")
        abrir(demo)
        expect(campana(demo)).to_have_accessible_name("Notificaciones, 3 avisos vigentes")
        expect(panel(demo)).to_contain_text("Aviso institucional de este entorno de demostración.")
        assert demo.evaluate("document.documentElement.scrollWidth <= innerWidth")
        comprobar_contraste(demo)
        panel(demo).screenshot(path=str(work / "4b2-campana-escritorio.png"))
        demo.close()

        mov = browser.new_page(viewport={"width": 320, "height": 650}, reduced_motion="reduce")
        datos = preparar(mov, "B", oscura=True, inicial=respuesta(
            [aviso(i, titulo=f"Carga académica · caso de prueba {i}") for i in range(1, 10)], cuenta="B"))
        mov.goto(origin, wait_until="networkidle")
        abrir(mov)
        expect(campana(mov)).to_have_accessible_name("Notificaciones, 9 avisos vigentes")
        assert mov.evaluate("document.documentElement.scrollWidth <= innerWidth")
        cont = mov.locator(".panel-avisos__contenido")
        assert cont.evaluate("(el) => el.scrollHeight > el.clientHeight")
        assert campana(mov).bounding_box()["height"] >= 44
        assert panel(mov).get_by_role("button", name="Cerrar notificaciones").bounding_box()["height"] >= 44
        assert not datos.get("errors"), datos.get("errors")
        comprobar_contraste(mov)
        mov.screenshot(path=str(work / "4b2-campana-movil.png"))
        mov.set_viewport_size({"width": 640, "height": 900})
        mov.evaluate("document.documentElement.style.zoom = '200%'")
        expect(panel(mov).get_by_role("link").first).to_be_visible()
        assert mov.evaluate("document.documentElement.scrollWidth <= document.documentElement.clientWidth")
        mov.close()
        colores = json.loads((work / "4b2-colores.json").read_text(encoding="utf-8"))
        assert len(colores) == 10
        for oscuro in (False, True):
            for color in colores:
                tema = ctx.new_page()
                preparar(tema, oscura=oscuro, inicial=respuesta([aviso()]), color=color)
                tema.goto(origin, wait_until="domcontentloaded")
                abrir(tema)
                expect(insignia(tema)).to_be_visible()
                comprobar_contraste(tema)
                tema.close()
        ctx.close()

        if opciones.comparar_con:
            for tema, ancho in (("claro", 1280), ("oscuro", 1280), ("claro", 320), ("oscuro", 320)):
                pantalla = "escritorio" if ancho == 1280 else "movil"
                for etapa, usuario in (("antes", "anterior"), ("despues", "consulta-inicial")):
                    for cantidad in (0, 1, 3):
                        caso = browser.new_page(viewport={"width": ancho, "height": 650})
                        avisos = [aviso(i, titulo=f"Aviso académico de prueba {i}") for i in range(1, cantidad + 1)]
                        preparar(caso, usuario, oscura=tema == "oscuro", inicial=respuesta(avisos))
                        caso.goto(origin, wait_until="networkidle")
                        if etapa == "despues" and cantidad == 3:
                            expect(insignia(caso)).to_be_visible()
                            caso.screenshot(path=str(work / f"consulta-inicial-{pantalla}-{tema}.png"),
                                            clip={"x": 0, "y": 0, "width": ancho, "height": 144})
                        abrir(caso)
                        expect(panel(caso).locator("li")).to_have_count(cantidad)
                        if cantidad == 0:
                            expect(panel(caso)).to_contain_text("No tienes avisos vigentes")
                            if etapa == "antes":
                                expect(insignia(caso)).to_be_visible()
                                expect(insignia(caso)).to_have_text("0")
                            else:
                                expect(insignia(caso)).to_be_hidden()
                        else:
                            expect(insignia(caso)).to_be_visible()
                            expect(insignia(caso)).to_have_text(str(cantidad))
                        caso.screenshot(path=str(work / f"{etapa}-{pantalla}-{tema}-{cantidad}.png"),
                                        clip={"x": 0, "y": 0, "width": ancho, "height": 560})
                        caso.close()
    finally:
        browser.close()

print("Chrome/Playwright: consulta inicial única, concurrencia, indicador, ámbito, sesión, foco, contraste, móvil de 320 px y ampliación CSS del 200 %.")
print(f"Capturas y fixtures sintéticos: {work}")
