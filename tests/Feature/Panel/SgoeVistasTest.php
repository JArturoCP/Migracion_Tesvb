<?php

/*
 * SGOE (resources/views/sgoe) con el diseño del panel. Versión anterior: tests/Fixtures/vistas_antes/sgoe.
 * - /sgoe/inicio ya no es una página Bootstrap aparte con su propia barra (menu_sgoe): va dentro del
 *   marco del panel y conserva el acceso a Documentación.
 * - /sgoe/documentacion muestra los mismos procedimientos, formatos y lista maestra, con los mismos
 *   enlaces a los archivos y las mismas tablas para DataTables.
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Tests\Support\CompararVistas;
use Tests\Support\EscenariosPanel;

beforeEach(function () {
    EscenariosPanel::crearEsquema();
    $this->withoutVite();
    View::addNamespace('antes', base_path('tests/Fixtures/vistas_antes'));
    $this->actingAs(EscenariosPanel::preparar('docente', []));

    Schema::create('ri_proceso', function (Blueprint $t) {
        $t->increments('id_proceso');
        $t->string('clave')->nullable();
        $t->string('des_proceso')->nullable();
        $t->string('url')->nullable();
    });
    Schema::create('ri_formatos', function (Blueprint $t) {
        $t->increments('id_formato');
        $t->string('clave')->nullable();
        $t->string('des_formato')->nullable();
        $t->string('url')->nullable();
    });
});

function sembrarSgoe(): void
{
    DB::table('ri_proceso')->insert([
        ['clave' => 'TESVB-P-01', 'des_proceso' => 'Control de documentos', 'url' => 'sgoe/procedimientos/p01.pdf'],
        ['clave' => 'TESVB-P-02', 'des_proceso' => 'Auditorías internas', 'url' => ''],
        ['clave' => '15', 'des_proceso' => 'Proceso interno con clave numérica', 'url' => 'sgoe/oculto.pdf'],
    ]);
    DB::table('ri_formatos')->insert([
        ['clave' => 'TESVB-F-01', 'des_formato' => 'Solicitud de cambio', 'url' => 'sgoe/formatos/f01.docx'],
        ['clave' => 'TESVB-F-02', 'des_formato' => 'Lista de asistencia', 'url' => ''],
    ]);
}

/** Celdas (texto) y enlaces de las tablas del contenido. */
function tablasSgoe(DOMElement $raiz): array
{
    $xpath = new DOMXPath($raiz->ownerDocument);
    $celdas = $enlaces = [];
    foreach ($xpath->query('.//table//td', $raiz) as $td) {
        $celdas[] = trim(preg_replace('/\s+/u', ' ', $td->textContent));
    }
    foreach ($xpath->query('.//table//a', $raiz) as $a) {
        $enlaces[] = [$a->getAttribute('href'), $a->getAttribute('target')];
    }

    return [$celdas, $enlaces];
}

it('el inicio del SGOE se abre dentro del panel con el acceso a la documentación', function () {
    $html = $this->get('/sgoe/inicio')->assertOk()->assertViewIs('sgoe.inicio')->getContent();

    expect($html)->toContain('data-panel-marco')->toContain('data-panel-contenido')
        ->toContain('data-sgoe-inicio')->toContain('data-sgoe-menu')
        ->toContain('href="' . url('/sgoe/documentacion') . '"')
        ->toContain(url('/sgoe/documentacion') . '#uno')
        ->toContain(url('/sgoe/documentacion') . '#dos')
        ->toContain(url('/sgoe/documentacion') . '#tres')
        // ya no es la página Bootstrap con su propia barra
        ->not->toContain('navbar-default')->not->toContain('/css/app.css')->not->toContain('id="app-navbar-collapse"');

    // el menú anterior solo ofrecía Documentación (y Salir, que está en el header del panel)
    $viejo = view('antes::sgoe.inicio')->render();
    expect($viejo)->toContain('href="' . url('/sgoe/documentacion') . '"');
    preg_match_all('#href="([^"]*/sgoe/[^"]*)"#', $viejo, $m);
    foreach (array_unique($m[1]) as $url) {
        expect($html)->toContain('href="' . $url . '"');
    }
});

it('la documentación muestra los mismos procedimientos, formatos y archivos que antes', function () {
    sembrarSgoe();
    $respuesta = $this->get('/sgoe/documentacion')->assertOk()->assertViewIs('sgoe.ejemplo');
    $nuevo = $respuesta->getContent();
    $datos = $respuesta->original->getData();
    View::flushState();
    $viejo = view('antes::sgoe.ejemplo', ['pro_ver' => $datos['pro_ver']])->render();

    $a = CompararVistas::region($viejo, '//*[@data-panel-contenido]');
    $b = CompararVistas::region($nuevo, '//*[@data-panel-contenido]');
    [$celdasViejas, $enlacesViejos] = tablasSgoe($a);
    [$celdasNuevas, $enlacesNuevos] = tablasSgoe($b);

    expect($celdasNuevas)->toBe($celdasViejas)
        ->and(array_map(fn ($e) => $e[0], $enlacesNuevos))->toBe(array_map(fn ($e) => $e[0], $enlacesViejos))
        ->and(array_unique(array_map(fn ($e) => $e[1], $enlacesNuevos)))->toBe(['_blank'])
        ->and($celdasNuevas)->toContain('TESVB-P-01', 'Control de documentos', 'No hay documento', 'Solicitud de cambio')
        ->and($celdasNuevas)->not->toContain('Proceso interno con clave numérica')
        ->and($nuevo)->toContain(asset('sgoe/procedimientos/p01.pdf'))->toContain(asset('sgoe/formatos/f01.docx'))
        ->toContain('http://177.244.44.86/SGOE/lista_sgoe.pdf');

    // mismas tablas para DataTables, pestañas del panel y sin estilos en línea ni <br> de relleno
    expect($nuevo)->toContain('id="autorizar_escolares"')->toContain('id="rechazados_escolares"')
        ->toContain("$('#autorizar_escolares').DataTable()")->toContain("$('#rechazados_escolares').DataTable()")
        ->toContain('class="tw-pestanas')->toMatch('/href="#dos"\s+data-toggle="tab"/')
        ->and(substr_count($nuevo, 'id="rechazados_escolares"'))->toBe(1);
    $contenido = $b->ownerDocument->saveHTML($b);
    expect($contenido)->not->toContain('style="background')->not->toContain('</br>')->not->toContain('<br>');
});

it('la documentación sin registros muestra estados vacíos y conserva la lista maestra', function () {
    $html = $this->get('/sgoe/documentacion')->assertOk()->getContent();

    expect($html)->toContain('Sin procedimientos')->toContain('Sin formatos')
        ->toContain('http://177.244.44.86/SGOE/lista_sgoe.pdf')
        ->not->toContain('id="autorizar_escolares"');
});
