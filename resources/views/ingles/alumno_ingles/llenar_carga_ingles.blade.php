@extends('layouts.panel')
@section('title', 'Carga academica ingles')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    @include('ingles.alumno_ingles.estilos')
    <main class="ingles-estudiante ingles-carga">

        <h1 class="ingles-titulo">Llenar carga académica de inglés</h1>

        {{--Si no ha subido voucher de pago--}}
        @if($id_estado_valida_voucher==0)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                            <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Aún no has subido tu voucher de pago, dirígete al apartado de "Cargar voucher de pago" para subirlo y poder continuar</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{--Si ya ha subido baucher de pago y esta en proceso de validacion--}}
        @elseif($id_estado_valida_voucher==1)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                            <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Tu voucher se encuentra en proceso de validación por el moderador, porfavor espera la respuesta de aceptación</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{--Si su baucher fue aceptado ya lo deja realizar su carga--}}
        @elseif($id_estado_valida_voucher==2)
            <div class="tw:p-5 tw:sm:p-6">
                @if($disponibilidad == 0)
                    @if($contar_disponibilidad == 0)
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">No hay  grupos en este periodo, verificar con el JEFE(A) DEL DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($contar_disponibilidad == 1)
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Verifica si el periodo que seleccionaste es correcto.</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($contar_disponibilidad == 3)
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">No hay  grupos en este periodo del nivel que debes seleccionar, verificar con el JEFE(A) DEL DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($contar_disponibilidad == 4)
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Ya no puedes dar de alta tu carga academica, reprobaste el nivel en estado GLOBAL , verificar con el JEFE(A) DEL DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        @if($enviado == 1)
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                            <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Ya enviaste tu carga academica de ingles, verifica en el menu en ver carga academica de ingles</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="ingles-selectores ingles-tarjeta tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[33.3333%] tw:px-2">
                                    <div class="tw:mb-4">
                                        <div class="dropdown">
                                            <label for="id_niveles">Niveles disponibles</label>
                                            <select name="id_niveles" id="id_niveles" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                <option disabled selected hidden>Selecciona una opción</option>
                                                @foreach($niveles as $nivel)
                                                    <option value="{{$nivel->id_nivel}}"> {{$nivel->descripcion}}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2"  id="grupo_ingles" style="display: none">
                                    <div class="dropdown" >
                                        <label for="grupos">Grupos</label>
                                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"placeholder="selecciona una Opcion" id="grupos" name="grupos" value="" required>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                @elseif($disponibilidad=1)
                    <div class="ingles-selectores ingles-tarjeta tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[33.3333%] tw:px-2"id="niveles_ingles">
                            <div class="dropdown">
                                <label for="id_niveles">Niveles</label>
                                <select name="id_niveles" id="id_niveles" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                    @foreach($niveles as $nivel)
                                        @if($nivel->id_nivel==$id_nivel)
                                            <option value="{{$id_nivel}}" selected="selected">{{ $nivel->descripcion }}</option>
                                        @else
                                            <option value="{{$nivel->id_nivel}}" >{{ $nivel->descripcion }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="tw:w-full tw:lg:w-2/12 tw:px-2" id="grupo_ingles">
                            <div class="dropdown" >
                                <label for="grupos">Grupos</label>
                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"placeholder="selecciona una Opcion" id="grupos" name="grupos" value="" required>
                                    @foreach($grupos as $grupo)
                                        @if($grupo->id_hrs_ingles_profesor==$id_hrs_niveles_grupo)
                                            <option value="{{$id_hrs_niveles_grupo}}" selected="selected">{{ $grupo->descripcion }}</option>
                                        @else
                                            <option value="{{$grupo->id_hrs_ingles_profesor}}" >{{ $grupo->descripcion }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @if($registrado == 0)
                            <div class="ingles-elegir">
                                <button type="button" class="ingles-boton envia1 tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{$id_hrs_niveles_grupo}}"  ><i class="fa fa-check em2" aria-hidden="true"></i> Seleccionar grupo</button>
                            </div>
                        @else
                            <div class="ingles-elegir">
                                <button type="button" class="ingles-boton envia2 tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{$id_hrs_niveles_grupo}}"><i class="fa fa-check em2" aria-hidden="true"></i> Seleccionar grupo</button>
                            </div>
                        @endif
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
                                    <th scope="col">Miercoles</th>
                                    <th scope="col">Jueves</th>
                                    <th scope="col">Viernes</th>
                                    <th scope="col">Sabado</th>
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

                                                            <div class="tw:bg-sky-100 tw:dark:bg-sky-500/15">{{$horario_ingles['nombre']}}<br>NIVEL <i>{{$horario_ingles['id_nivel']}}</i> <b>GRUPO:</b>{{$horario_ingles['id_grupo']}}<br>

                                                            </div>

                                                        @elseif($horario_ingles['disponibilidad'] == 3 )
                                                            <div class="">   </div>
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

                @endif
            </div>


            <script type="text/javascript">
                $(document).ready( function() {
                    $("#id_niveles").on('change',function(e){
                        var id_niveles= $("#id_niveles").val();
                        $.get('/ingles_horarios/carga_academica_niveles/'+id_niveles, function (data) {
                            $("#grupo_ingles").css( {"background-color": "#e8eaf6", "display": "block"});
                            $('#grupos').empty();
                            $.each(data, function (datos_alumno, subcatObj) {
                                $('#grupos').append('<option disabled selected hidden>Selecciona una opción</option><option value="' + subcatObj.id_hrs_ingles_profesor + '">' + subcatObj.descripcion + '</option>');
                            });
                        });
                    });
                    $("#grupos").on('change',function(e) {
                        // TNotify.alert($("#grupos").val());
                        var id_hrs_ingles_profesor = $("#grupos").val();
                        window.location.href='/ingles_horarios/carga_academica_grupo/'+id_hrs_ingles_profesor ;
                    });


                    $(".envia1").click(function(event) {
                        $(".envia1").attr("disabled", true);
                        var id=$(this).attr('id');
                        TesvbPost.ir('/ingles_horarios/seleccionar_grupo_carga/'+id+'/1');

                    });
                    $(".envia2").click(function(event){
                        $(".envia2").attr("disabled", true);
                        var id=$(this).attr('id');
                        TesvbPost.ir('/ingles_horarios/seleccionar_grupo_carga/'+id+'/2');

                    });

                });
            </script>

            {{--Si su baucher fue rechazado--}}
        @elseif($id_estado_valida_voucher==3)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                            <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Tu voucher fue rechazado, verificar el motivo con el JEFE(A) DEL DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS</h3>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </main>

</div>
@endsection
