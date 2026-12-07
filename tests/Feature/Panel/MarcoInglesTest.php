<?php

/*
 * Layout de Inglés (ingles/inicio_ingles/layout_ingles.blade.php):
 * - sin sesión: el mismo HTML que antes (tests/Fixtures/vistas_antes/ingles/inicio_ingles/layout_ingles);
 * - con sesión: dentro del marco del panel con el mismo <head> (mismos CSS y JS) y el mismo contenido.
 */

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Tests\Support\BalanceHtml;
use Tests\Support\CompararVistas;
use Tests\Support\EscenariosPanel;

beforeEach(function () {
    EscenariosPanel::crearEsquema();
    $this->withoutVite();
    View::addNamespace('antes', base_path('tests/Fixtures/vistas_antes'));
});

function renderIngles(string $layout): string
{
    View::flushState();

    return Blade::render("@extends('$layout')\n@section('title', 'Prueba')\n@section('content')\n<div id=\"contenido_ingles\">CONTENIDO DEL MODULO</div>\n@endsection\n@section('scripts')\n<script>var scripts_ingles = 1;</script>\n@endsection");
}

it('sin sesión el layout de Inglés produce el mismo HTML que antes', function () {
    $normalizar = fn ($h) => trim(preg_replace('/\s+/', ' ', $h));

    // Lo único nuevo es lo que se añadió a propósito al <head> de todas las pantallas: favicon,
    // tipografía (layouts/tipografia) y la carga diferida de Flatpickr (layouts/fechas); además
    // bootstrap-datepicker se cambió por el adaptador del calendario estándar (js/panel/datepicker-compat.js),
    // y las alertas toman el tema del panel (css/tesvb-alertas.css).
    $nuevo = $normalizar(renderIngles('ingles.inicio_ingles.layout_ingles'));
    $sinAgregados = preg_replace([
        '#\s*<link rel="icon"[^>]*>#',
        '#\s*<!-- Tipografía accesible.*?tesvb-typography\.css[^>]*>#su',
        '#\s*<template id="tesvb-fechas-recursos">.*?</template>\s*<script>.*?</script>#s',
        '#\s*<script src="[^"]*js/panel/datepicker-compat\.js[^"]*"></script>#',
        '#\s*<script src="[^"]*js/panel/hora-compat\.js[^"]*"></script>#',
        '#\s*<link rel="stylesheet" href="[^"]*css/tesvb-alertas\.css[^"]*">#',
    ], '', $nuevo);
    // bootstrap-datepicker y pickadate se sustituyeron por los adaptadores del calendario y la hora estándar
    $sinDatepicker = fn ($h) => preg_replace([
        '#\s*<(link|script)[^>]*bootstrap-datepicker[^>]*>(</script>)?#',
        '#\s*<link[^>]*css/themes/default(\.time)?\.css[^>]*>#',
        '#\s*<script[^>]*js/(picker|picker\.time|legacy)\.js[^>]*></script>#',
    ], '', $h);

    expect($nuevo)->toContain('tesvb-typography.css')
        ->toContain('id="tesvb-fechas-recursos"')
        ->toContain('js/panel/datepicker-compat.js')
        ->toContain('js/panel/hora-compat.js')
        ->and($sinAgregados)->toBe($sinDatepicker($normalizar(renderIngles('antes::ingles.inicio_ingles.layout_ingles'))));
});

it('con sesión muestra Inglés dentro del marco con los mismos recursos y contenido', function () {
    $this->actingAs(EscenariosPanel::preparar('alumno', ['semestre' => 3]));
    session(['periodo_ingles' => 12, 'nombre_periodo_ingles' => 'INGLÉS AGOSTO 2026-ENERO 2027']);

    $nuevo = renderIngles('ingles.inicio_ingles.layout_ingles');
    $viejo = renderIngles('antes::ingles.inicio_ingles.layout_ingles');

    // menu_ingles original deja <li> que cierra su </ul> (cierre implícito válido en HTML)
    expect(array_values(array_filter(BalanceHtml::errores($nuevo), fn ($e) => ! preg_match('#^<li> de la línea \d+ sin cerrar \(lo cierra </(ul|li)>#', $e))))->toBe([])
        ->and($nuevo)->toContain('data-panel-marco')
        ->toContain('data-panel-menu')
        ->toContain('x-ignore')
        ->toContain('CONTENIDO DEL MODULO')
        ->toContain('var scripts_ingles = 1;')
        ->toContain('Cambiar entre modo claro y oscuro') // modo oscuro en todas las pantallas (en el marco solo sidebar y header)
        // el menú de inglés no se repite dentro del marco: sus opciones están en el sidebar y el periodo en el header
        ->not->toContain('id="myNavbar"')
        ->toContain('Inicio de Inglés')
        ->toContain('data-panel-ingles-periodo');
    expect($viejo)->toContain('id="myNavbar"');

    // todos los CSS y JS del <head> original siguen cargándose
    preg_match('#<head>(.*?)</head>#s', $viejo, $cabeza);
    // (bootstrap-datepicker se sustituyó por el adaptador del calendario estándar)
    foreach (CompararVistas::recursos($cabeza[1]) as $recurso) {
        if (str_contains($recurso, 'bootstrap-datepicker') || preg_match('#themes/default(\.time)?\.css|js/(picker|picker\.time|legacy)\.js#', $recurso)) {
            continue;
        }
        expect($nuevo)->toContain($recurso);
    }
    expect($nuevo)->toContain('js/panel/datepicker-compat.js')->toContain('js/panel/hora-compat.js');
});

it('aplica el tema al pie compartido y conserva el contenido Bootstrap del marco', function () {
    $this->actingAs(EscenariosPanel::preparar('ingles', []));
    $html = renderIngles('ingles.inicio_ingles.layout_ingles');

    $cabeza = CompararVistas::region($html, '//head');
    $contenido = CompararVistas::region($html, '//*[@data-panel-contenido-modulo]');
    $xpath = new DOMXPath($contenido->ownerDocument);

    expect($cabeza->textContent)->toContain("localStorage.getItem('darkMode')")
        ->and($html)->toContain("localStorage.setItem('darkMode'")
        ->and($xpath->query('./*[@class="tesvb-contenido"]//*[contains(@class, "tw:dark:")]', $contenido)->length)->toBe(0)
        ->and($xpath->query('./footer[@data-panel-pie and contains(@class, "tw:dark:bg-gray-900")]', $contenido)->length)->toBe(1)
        ->and($xpath->query('./footer/p', $contenido)->length)->toBe(3)
        ->and($xpath->query('./footer', $contenido)->item(0)->textContent)->toContain('Algunos Derechos Reservados 2011 Gobierno del Estado de México');
});
