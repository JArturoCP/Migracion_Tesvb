@extends('layouts.panel')
@section('title', 'Evaluaciones')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <x-panel.encabezado titulo="Registro de calificaciones" :migas="['Docentes' => null]" />
    @if(!isset($nom_materia))
        <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:lg:w-full tw:px-2">
            <div class="tw:w-full tw:px-2">
                <label class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:text-red-700 tw:text-center"  data-toggle="tab" ><h3 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">No hay alumnos inscritos en esta materia
                    </h3></label>
            </div>
        </div>
    @else
        @php
            $periodosPorUnidad = collect($uni_asignadas)->keyBy('id_unidad');
            $fechaActual = now()->toDateString();
            $unidadesEditables = [];
        @endphp
        <div class=" tw:w-10/12 tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw:w-full tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:lg:w-full tw:px-2">
                        <label for="" class="tw:w-full tw:lg:w-full tw:text-center tw:px-2">{{$nom_carrera}}</label>
                        <label for="" class="tw:w-full tw:lg:w-6/12 tw:text-left tw:px-2">
                            Materia: {{$nom_materia}}
                            <br>
                            Grupo: {{$grupo}}
                        </label>
                        <label for="" class="tw:w-full tw:lg:w-6/12 tw:text-right tw:px-2">
                            Clave: {{$clave_m}}
                            <br>
                            No. Unidades: {{$unidades}}
                        </label>
                         <label for="" class="tw:w-full tw:lg:w-full tw:text-right tw:px-2">
                             <x-panel.boton tamano="sm" variante="secundario" :href="url('docente/acciones/periodo', [$id_docente, $id_materia, $id_grupo])">Ver periodos de captura</x-panel.boton>
                             <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" onclick="window.open('{{url('genera_listas', ['id_docente' => $id_docente,'id_materia' => $id_materia,'id_grupo' => $id_grupo,'unidades' => $unidades])}}')">Lista de asistencia</button>
                             <input type="{{ ($habilitaPDF==1 ? 'button' : 'hidden') }}" class="tooltip-options tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" id="cal_duales" name="cal_duales" data-toggle="tooltip" data-placement="top" title="Terminar_calificar duales" target="_blank" value="Terminar de calificar duales">
                             <input type="{{ ($habilitaPDF==2 ? 'button' : 'hidden') }}" class="tooltip-options link tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" id="link_genera_pdf" name="link_genera_pdf" data-token="{{ csrf_token() }}" data-toggle="tooltip" data-placement="top" title="Generar acta de calificaciones" target="_blank" value="Acta Ordinaria">
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class=" tw:w-10/12 tw:px-2">
            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw:w-full tw-tabla tw-tabla-rayas tw:lg:w-full tw:px-2">
                        <thead class="">
                        <tr class="tw:text-center tw:text-gray-800 tw:dark:text-white/90 tw:bg-gray-200 tw:dark:bg-gray-700">
                            <th rowspan="2" class="tw:text-center tw:align-middle"></th>
                            <th rowspan="2" class="tw:text-center tw:align-middle">NP</th>
                            <th rowspan="2" class="tw:text-center tw:align-middle">Número de cuenta</th>
                            <th rowspan="2" class="tw:text-center tw:align-middle">Nombre del estudiante</th>
                            <th colspan="{{ $unidades+2 }}" class="tw:text-center">UNIDADES</th>
                        </tr>
                        <tr>
                            @for ($i = 0; $i < $unidades; $i++)
                                <th class="tw:text-center">
                                    {{($i==0 ? 'I' :
                                            ($i==1 ? 'II' :
                                                    ($i==2 ? 'III' :
                                                            ($i==3 ? 'IV' :
                                                                    ($i==4 ? 'V' :
                                                                            ($i==5 ? 'VI' :
                                                                                    ($i==6 ? 'VII' :
                                                                                            ($i==7 ? 'VIII' :
                                                                                                    ($i==8 ? 'IX' :
                                                                                                            ($i==9 ? 'X' :
                                                                                                                    ($i==10 ? 'XI' :
                                                                                                                            ($i==11 ? 'XII' :
                                                                                                                                    ($i==12 ? 'XIII' :
                                                                                                                                            ($i==13 ? 'XIV' :
                                                                                                                                                    ($i==14 ? 'XV' : ' ' )))))))))))))))}}
                                </th>
                            @endfor
                            <th class="tw:text-center">PROMEDIO</th>
                            <th class="tw:text-center">T.E.</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php  $porcentaje_gen=0; $cont_gen=0;?>
                        @foreach($alumnos as $alumno)
                            <tr class="tw:text-center">
                                @if($alumno['estado_validacion'] == 9)
                                    <td class="tw:text-center tw:bg-sky-600 tw:text-white">A. Dual--></td>
                                @else
                                    <td ></td>
                                @endif
                                @if($alumno['estado_validacion'] == 9)
                                    <td class="tw:text-center tw:bg-sky-600 tw:text-white">{{$alumno['np']}}</td>
                                @else
                                    <td class="tw:text-center">{{$alumno['np']}}</td>
                                @endif
                                <td class="tw:text-center" style=" {!! $alumno['curso']=='REPETICION' ? 'background:#ffee62; color:orange' : ($alumno['curso']=='ESPECIAL' ? 'background:#a94442; color:white' : '') !!} "> {{$alumno['cuenta']}}</td>
                                @if($alumno['estado_validacion'] == 9)
                                    <td class="tw:text-left tw:bg-sky-600 tw:text-white">{{$alumno['nombre']}}</td>
                                @else
                                    <td class="tw:text-left">{{$alumno['nombre']}}</td>
                                @endif

                                @php
                                    $calificacionesPorUnidad = collect($alumno['calificaciones'])->keyBy('id_unidad');
                                    $unidadPendiente = collect(range(1, $unidades))->first(fn ($unidad) => !$calificacionesPorUnidad->has($unidad));
                                @endphp
                                @for ($unidad = 1; $unidad <= $unidades; $unidad++)
                                    @php($calificacion = $calificacionesPorUnidad->get($unidad))
                                    @if ($calificacion)
                                        <td style="{{ $calificacion['calificacion'] < 70 ? 'background: #FFEE62' : '' }}" data-id-eval="{{ $calificacion['id_evaluacion'] }}" data-id-unidad="{{ $unidad }}">
                                            {{ $calificacion['calificacion'] >= 70 ? $calificacion['calificacion'] : 'N.A' }}
                                            @if ($calificacion['modificado'] == 1)
                                                <small title="Calificación modificada">✎</small>
                                            @endif
                                        </td>
                                    @elseif ($alumno['baja'] == 1)
                                        <td>N.A</td>
                                    @elseif ($unidad === $unidadPendiente && $periodosPorUnidad->has($unidad) && $periodosPorUnidad[$unidad]->fecha >= $fechaActual && $alumno['especial_bloq'] != 1)
                                        @php($unidadesEditables[$unidad] = true)
                                        <td class="tw:text-center">
                                            <input id="error_{{ $alumno['id_carga_academica'] }}_{{ $unidad }}" class="calificacion_{{ $unidad }} tw:w-20 tw:rounded tw:border tw:border-gray-300 tw:px-2 tw:text-center" type="number" min="0" max="100" step="1" data-id="{{ $alumno['id_carga_academica'] }}" aria-label="Unidad {{ $unidad }} de {{ $alumno['nombre'] }}">
                                        </td>
                                    @else
                                        <td title="{{ $periodosPorUnidad->has($unidad) ? 'Fuera de captura o pendiente de la unidad previa' : 'Sin fecha asignada' }}">—</td>
                                    @endif
                                @endfor

                                <?php  $porcentaje_gen+=$alumno['promedio']>=70 ? '1' : '0'; $cont_gen++;?>
                                @if($alumno['estado_validacion'] == 10)
                                    <td class="tw:bg-red-700 tw:text-white">BAJA</td>
                                @else
                                    @if($alumno['promedio']>=70 )
                                        <td class="tw:bg-white tw:dark:bg-white/[0.03]" >{{ $alumno['promedio'] }}</td>
                                    @else
                                        <td class="tw:bg-red-700 tw:text-white">{{$alumno['promedio']}}</td>
                                    @endif
                                @endif
                                <td>{!! $alumno['curso']=='NORMAL' && $alumno['esc_alumno'] ? 'ESC'  : ( $alumno['curso']=='NORMAL' ? 'O'  : ($alumno['curso']=='REPETICION' && $alumno['esc_alumno'] ? 'ESC2' : ($alumno['curso']=='REPETICION' ? 'O2' : ($alumno['curso']=='ESPECIAL' ? 'CE' : ($alumno['curso']=='GLOBAL' ? 'EG': '' )))))!!}</td>
                                @if($habilitaPDF==1)
                                    @if($alumno['estado_validacion'] == 9)
                                        <td class="tw:text-center"><input type="button" class="calificar_dual tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm tw:whitespace-nowrap" data-id_carga="{{$alumno['id_carga_academica']}}"   value="Calificar"></td>
                                    @endif
                                @endif
                            </tr>
                        @endforeach
                        <tr>
                            <th colspan="4" class="tw:text-left">Captura por unidad</th>
                            @for ($unidad = 1; $unidad <= $unidades; $unidad++)
                                <td class="tw:text-center">
                                    @if (isset($unidadesEditables[$unidad]))
                                        <x-panel.boton tamano="sm" data-captura-unidad="{{ $unidad }}" data-token="{{ csrf_token() }}">Guardar U{{ $unidad }}</x-panel.boton>
                                    @elseif (!$periodosPorUnidad->has($unidad))
                                        Sin fecha
                                    @elseif ($periodosPorUnidad[$unidad]->fecha < $fechaActual)
                                        Cerrada
                                    @else
                                        —
                                    @endif
                                </td>
                            @endfor
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td colspan="4"></td>
                            @foreach($porcentajes as $porcentaje)
                                <td class="tw:text-center" style="background: {{ $porcentaje['porcentaje']>=70 ? '#3c763d' : '#a94442' }}; color: #ffffff">{{ round($porcentaje['porcentaje'],2) }}%</td>
                            @endforeach

                            <td class="tw:text-center" style="background: {{ $imp_porcentaje>=70 ? '#3c763d' : '#a94442' }}; color: #ffffff">{{ round($imp_porcentaje,2) }}%</td>
                        </tr>
                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>
    @endif
    <x-panel.modal id="modal_calificar_duales" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <form id="calificar_duales" class=""  action="{{url("/registrar_cal_duales/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="myModalLabel">Calificar a estudiante dual</h4>
                    </div>
                    <div id="contenedor_cal_duales">

                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:px-2">
                            <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                                <x-panel.boton tamano="sm" variante="secundario" :href="url('docente/acciones/periodo', [$id_docente, $id_materia, $id_grupo])">Ver periodos de captura</x-panel.boton>
                             <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" data-dismiss="modal">Cancelar</button>
                                <button  id="calificacion_duales" type="button"   class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" >Guardar</button>
                            </div>
                        </div>
                    </div>
                </form>
            </x-panel.modal>
    <x-panel.modal id="modal_termino_calificar" tamano="sm" sin-relleno aria-labelledby="mySmallModalLabel">
                <div class="tw-modal-cuerpo tw:pt-14">
                    <form action="" method="POST"  role="form" id="form_termino_calificar">
                        {{ csrf_field() }}
                        ¿Ya se termino de evaluar a los estudiantes duales?
                </div>
                <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" data-dismiss="modal">Cancelar</button>
                    <input id="confirma_termino" type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:disabled:bg-red-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" value="Aceptar"></input>
                </div>
                </form>
            </x-panel.modal>
    <!-- Modal adeudo en los departamentos -->
    <x-panel.modal id="modal_adeudo" tamano="lg" sin-relleno clase-cerrar="close" estatico>
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                   {{--  --}}
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Alerta</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <p class="tw:text-center" >	<strong>No cuentas con ningún estudiante en sumativa, dar clic en el botón aceptar </strong></p>
                    <form id="form_aceptar" action="{{url("/docente/guardar_sin_alumnos_ensumativa/$id_docente/$id_materia/$id_grupo/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                    </form>
                    <p class="tw:text-center" ><button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" id="guardar_notificacion">Aceptar</button></p>

                </div>
            </x-panel.modal>

    
    <x-panel.modal id="modal_mensaje" tamano="md" sin-relleno clase-cerrar="close">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Atento aviso</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <x-panel.alerta tipo="advertencia" class="tw:mb-4">
                        <strong>“Estimado(a) docente se le recuerda que el acceso a clases de los estudiantes debe ser conforme a las listas de asistencias que emite esta plataforma con fundamento en el art. 30 del reglamento para estudiantes del TESVB.”</strong>
                    </x-panel.alerta>
                </div>
                <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap" data-dismiss="modal">Cerrar</button>
                </div>
            </x-panel.modal>
<script type="text/javascript">

    $(document).ready(function()
    {
        var mostrar_mensaje = "<?php echo $mostrar_mensaje  ?>";
        if(mostrar_mensaje == 1){
            $('#modal_mensaje').modal('show');
        }

            var estado_reprobado = "<?php echo $estado_reprobado  ?>";
            if (estado_reprobado == 1) {

                $('#modal_adeudo').modal('show');
                $('#modal_adeudo').modal({backdrop: 'static', keyboard: false});
            }


        $("#guardar_notificacion").click(function (){
            $("#guardar_notificacion").attr("disabled", true);
            $("#form_aceptar").submit();
            swal({
                position: "top",
                type: "success",
                title: "Aceptación exitosa",
                showConfirmButton: false,
                timer: 3500
            });

        });

        $("#link_genera_pdf").click(function(event) {
            var link="/generar_pdf?id_docente="+ {{ $id_docente }} +"&id_materia="+ {{ $id_materia }} +"&unidades="+ {{ $unidades }}+"&id_grupo="+ {{ $id_grupo }}+"";
            window.open(link);
        });
        $("#cal_duales").click(function(event) {

            $('#modal_termino_calificar').modal('show');
        });
        $("#confirma_termino").click(function(event){
            $("#confirma_termino").attr("disabled", true);
            var id_materia="{{ $id_materia }}";
            var id_grupo="{{ $id_grupo }}";
            $("#form_termino_calificar").attr("action","/termino/evaluacion/dual/"+id_materia+"/"+id_grupo)
            $("#form_termino_calificar").submit();
        });
        $(".calificar_dual").click(function(event) {
            var id_carga_academica=$(this).data("id_carga");
            //TNotify.alert(id_carga_academica);
            $.get("/calificar_duales/"+id_carga_academica,function (request) {
                $("#contenedor_cal_duales").html(request);
                $("#modal_calificar_duales").modal('show');
            });
        });
        $("#calificacion_duales").click(function(event){
            $("#calificacion_duales").attr("disabled", true);
            $("#calificar_duales").submit();
        });

        $("[data-captura-unidad]").on("click", async function () {
            const boton = $(this);
            const unidad = boton.data("captura-unidad");
            const entradas = $(".calificacion_" + unidad);
            const alumnos = [];
            let invalidas = false;
            let reprobadas = 0;

            entradas.each(function () {
                const entrada = $(this);
                const valor = entrada.val().trim();
                const invalida = !/^\d{1,3}$/.test(valor) || Number(valor) > 100;
                entrada.attr("aria-invalid", invalida ? "true" : "false");
                entrada.css("outline", invalida ? "2px solid #cd4545" : "");
                invalidas ||= invalida;
                reprobadas += !invalida && Number(valor) < 70 ? 1 : 0;
                alumnos.push({ id_carga_academica: entrada.data("id"), calificacion: valor, id_unidad: unidad });
            });

            if (invalidas) {
                swal({ type: "error", title: "Revisa las calificaciones", text: "Captura un entero de 0 a 100 en cada campo de esta unidad." });
                return;
            }
            if (reprobadas) {
                const confirmacion = await swal({
                    type: "warning",
                    title: "Hay " + reprobadas + " calificaciones reprobatorias",
                    text: "¿Deseas guardarlas?",
                    showCancelButton: true,
                    confirmButtonText: "Guardar",
                    cancelButtonText: "Cancelar"
                });
                if (!confirmacion.value) return;
            }

            boton.prop("disabled", true);
            $.post("/docente/acciones/{{ $id_docente }}/{{ $id_materia }}/{{ $id_grupo }}/" + unidad + "/insert_calificacion", {
                _token: boton.data("token"),
                calificaciones: JSON.stringify({ alumno: alumnos })
            }).done(function () {
                location.reload();
            }).fail(function () {
                boton.prop("disabled", false);
                swal({ type: "error", title: "No se guardaron las calificaciones", text: "Intenta de nuevo." });
            });
        });
    });
</script>
</div>
@endsection
