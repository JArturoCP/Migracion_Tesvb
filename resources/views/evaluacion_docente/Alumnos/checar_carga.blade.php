@extends('layouts.panel')
@section('title', 'Inicio')
@include('partials.panel.recursos_app', ['validacion' => true])
@push('styles')
<style>
    .carga-academica {
        --carga-superficie: #fff;
        --carga-encabezado: var(--tw-color-gray-100);
        --carga-alterna: var(--tw-color-gray-50);
        --carga-hover: var(--tw-color-gray-100);
        --carga-borde: var(--tw-color-gray-200);
        --carga-texto: var(--tw-color-gray-700);
        --carga-titulo: var(--tw-color-gray-800);
        --carga-orden: var(--tw-color-gray-600);
        --carga-foco: #465fff;
    }

    .dark .carga-academica {
        --carga-superficie: #151e2d;
        --carga-encabezado: var(--tw-color-gray-800);
        --carga-alterna: #1a2535;
        --carga-hover: #283548;
        --carga-borde: var(--tw-color-gray-700);
        --carga-texto: var(--tw-color-gray-300);
        --carga-titulo: var(--tw-color-gray-100);
        --carga-orden: var(--tw-color-gray-300);
        --carga-foco: #a4bcfd;
    }

    .carga-academica .estado-success { --estado-fondo: #ecfdf3; --estado-texto: #05603a; --estado-borde: #70c69b; }
    .carga-academica .estado-error { --estado-fondo: #fff1f0; --estado-texto: #9b1c1c; --estado-borde: #e9918b; }
    .carga-academica .estado-warning { --estado-fondo: #fffaeb; --estado-texto: #85490e; --estado-borde: #dba85f; }
    .carga-academica .estado-info { --estado-fondo: #eff8ff; --estado-texto: #1849a9; --estado-borde: #84adf4; }

    .dark .carga-academica .estado-success { --estado-fondo: #102b23; --estado-texto: #a6f4c5; --estado-borde: #398e68; }
    .dark .carga-academica .estado-error { --estado-fondo: #3b1c24; --estado-texto: #fda29b; --estado-borde: #a34b52; }
    .dark .carga-academica .estado-warning { --estado-fondo: #342619; --estado-texto: #fedf89; --estado-borde: #a67939; }
    .dark .carga-academica .estado-info { --estado-fondo: #172a43; --estado-texto: #b2ddff; --estado-borde: #5077a8; }

    .carga-academica .carga-alerta,
    .carga-academica .panel-autorizacion {
        margin-top: 25px;
        box-shadow: 0 3px 12px rgb(0 0 0 / 0.12);
    }

    .carga-academica .carga-alerta p { line-height: 1.7; }

    .carga-academica :is(.carga-aviso, .icono-estado, .carga-etiqueta, .mensaje-validacion) {
        background-color: var(--estado-fondo);
        color: var(--estado-texto);
    }

    .carga-academica .mensaje-validacion {
        margin: 1rem 0;
        padding: 0.75rem 1rem;
        border-inline-start: 3px solid var(--estado-borde);
        border-radius: 0.5rem;
        text-align: start;
        overflow-wrap: anywhere;
    }

    .carga-academica .icono-estado {
        display: grid;
        place-items: center;
        width: 3rem;
        height: 3rem;
        margin: 0 auto 0.75rem;
        border-radius: 50%;
        font-size: 1.5rem;
    }

    .carga-academica .carga-aviso {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem 1rem;
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--estado-borde);
        border-radius: 0.75rem;
    }

    .carga-academica .carga-aviso-titulo {
        display: flex;
        flex: 1 1 auto;
        align-items: center;
        gap: 0.625rem;
    }

    .carga-academica .carga-aviso svg { flex: none; }
    .carga-academica .carga-aviso p { margin: 0; }

    .carga-academica .carga-impresion {
        display: inline-flex;
        border: 1px solid var(--estado-borde);
        border-radius: 0.5rem;
    }

    .carga-academica .carga-impresion :is(a, button) {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-width: 2.75rem;
        min-height: 2.75rem;
        padding-inline: 0.75rem;
        color: inherit;
        font-weight: 600;
    }

    .carga-academica .carga-impresion a + a { border-inline-start: 1px solid var(--estado-borde); }
    .carga-academica .carga-impresion a:hover { text-decoration: underline; }
    .carga-academica .carga-impresion button:disabled { cursor: not-allowed; }

    .carga-academica .carga-tabla {
        width: 100%;
        min-width: 0;
        overflow-x: auto;
        background-color: var(--carga-superficie);
        border: 1px solid var(--carga-borde);
        border-radius: 0.75rem;
    }

    .carga-academica .carga-tabla:has(.tesvb-dt-scroll) { overflow: hidden; }

    .carga-academica .carga-tabla-ayuda { display: none; }

    @media (max-width: 800px) {
        .carga-academica .carga-tabla-ayuda {
            display: block;
            margin: 0;
            padding: 0.5rem 0.875rem;
            border-block-end: 1px solid var(--carga-borde);
            color: var(--carga-texto);
            font-size: 0.875rem;
        }
    }

    /* Las reglas compartidas de DataTables distinguen th y td, incluso dentro de tbody. */
    .tw-modulo .carga-academica .carga-tabla table.carga-materias {
        min-width: 47rem;
        border-block: 0;
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > :is(thead, tbody) > tr > :is(th, td) {
        min-width: 0;
        padding: 0.75rem 0.875rem;
        border: 0;
        border-block-end: 1px solid var(--carga-borde);
        color: var(--carga-texto);
        background-color: var(--carga-superficie);
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > thead > tr > th {
        color: var(--carga-titulo);
        background-color: var(--carga-encabezado);
        font-size: inherit;
        font-weight: 600;
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > tbody > tr:nth-child(odd) > :is(th, td) {
        background-color: var(--carga-superficie);
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > tbody > tr:nth-child(even) > :is(th, td) {
        background-color: var(--carga-alterna);
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > tbody > tr:is(:hover, :focus-within) > :is(th, td),
    .tw-modulo .carga-academica .carga-tabla .carga-materias > thead th[tabindex]:is(:hover, :focus-visible) {
        background-color: var(--carga-hover);
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > tbody > tr.carga-total > :is(th, td) {
        border-block-start: 2px solid var(--carga-borde);
        background-color: var(--carga-encabezado);
        color: var(--carga-titulo);
        font-weight: 600;
    }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > tbody > tr:last-child > :is(th, td) { border-block-end: 0; }
    .carga-academica .carga-materias td p { margin: 0; }
    .carga-academica .carga-materias td p + p { margin-top: 0.25rem; }
    .carga-academica .carga-materias > tbody > .carga-total > th { font-size: inherit; }

    .tw-modulo .carga-academica .carga-tabla .carga-materias > thead th[tabindex] { padding-inline-end: 1.75rem; }
    .tw-modulo .carga-academica .carga-tabla .carga-materias > thead th[tabindex]::after { color: var(--carga-orden); }
    .tw-modulo .carga-academica .carga-tabla .carga-materias > thead th[aria-sort]::after {
        color: var(--tema-visual-link, var(--carga-orden));
    }

    .tw-modulo .carga-academica :is(.carga-tabla, .tesvb-dt-scroll, .carga-materias th, .carga-tabla :is(a, button), .carga-impresion a):focus-visible {
        outline: 2px solid var(--carga-foco);
        outline-offset: -3px;
    }
</style>
@endpush

@section('content')
<div class="tw-pantalla carga-academica">

<?php
$ver_carga = session()->has('ver_carga') ? session()->has('ver_carga') : false;
$escolar = session()->has('escolar') ? session()->has('escolar') : false;
?>

<script>
    $(document).ready(function() {
        $(".carga-materias").on("init.dt", function () {
            // El panel crea el contenedor de desplazamiento al terminar el mismo evento.
            queueMicrotask(() => {
                const contenedor = this.parentElement;
                if (!contenedor.classList.contains("tesvb-dt-scroll")) return;

                const region = contenedor.closest(".carga-tabla");
                contenedor.tabIndex = 0;
                contenedor.setAttribute("role", "region");
                contenedor.setAttribute("aria-label", region.getAttribute("aria-label"));
                region.removeAttribute("tabindex");
                region.removeAttribute("role");
                region.removeAttribute("aria-label");
            });
        });

        $(".elimina").click(function() {
            var id = $(this).attr('id');
            $('#confirma_elimina').data('id', id);
            $('#modal_elimina').modal('show');
        });
        $(".editar_semestre").click(function() {
            var id_semestres_al = $(this).attr('id');
            $.get(
                "/servicios_escolares/actualizar_semestre_al/" + id_semestres_al,
                function(request) {
                    $("#contenedor_actualizar_estudiante").html(request);
                    $("#modal_actualizar_estudiante").modal('show');
                }
            );
        });
        $(".autorizar_semestre").click(function() {
            var id_semestres_al = $(this).attr('id');
            $.get(
                "/servicios_escolares/autorizar_semestre_al/" + id_semestres_al,
                function(request) {
                    $("#contenedor_autorizar_estudiante").html(request);
                    $("#modal_autorizar_estudiante").modal('show');
                }
            );
        });
        $("#aceptar").click(function(event) {
            event.preventDefault();
            $("#formupdate").submit();
        });
        $("#formupdate").validate({
            rules: {
                optradio: {
                    required: true,
                },
                obser: {
                    required: true,
                },
                estado: {
                    required: true,
                },
            },
        });
        $("#confirma_elimina").click(function(event) {
            var id_sit = $(this).data('id');
            $("#form_delete")
                .attr("action", "/checar_carga/" + id_sit);
            $("#form_delete").submit();
        });
        $("#optradio1").change(function() {
            $("#observacion").css("display", "none");
            $("#status").css("display", "inline");
        });
        $("#optradio2").change(function() {
            $("#observacion").css("display", "inline");
            $("#status").css("display", "none");
        });
        $("#guardar_actualizar_estudiante").click(function() {
            $("#form_guardar_mod_semestre").submit();
            $("#guardar_actualizar_estudiante").attr("disabled", true);
        });
        $("#guardar_autorizar_estudiante").click(function() {
            $("#form_autorizar_semestre").submit();
            $("#guardar_autorizar_estudiante").attr("disabled", true);
        });
        $("#guardar_agregar_semestre").click(function() {
            var id_periodo = $("#id_periodo").val();
            if (id_periodo != null) {
                var id_semestre = $("#id_semestre").val();
                if (id_semestre != null) {
                    $("#form_guardar_semestre").submit();
                    $("#guardar_agregar_semestre").attr("disabled", true);
                    swal({
                        position: "top",
                        type: "success",
                        title: "Registro exitoso",
                        showConfirmButton: false,
                        timer: 3500
                    });
                } else {
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona el semestre de ingreso",
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            } else {
                swal({
                    position: "top",
                    type: "error",
                    title: "Selecciona el periodo de ingreso del estudiante",
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });
</script>

<main class="tw:flex tw:flex-wrap tw:gap-y-4">

    {{-- ===================================================== --}}
    {{-- MODAL AUTORIZAR SEMESTRE --}}
    {{-- ===================================================== --}}

    <x-panel.modal id="modal_autorizar_estudiante" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="exampleModalLabel">

                <div class="tw:px-6 tw:pt-6 tw:pr-14">

                    

                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                        Autorizar registro del estudiante
                    </h4>

                </div>

                <div class="tw-modal-cuerpo">

                    <div id="contenedor_autorizar_estudiante"></div>

                    <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">

                        <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" data-dismiss="modal">

                            Cancelar

                        </button>

                        <button id="guardar_autorizar_estudiante" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap">

                            Aceptar

                        </button>

                    </div>

                </div>

            </x-panel.modal>

    {{-- ===================================================== --}}
    {{-- MODAL ACTUALIZAR SEMESTRE --}}
    {{-- ===================================================== --}}

    <x-panel.modal id="modal_actualizar_estudiante" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="exampleModalLabel">

                <div class="tw:px-6 tw:pt-6 tw:pr-14">

                    

                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                        Modificar registro del estudiante
                    </h4>

                </div>

                <div class="tw-modal-cuerpo">

                    <div id="contenedor_actualizar_estudiante"></div>

                    <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">

                        <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" data-dismiss="modal">

                            Cancelar

                        </button>

                        <button id="guardar_actualizar_estudiante" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap">

                            Aceptar

                        </button>

                    </div>

                </div>

            </x-panel.modal>

    {{-- ===================================================== --}}
    {{-- TITULO --}}
    {{-- ===================================================== --}}

    <x-panel.encabezado titulo="Ver carga académica" :migas="['Estudiantes' => null]" />

    {{-- ===================================================== --}}
    {{-- ALUMNO --}}
    {{-- ===================================================== --}}

    @if($usuario == 1)

    @if(isset($validaciones[0]))

    {{-- ============================================= --}}
    {{-- ESTADO 100 --}}
    {{-- ============================================= --}}

    @if($validaciones[0]->estado_validacion == 100)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-info-circle"></i>

                <strong>Nota importante</strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-info">

                    <i class="fa fa-check-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    ¡Carga académica enviada correctamente!
                </h4>

                <p>
                    Tu carga académica se encuentra en proceso de revisión
                    por el jefe de división.
                </p>

                <p>
                    Después será enviada a la Subdirección de Servicios Escolares.
                    Una vez aprobada, podrás imprimirla.
                </p>

                <span class="tw:inline-flex tw:items-center tw:rounded-full tw:px-2.5 tw:py-0.5 tw:text-xs tw:font-medium carga-etiqueta estado-info">
                    En proceso de revisión
                </span>

            </div>

        </div>

    </div>

    {{-- ============================================= --}}
    {{-- ESTADO 3 --}}
    {{-- ============================================= --}}

    @elseif($validaciones[0]->estado_validacion == 3)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-exclamation-triangle"></i>

                <strong>
                    Se requiere modificar tu carga
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-error">

                    <i class="fa fa-times-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    Tu carga académica tiene observaciones
                </h4>

                <p class="mensaje-validacion estado-error">
                    {{ $validaciones[0]->descripcion }}
                </p>

                <x-panel.alerta tipo="advertencia" class="tw:mb-4">

                    <i class="fa fa-lightbulb-o"></i>

                    Modifica tu carga académica de acuerdo con
                    la observación antes de volver a enviarla.

                </x-panel.alerta>

            </div>

        </div>

    </div>

    {{-- ============================================= --}}
    {{-- ESTADO 0 --}}
    {{-- ============================================= --}}

    @elseif($validaciones[0]->estado_validacion == 0)

    @if($creditoss == 1)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-ban"></i>

                <strong>
                    Carga académica no válida
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-error">

                    <i class="fa fa-exclamation-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    Has excedido el máximo de créditos
                </h4>

                <p>
                    El máximo permitido es de
                    <strong>38 créditos</strong>.
                </p>

                <p>
                    Verifica y modifica tu carga académica
                    para poder enviarla.
                </p>

            </div>

        </div>

    </div>

    @elseif($creditoss == 2)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-exclamation-triangle"></i>

                <strong>
                    Créditos insuficientes
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-warning">

                    <i class="fa fa-arrow-down"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    No alcanzas el mínimo de créditos
                </h4>

                <p>
                    El mínimo permitido es de
                    <strong>22 créditos</strong>.
                </p>

                <p>
                    Verifica tu carga académica para poder enviarla.
                </p>

            </div>

        </div>

    </div>

    @elseif($creditoss == 4)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-book"></i>

                <strong>
                    Límite de créditos con materia especial
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-error">

                    <i class="fa fa-exclamation-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    Has excedido el límite permitido
                </h4>

                <p>
                    El máximo de créditos con una materia especial
                    es de <strong>22 créditos</strong>.
                </p>

                <p>
                    Debes modificar tu carga académica
                    antes de enviarla.
                </p>

            </div>

        </div>

    </div>

    @elseif($creditoss == 5)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-bookmark"></i>

                <strong>
                    Límite de materias especiales
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-error">

                    <i class="fa fa-times-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    Has excedido el número de materias especiales
                </h4>

                <p>
                    Solamente puedes dar de alta
                    <strong>dos materias especiales o menos</strong>.
                </p>

                <p>
                    Modifica tu carga académica para poder enviarla.
                </p>

            </div>

        </div>

    </div>

    @elseif($creditoss == 6)

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-bookmark-o"></i>

                <strong>
                    Materias especiales
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-error">

                    <i class="fa fa-exclamation-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    Límite de materias especiales
                </h4>

                <p>
                    Solamente puedes dar de alta
                    <strong>dos materias especiales</strong>.
                </p>

                <p>
                    No puedes tomar materias
                    <strong>Normales</strong>.
                </p>

                <p>
                    Debes modificar tu carga académica
                    para poder enviarla.
                </p>

            </div>

        </div>

    </div>

    @else

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-check"></i>

                <strong>
                    Carga académica válida
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-success">

                    <i class="fa fa-check-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    ¡Todo está correcto!
                </h4>

                <p>
                    Tu carga académica cumple con las condiciones
                    necesarias para ser enviada.
                </p>

                <x-panel.alerta tipo="exito" class="tw:mb-4">

                    <i class="fa fa-send"></i>

                    <strong>
                        Puedes enviar tu carga académica
                        al departamento de Servicios Escolares.
                    </strong>

                </x-panel.alerta>

            </div>

        </div>

    </div>

    @endif

    @endif

    @else

    <div class="tw:w-full tw:px-2">

        <div class="carga-alerta tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                <i class="fa fa-question-circle"></i>

                <strong>
                    Información no disponible
                </strong>

            </div>

            <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                <div class="icono-estado estado-warning">

                    <i class="fa fa-info-circle"></i>

                </div>

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                    No se encontró información de validación
                </h4>

                <p>
                    No fue posible determinar el estado de tu carga académica.
                </p>

            </div>

        </div>

    </div>

    @endif

    @endif

    {{-- ===================================================== --}}
    {{-- SERVICIOS ESCOLARES --}}
    {{-- ===================================================== --}}

    @if($usuario == 2)

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" >
                    {{ $cuenta_y_nom }}
                </h4>

            </div>

        </div>

    </div>

    {{-- ================================================= --}}
    {{-- ESTADO NORMAL = 1 --}}
    {{-- ================================================= --}}

    @if(isset($validaciones[0]) &&
    $validaciones[0]->estado_validacion == 1)

    @if($adeudo == 0)

    <div class="tw:w-full tw:px-2">

        <x-panel.alerta tipo="exito" class="tw:mb-4">No tiene adeudo</x-panel.alerta>

    </div>

    @else

    <div class="tw:w-full tw:px-2">

        <x-panel.alerta tipo="error" class="tw:mb-4">Tiene adeudo con los siguientes
                    departamentos o carreras:

                

                <br>

                @foreach($departamento_carrera as $departamento_carrera)

                <p class="tw:text-center" >

                    {{ $departamento_carrera['nombre'] }}
                    :-
                    {{ $departamento_carrera['comentario'] }}

                </p>

                @endforeach</x-panel.alerta>

    </div>

    @endif

    {{-- ============================================= --}}
    {{-- DATOS DEL SEMESTRE --}}
    {{-- ============================================= --}}

    @if($escolar == true)

    @if($estado_sem_act == 0)

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                <div class="tw:p-5 tw:sm:p-6">

                    <form id="form_guardar_semestre"
                        action="{{ url('/servicios_escolares/guardar_semestre_al/'.$alumno.'/2') }}" role="form"
                        method="POST" enctype="multipart/form-data">

                        {{ csrf_field() }}

                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:px-2">

                                <label>
                                    Selecciona el periodo de ingreso
                                    el estudiante al TESVB
                                </label>

                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_periodo" name="id_periodo" required>

                                    <option disabled selected hidden>
                                        Selecciona una opción
                                    </option>

                                    @foreach($periodos as $periodo)

                                    <option value="{{ $periodo->id_periodo }}">

                                        {{ $periodo->periodo }}

                                    </option>

                                    @endforeach

                                </select>


                            </div>

                        </div>

                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:px-2">

                                <label>
                                    Selecciona el semestre de ingreso
                                    el estudiante al TESVB
                                </label>

                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_semestre" name="id_semestre" required>

                                    <option disabled selected hidden>
                                        Selecciona una opción
                                    </option>

                                    @foreach($semestres as $semestre)

                                    <option value="{{ $semestre->id_semestre }}">

                                        {{ $semestre->descripcion }}

                                    </option>

                                    @endforeach

                                </select>


                            </div>

                        </div>

                    </form>

                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                        <div class="tw:w-full tw:px-2">

                            <button id="guardar_agregar_semestre" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap">

                                Guardar

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @else

    @if($datos_actu->id_estado_rev == 2)

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                <div class="tw:p-5 tw:sm:p-6">

                    <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                        Periodo que ingreso el estudiante al TESVB:
                        <b>{{ $datos_actu->periodo }}</b>
                    </h4>

                    <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                        Semestre que ingreso el estudiante al TESVB:
                        <b>{{ $datos_actu->semestre }}</b>
                    </h4>

                    <p class="tw:text-right" >

                        <button class="autorizar_semestre tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" id="{{ $datos_actu->id_semestres_al }}">

                            Autorizar

                        </button>

                        <button class="editar_semestre tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:size-9 tw:text-base" id="{{ $datos_actu->id_semestres_al }}"><span class="fa fa-cog"></span></button>

                    </p>

                </div>

            </div>

        </div>

    </div>

    @elseif($datos_actu->id_estado_rev == 1)

    <form class="tw:w-full" role="form" method="POST" action="/validacion_de_carga/{{ $id }}" novalidate
        id="formupdate">

        <input type="hidden" name="_method" value="PUT" />

        {{ csrf_field() }}

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

            <div class="tw:w-full tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:text-green-800 tw:px-2">

                <p class="tw:text-center" >

                    <label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">

                        <input type="radio" id="optradio1" name="optradio" value="1">

                        Autorizar

                    </label>

                    <label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">

                        <input type="radio" id="optradio2" name="optradio" value="2">

                        No autorizar

                    </label>

                </p>

                <div id="status" style="display: none">

                    <label>
                        Estado del alumno
                        <b class="tw:text-red-600 tw:dark:text-red-400 tw:text-lg" >*</b>
                    </label>

                    <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="estado" id="estado" required>

                        <option disabled selected hidden>
                            Selecciona una opción
                        </option>

                        <option value="1">
                            NORMAL
                        </option>

                        <option value="2">
                            DUAL NUEVA VERSIÓN
                        </option>

                    </select>

                </div>

                <div id="observacion" style="display: none">

                    <label>
                        Observaciones:
                    </label>

                    <textarea class="rounded-0 tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="obser" rows="2" name="obser"></textarea>

                </div>

                <p class="tw:text-center" >

                    <button class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" id="aceptar">

                        Aceptar

                    </button>

                </p>

            </div>

        </div>

    </form>

    @endif

    @endif

    @endif

    @endif

    {{-- ================================================= --}}
    {{-- ⭐ ESTADO 888 - DUAL --}}
    {{-- ================================================= --}}
    {{-- IMPORTANTE:
             ESTE IF ESTÁ FUERA DEL IF estado_validacion == 1
             PARA QUE EL DUAL PUEDA APARECER --}}
    {{-- ================================================= --}}

    @if(isset($validaciones[0]) &&
    $validaciones[0]->estado_validacion == 888)

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="panel-autorizacion tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">

                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">

                    <h4 class="tw:text-center tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">

                        <span class="fa fa-check-square-o"></span>

                        Autorizar carga académica DUAL

                    </h4>

                </div>

                <div class="tw:p-5 tw:sm:p-6 tw:text-center">

                    <div class="icono-estado estado-success">

                        <span class="fa fa-check"></span>

                    </div>

                    <h4 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">
                        Carga DUAL lista para autorización
                    </h4>

                    <p>
                        El Jefe de División ha dado de alta y revisado
                        la carga académica de este estudiante DUAL.
                    </p>

                    <p>
                        La carga se encuentra pendiente de autorización
                        por Servicios Escolares.
                    </p>

                    <hr>

                    <form method="POST" action="{{ url('/autorizar_carga_dual/'.$id) }}">

                        {{ csrf_field() }}

                        {{ method_field('PUT') }}

                        <button type="submit" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap">

                            <span class="fa fa-check"></span>

                            Autorizar carga DUAL

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    @endif

    @endif

    {{-- ===================================================== --}}
    {{-- MENSAJE DE CARGA CREADA --}}
    {{-- ===================================================== --}}

    @if(isset($validaciones[0]))
    @if($validaciones[0]->estado_validacion == 0)

    @if($creditoss == 3 || $creditoss == 5)
    <p class="carga-aviso estado-success">
        Tu carga académica se creó correctamente. Revisa las materias que cursarás este semestre
        y selecciona «Enviar» si son correctas.
    </p>
    @endif

    @endif
    @endif

    {{-- ===================================================== --}}
    {{-- ESTADOS DE CARGA --}}
    {{-- ===================================================== --}}

    @if($usuario == 1)

    @if(isset($validaciones[0]))

    @if($validaciones[0]->estado_validacion == 1)

    <div class="carga-aviso estado-info">
        <p class="carga-aviso-titulo">
            Tu carga académica está en revisión por la Subdirección de Servicios Escolares.
            Podrás imprimirla cuando se apruebe.
        </p>
        <div class="carga-impresion">
            <button type="button" disabled>Imprimir</button>
        </div>
    </div>

    @elseif(
    $validaciones[0]->estado_validacion == 2 ||
    $validaciones[0]->estado_validacion == 8 ||
    $validaciones[0]->estado_validacion == 9
    )

    @include('evaluacion_docente.Alumnos._carga_aceptada', ['enlaceImpresion' => '/imprime_carga'])

    @endif

    @endif

    @endif

    @if($usuario == 2)

    @if($ls == 2 || $ls == 8 || $ls == 9)

    @include('evaluacion_docente.Alumnos._carga_aceptada', ['enlaceImpresion' => '/imprime_control/'.$id_alumno])

    @endif

    @endif

    {{-- ===================================================== --}}
    {{-- TABLA DE CARGA --}}
    {{-- ===================================================== --}}

    <div class="tw-tabla-contenedor carga-tabla" role="region" aria-label="Tabla de materias" tabindex="0">
        <p class="carga-tabla-ayuda">Desplaza la tabla para ver más columnas.</p>
        <table class="tw-tabla carga-materias" aria-label="Materias de la carga académica">
            <thead>
                <tr>
                    <th scope="col">Nombre del profesor</th>
                    <th scope="col">Clave de la materia</th>
                    <th scope="col">Nombre de la materia</th>
                    <th scope="col" class="tw:text-center">Créditos</th>
                    <th scope="col" class="tw:text-center">Estatus</th>
                    <th scope="col" class="tw:text-center">Tipo de curso</th>
                    <th scope="col" class="tw:text-center">Grupo</th>
                    @if($validaciones[0]->estado_validacion == 0 || $validaciones[0]->estado_validacion == 3 ||
                    $validaciones[0]->estado_validacion == 4 )
                    <th scope="col" class="tw:text-center">Eliminar</th>
                    <th scope="col" class="tw:text-center">Modificar</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($datos_carga as $consulta)
                @if($consulta['id_materia'] == 2258)
                <tr>
                    <td></td>
                    <td>{{ $consulta['clave'] }}</td>
                    <td>{{ $consulta['nombre'] }}</td>
                    <td></td>
                    <td class="tw:text-center">ALTA</td>
                    <td></td>
                    <td></td>
                    @if($validaciones[0]->estado_validacion == 0 || $validaciones[0]->estado_validacion == 3 ||
                    $validaciones[0]->estado_validacion == 4)
                    <td>
                        <button type="button" class="elimina tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-red-600 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:dark:bg-gray-800 tw:dark:text-red-500 tw:dark:ring-red-500/40 tw:dark:hover:bg-red-500/10 tw:size-9 tw:text-base" id="{{ $consulta['id_carga_academica'] }}" aria-label="Eliminar {{ $consulta['nombre'] }}"><span class="fa fa-trash" aria-hidden="true"></span></button>
                    </td>
                    <td></td>
                    @endif
                </tr>
                @else
                <tr>
                    <td>
                        @foreach($consulta['profesores'] as $profesor)
                        <p>
                            @if(is_object($profesor))
                            {{ $profesor->titulo ?? '' }}
                            {{ $profesor->docente ?? $profesor->nombre_profesor ?? '' }}
                            @else
                            {{ $profesor['titulo'] ?? '' }}
                            {{ $profesor['nombre_profesor'] ?? $profesor['docente'] ?? '' }}
                            @endif
                        </p>
                        @endforeach
                    </td>
                    <td>{{ $consulta['clave'] }}</td>
                    <td>{{ $consulta['nombre'] }}</td>
                    <td class="tw:text-center">{{ $consulta['creditos'] }}</td>
                    <td class="tw:text-center">{{ $consulta['nombre_status'] }}</td>
                    <td class="tw:text-center">{{ $consulta['nombre_curso'] }}</td>
                    <td class="tw:text-center">{{ $consulta['id_semestre'] }}0{{ $consulta['grupo'] }}</td>
                    @if($validaciones[0]->estado_validacion == 0 || $validaciones[0]->estado_validacion == 3 ||
                    $validaciones[0]->estado_validacion == 4)
                    <td>
                        <button type="button" class="elimina tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-red-600 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:dark:bg-gray-800 tw:dark:text-red-500 tw:dark:ring-red-500/40 tw:dark:hover:bg-red-500/10 tw:size-9 tw:text-base" id="{{ $consulta['id_carga_academica'] }}" aria-label="Eliminar {{ $consulta['nombre'] }}"><span class="fa fa-trash" aria-hidden="true"></span></button>
                    </td>
                    <td>
                        <a class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:size-9 tw:text-base" href="/checar_carga/{{ $consulta['id_carga_academica'] }}/edit" aria-label="Modificar {{ $consulta['nombre'] }}"><span class="fa fa-cog" aria-hidden="true"></span></a>
                    </td>
                    @endif
                </tr>
                @endif
                @endforeach
                <tr class="carga-total">
                    <td></td>
                    <td></td>
                    <th scope="row">Total de créditos</th>
                    <td class="tw:text-center">{{ $suma }}</td>
                    <td></td>
                    @if($validaciones[0]->estado_validacion == 0 || $validaciones[0]->estado_validacion == 3 ||
                    $validaciones[0]->estado_validacion == 4)
                    <td></td>
                    <td></td>
                    @endif
                    @if($usuario == 2)
                    <td></td>
                    <td></td>
                    @else
                    @if($ver_carga == false)
                    <td></td>
                    <td></td>
                    @endif
                    @endif
                </tr>
            </tbody>
        </table>
    </div>

    {{-- ===================================================== --}}
    {{-- BOTON ENVIAR CARGA --}}
    {{-- ===================================================== --}}

    @if(
    $validaciones[0]->estado_validacion == 0 ||
    $validaciones[0]->estado_validacion == 3 ||
    $validaciones[0]->estado_validacion == 4
    )

    @if($usuario == 1)

    @if($creditoss == 3 || $creditoss == 7)

    @if($datos_alumn->id_carrera == 3)

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="tw:text-center">

                <button type="button" class="tw:w-full tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap"
                    onclick="TesvbPost.ir('{{ url('/enviar_carga_jefe_division/'.$id_alu) }}')" title="Enviar">

                    Enviar al jefe de división

                </button>

            </div>

        </div>

    </div>

    @else

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="tw:text-center">

                <button type="button" class="tw:w-full tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap"
                    onclick="TesvbPost.ir('{{ url('/enviar_carga/'.$id_alu) }}')" title="Enviar">

                    Enviar

                </button>

            </div>

        </div>

    </div>

    @endif

    @endif

    @if(
    $creditoss == 1 ||
    $creditoss == 2 ||
    $creditoss == 4 ||
    $creditoss == 5 ||
    $creditoss == 6
    )

    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

        <div class="tw:w-full tw:px-2">

            <div class="tw:text-center">

                <button type="button" class="tw:w-full tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" title="Enviar" disabled>

                    Enviar

                </button>

            </div>

        </div>

    </div>

    @endif

    @endif

    @endif

    {{-- ===================================================== --}}
    {{-- EDITAR CARGA --}}
    {{-- ===================================================== --}}

    @if(isset($edit))

    @section('editar_carga')

    @include('evaluacion_docente.Alumnos.editar_carga')

    @show

    @endif

</main>

{{-- ===================================================== --}}
{{-- MODAL ELIMINAR --}}
{{-- ===================================================== --}}

<x-panel.modal id="modal_elimina" tamano="sm" sin-relleno aria-labelledby="mySmallModalLabel">

            <div class="tw-modal-cuerpo tw:pt-14">

                <form action="" method="POST" role="form" id="form_delete">

                    {{ method_field('DELETE') }}

                    {{ csrf_field() }}

                    ¿Realmente deseas eliminar este elemento?

            </div>

            <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">

                <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" data-dismiss="modal">

                    Cancelar

                </button>

                <input id="confirma_elimina" type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" value="Aceptar">

            </div>

            </form>

        </x-panel.modal>

{{-- ===================================================== --}}
{{-- BOTON FLOTANTE --}}
{{-- ===================================================== --}}

@if(
$validaciones[0]->estado_validacion == 0 ||
$validaciones[0]->estado_validacion == 3 ||
$validaciones[0]->estado_validacion == 4
)

<div>

    <a class="flotante tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:size-9 tw:text-base" id="enviar" type="button" href="/carga_academica"><span class="fa fa-plus"></span></a>

</div>

@endif

</div>
@endsection