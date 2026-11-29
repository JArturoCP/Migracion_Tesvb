<?php

/*
 * /auditorias/lider_acciones (auditorias/lider_acciones.blade.php) en modo claro y oscuro.
 * La vista usa clases tw: y CSS propio: cada fondo, borde o texto claro debe traer su variante tw:dark:,
 * el encabezado azul de cada auditoría lleva texto blanco (antes gris oscuro, ilegible) y el CSS propio
 * tiene reglas .dark para sus fondos fijos.
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\Support\EscenariosPanel;

beforeEach(function () {
    EscenariosPanel::crearEsquema();
    $this->withoutVite();
    $this->actingAs(EscenariosPanel::preparar('docente', []));
    foreach (['aud_plan_acciones' => ['id_responsable', 'tipo'], 'aud_evidencias' => ['id_evidencia']] as $tabla => $columnas) {
        if (! Schema::hasTable($tabla)) {
            Schema::create($tabla, function (Blueprint $t) use ($columnas) {
                $t->increments('id');
                foreach ($columnas as $c) {
                    $t->integer($c)->nullable();
                }
                $t->string('descripcion')->nullable();
                $t->timestamp('deleted_at')->nullable();
            });
        }
    }
});

function vistaLiderAcciones(): string
{
    $accion = fn (int $id, int $estado, string $categoria) => (object) [
        'id_responsable' => $id, 'clave_nota' => "CLV-00$id", 'responsable_nombre' => 'Responsable de prueba',
        'reporte_auditor' => 'Reporte del auditor', 'observaciones_auditor' => null, 'requiere_accion' => 1,
        'requiere_correccion' => 0, 'id_clasificacion' => $categoria === 'NC' ? 1 : 2, 'estado' => $estado,
        'estado_cierre' => null, 'analisis' => 'Análisis', 'accion_correctiva' => 'Acción', 'causa_raiz' => 'Causa',
        'actualizacion_riesgos' => 0, 'valor_actr' => null, 'cambios_sistema' => 0, 'valor_cambios' => null,
        'observaciones_lider' => 'Corregir', 'punto_proceso' => 'Punto 1', 'total_acciones_plan' => 0,
        'situacion' => 'Sin atender',
    ];

    return view('auditorias.lider_acciones', [
        'acciones' => collect(),
        'accionesAgrupadas' => collect(['AUD-01' => ['NC' => collect([$accion(1, 3, 'NC'), $accion(2, 7, 'NC')]), 'OM' => collect([$accion(3, 6, 'OM')])]]),
        'sinAtenderAgrupadas' => collect(['AUD-01' => ['NC' => collect([$accion(4, 3, 'NC')]), 'OM' => collect()]]),
        'asignadasSinAtender' => collect(), 'ncSinAtender' => collect(), 'omSinAtender' => collect(),
        'esLiderActivo' => true, 'moduloAccionesCerrado' => false,
    ])->render();
}

it('cada color claro de la vista trae su variante para el modo oscuro', function () {
    $html = vistaLiderAcciones();

    // pares "clase clara" => "variante oscura que debe ir en el mismo atributo class"
    $pares = [
        'tw:bg-white' => 'tw:dark:bg-', 'tw:bg-gray-50' => 'tw:dark:bg-', 'tw:bg-gray-100' => 'tw:dark:bg-',
        'tw:bg-green-50' => 'tw:dark:bg-', 'tw:bg-red-50' => 'tw:dark:bg-', 'tw:bg-amber-50' => 'tw:dark:bg-',
        'tw:bg-sky-50' => 'tw:dark:bg-', 'tw:bg-brand-50' => 'tw:dark:bg-',
        'tw:text-gray-800' => 'tw:dark:text-', 'tw:text-gray-700' => 'tw:dark:text-', 'tw:text-gray-500' => 'tw:dark:text-',
        'tw:border-gray-200' => 'tw:dark:border-', 'tw:border-gray-300' => 'tw:dark:border-',
    ];
    // solo el contenido de la vista (el <body> del layout cambia a oscuro con Alpine)
    $region = \Tests\Support\CompararVistas::region($html, '//*[contains(@class, "lider-nc-container")]');
    preg_match_all('/class="([^"]*)"/', $region->ownerDocument->saveHTML($region), $clases);
    $sinVariante = [];
    foreach ($clases[1] as $clase) {
        $tokens = preg_split('/\s+/', $clase);
        foreach ($pares as $clara => $oscura) {
            if (in_array($clara, $tokens, true) && ! str_contains($clase, $oscura)) {
                $sinVariante[] = "$clara en: $clase";
            }
        }
    }

    expect($sinVariante)->toBe([])
        ->and($html)->not->toContain('style="color:blue')
        // la tabla de seguimiento, los modales y el select de evaluación sí se dibujaron
        ->toContain('lider-acciones-table')->toContain('modalDetalle1')->toContain('modalObsLider2')->toContain('name="estado"');
});

it('el encabezado de cada auditoría usa el estilo de tarjeta del panel (sin azul fijo) en ambos modos', function () {
    $html = vistaLiderAcciones();

    expect($html)->toMatch('/class="auditoria-heading[^"]*tw:bg-gray-50[^"]*tw:dark:bg-white\/\[0\.03\][^"]*"[^>]*>\s*<h3 class="[^"]*tw:text-gray-800 tw:dark:text-white\/90/')
        ->not->toMatch('/#(1f4e79|173b5c|257fb0|163a5a|2f97ce|337ab7|d9edf7)\b/i')
        ->toContain('.dark .reporte-auditor-scroll')
        ->toContain('.dark .seccion-auditoria')
        ->toContain('.dark .seccion-sin-atender .seccion-auditoria-header')
        ->toContain('.dark .seccion-seguimiento .seccion-auditoria-header')
        ->toContain('.dark .auditoria-heading:hover');
});

it('la pestaña del navegador tiene título', function () {
    $this->get('/auditorias/lider_acciones')->assertOk()->assertSee('<title>Acciones de responsables', false);
});

it('revisar acciones: cada color claro trae su variante oscura y la pestaña tiene título', function () {
    $asignacion = (object) [
        'id_responsable' => 9,
        'personal' => (object) ['nombre' => 'Persona de prueba'],
        'responsable' => (object) ['id_responsable' => 9, 'requiere_accion' => 1, 'requiere_correccion' => 1, 'estado' => 5,
            'analisis' => null, 'accion_correctiva' => null, 'causa_raiz' => null, 'actualizacion_riesgos' => 0,
            'valor_actr' => null, 'cambios_sistema' => 0, 'valor_cambios' => null],
    ];
    $html = view('auditorias.revisar_acciones', ['asignaciones' => collect([$asignacion])])->render();
    $region = \Tests\Support\CompararVistas::region($html, '//*[@data-panel-contenido]');
    preg_match_all('/class="([^"]*)"/', $region->ownerDocument->saveHTML($region), $clases);
    $pares = ['tw:bg-white' => 'tw:dark:bg-', 'tw:bg-gray-50' => 'tw:dark:bg-', 'tw:bg-sky-50' => 'tw:dark:bg-',
        'tw:text-gray-800' => 'tw:dark:text-', 'tw:text-gray-700' => 'tw:dark:text-', 'tw:border-gray-200' => 'tw:dark:border-',
        'tw:border-gray-300' => 'tw:dark:border-'];
    $sinVariante = [];
    foreach ($clases[1] as $clase) {
        foreach ($pares as $clara => $oscura) {
            if (in_array($clara, preg_split('/\s+/', $clase), true) && ! str_contains($clase, $oscura)) {
                $sinVariante[] = "$clara en: $clase";
            }
        }
    }

    expect($sinVariante)->toBe([])
        ->and($html)->toContain('<title>Acciones asignadas')->toContain('name="estado"')->toContain('modal-rechazo-9');
});
