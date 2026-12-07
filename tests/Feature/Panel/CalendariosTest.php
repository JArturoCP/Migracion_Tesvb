<?php

/*
 * Un solo calendario en todo el sistema: resources/js/fechas.js (flatpickr en español). Las pantallas que llaman
 * $(...).datepicker() lo usan a través de public/js/panel/datepicker-compat.js; bootstrap-datepicker ya no se carga.
 */

use Illuminate\Support\Facades\File;

it('ninguna vista ni layout carga bootstrap-datepicker', function () {
    $conPlugin = collect(File::allFiles(resource_path('views')))
        ->filter(fn ($archivo) => preg_match('#bootstrap-datepicker[\w.-]*\.(js|css)#', $archivo->getContents()))
        ->map(fn ($archivo) => $archivo->getRelativePathname())
        ->values()->all();

    expect($conPlugin)->toBe([]);
});

it('ninguna vista ni layout carga pickadate (selector de hora)', function () {
    $conPlugin = collect(File::allFiles(resource_path('views')))
        ->filter(fn ($archivo) => preg_match('#/js/picker(\.time)?\.js|css/themes/default(\.time)?\.css#', $archivo->getContents()))
        ->map(fn ($archivo) => $archivo->getRelativePathname())
        ->values()->all();

    expect($conPlugin)->toBe([]);
});

it('las vistas que usan .pickatime() cargan el adaptador de la hora estándar', function () {
    $sinRecurso = collect(File::allFiles(resource_path('views')))
        ->filter(function ($archivo) {
            $texto = $archivo->getContents();

            return str_contains($texto, '.pickatime(') && str_contains($texto, '@extends')
                && ! preg_match("/'(pickatime|selectorHora)'\\s*=>\\s*true|layouts\\.app|layout_ingles/", $texto);
        })
        ->map(fn ($archivo) => $archivo->getRelativePathname())
        ->values()->all();

    expect($sinRecurso)->toBe([]);
});

it('las vistas que usan .datepicker() cargan el adaptador del calendario estándar', function () {
    $recursos = File::get(resource_path('views/partials/panel/recursos_app.blade.php'));
    expect($recursos)->toContain('js/panel/datepicker-compat.js');

    foreach (['layouts/app.blade.php', 'ingles/inicio_ingles/partials/cabeza.blade.php'] as $layout) {
        expect(File::get(resource_path('views/'.$layout)))->toContain('js/panel/datepicker-compat.js');
    }

    // Toda página que inicializa .datepicker() pide el recurso (o usa un layout que ya lo trae).
    $sinRecurso = collect(File::allFiles(resource_path('views')))
        ->filter(function ($archivo) {
            $texto = $archivo->getContents();

            return str_contains($texto, '.datepicker(') && str_contains($texto, '@extends')
                && ! preg_match("/'datepicker'\\s*=>\\s*true|layouts\\.app|layout_ingles/", $texto);
        })
        ->map(fn ($archivo) => $archivo->getRelativePathname())
        ->values()->all();

    expect($sinRecurso)->toBe([]);
});

it('el adaptador traduce las opciones de bootstrap-datepicker al calendario estándar', function () {
    $adaptador = File::get(public_path('js/panel/datepicker-compat.js'));
    $fechas = File::get(resource_path('js/fechas.js'));

    expect($adaptador)->toContain('data-flatpickr-date', 'data-flatpickr-dias-inhabiles', "'changeDate'", "'setStartDate'", "'setEndDate'", "'getDate'")
        ->and($fechas)->toContain('data-flatpickr-dias-inhabiles', "input.hasAttribute('data-datepicker-compat')")
        ->and($fechas)->not->toContain(".input-daterange, [data-provide=datepicker]");
});
