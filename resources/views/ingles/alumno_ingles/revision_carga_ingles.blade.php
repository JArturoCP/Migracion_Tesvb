@extends('layouts.panel')
@section('title', 'Revisión de Carga academica ingles')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    @include('ingles.alumno_ingles.estilos')
    <main class="ingles-estudiante ingles-carga">
        <h1 class="ingles-titulo">Carga académica de inglés</h1>
 @if($registrado == 0)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                            <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">No has registrado tu carga académica de inglés.</h3>
                        </div>
                    </div>
                </div>
            </div>
     @else
             @if($comentario[0]->id_estado == 3 || $comentario[0]->id_estado == 0)
                 @if($comentario[0]->comentario != "")
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">{{ $comentario[0]->comentario }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endif

            @if($enviado == 1)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                    <p class="ingles-acciones">
                        <a class="ingles-boton tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" href="#" onclick="window.open('{{url('/ingles/pdf_carga_academica_ingles/'.$carga_academica->id_grupo.'/'.$carga_academica->id_nivel)}}')"><strong ><span class="fa fa-print em"  aria-hidden="true"></span> Imprimir</strong></a>
                    </p>
                        </div>
                    </div>
                </div>
                </div>

            @endif
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                <x-panel.encabezado :titulo="'Nivel: '.$carga_academica->nivel.' · Grupo: '.$carga_academica->grupo" :migas="['Inglés' => null]" />
                <dl class="tw:mb-4 tw:space-y-2 tw:text-sm">
                    @if ($tip_c == 1)
                        <div>
                            <dt class="tw:inline tw:font-semibold">Estado del nivel</dt>
                            <dd class="tw:inline">{{ $tipo_curso }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="tw:inline tw:font-semibold">Facilitador</dt>
                        <dd class="tw:inline">{{ $profesor->nombre }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="consultar">
            <div class="ingles-tabla tesvb-tabla-scroll" tabindex="0" role="region" aria-label="Horario semanal de inglés">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="table_enviado" class="tw-tabla tw-tabla-bordes tw:text-center">
                    <thead>
                    <tr>
                        <th scope="col">Hora/Día</th>
                        <th scope="col">Lunes </th>
                        <th scope="col">Martes</th>
                        <th scope="col">Miércoles</th>
                        <th scope="col">Jueves</th>
                        <th scope="col">Viernes</th>
                        <th scope="col">Sábado</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $contador=1 ?>

                    @foreach($semanas as $semana)
                        @if($contador==1)
                            <tr>
                                <td class="horario">{{ $semana->hora }}</td>
                                @endif
                                <td id="{{ $semana->id_semana }}" class="horario">
                                    @foreach($array_ingles as $horario_ingles)
                                        @if($horario_ingles['id_semana']==$semana->id_semana)
                                            @if($horario_ingles['disponibilidad'] ==2)

                                                <div class="tw:bg-green-100 tw:dark:bg-green-500/15">{{$horario_ingles['nivel']}} <br><b>GRUPO:</b>{{$horario_ingles['grupo']}}<br>

                                                </div>
                                            @elseif($horario_ingles['disponibilidad'] == 3 )
                                                <div class="">
                                                </div>

                                            @endif



                                        @endif
                                    @endforeach

                                </td>


                                <?php $contador++?>
                                @if($contador==7)
                                <?php $contador=1 ?>
                            </tr>
                        @endif

                    @endforeach


                    </tbody>
                </table>
</div>
            </div>
        </div>
        @if($enviado == 0)
             @if($comentario[0]->id_estado == 3)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                        <button type="button" class="ingles-boton tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" onclick="TesvbPost.ir('{{ url('/ingles_horarios/enviar_carga_academica_ingles/'.$carga_academica->id_nivel.'/'.$carga_academica->id_grupo.'/1' ) }}')" disabled>Enviar carga académica de inglés</button>


                    </div>


                </div>
            @else
                        {{ csrf_field() }}
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <input  class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_nivel" name="id_nivel"  value="{{ $carga_academica->id_nivel }}">
                            <input  class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="id_grupo" name="id_grupo"  value="{{ $carga_academica->id_grupo }}">
                            <div class="ingles-tipo-curso tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                                <label for="id_tipo_curso">Tipo de curso</label>
                                <select name="id_tipo_curso" id="id_tipo_curso" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                @foreach($eva_tipo_curso as $eva_tipo_curso)
                                        <option disabled selected hidden>Selecciona una opción</option>
                                @if($carga_academica->id_nivel==$carga_academica->estado_nivel)
                                    <option value="{{$carga_academica->estado_nivel}}" selected="selected">{{ $eva_tipo_curso->nombre_curso }}</option>
                                @else
                                    <option value="{{$eva_tipo_curso->id_tipo_curso}}" >{{ $eva_tipo_curso->nombre_curso }}</option>
                                @endif
                                @endforeach
                        </select>


                            </div>


                        </div>

                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                    <div class="ingles-acciones tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                        <button type="button" id="enviar_carga" class="ingles-boton tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base">Enviar carga académica de inglés</button>


                    </div>


                </div>

                @endif
            @endif

     @endif
    </main>

    <script type="text/javascript">
        $(document).ready(function() {
            $("#enviar_carga").click(function(event) {
                var id_nivel = $("#id_nivel").val();
                var id_grupo = $("#id_grupo").val();
                var id_tipo_curso = $("#id_tipo_curso").val();
//TNotify.alert(id_nivel+" "+id_grupo+" "+id_tipo_curso);
                if (id_nivel!= null && id_grupo != null && id_tipo_curso != null) {
                    TesvbPost.ir('/ingles_horarios/enviar_carga_academica_ingles/'+id_nivel+'/'+id_grupo+'/'+id_tipo_curso);
                    $("#enviar_carga").attr("disabled", true);


                } else {
                    swal({
                        position: "top",
                        type: "error",
                        title: "hay un campo vacio",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }

            });


        });

    </script>
</div>
@endsection
