@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">


        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Enviar registro de jurado y fecha de titulación" :migas="['Titulación' => null]" />
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                       <h3 class="tw:text-center">Fecha de titulación: {{ $fecha_titulacion }}</h3>
                        <h3 class="tw:text-center"> Sala de titulación: {{ $sala->nombre_sala }}</h3>

                        @if($disponibilidad_dia == 0)
                            <h3 style="color: #942a25">No hay disponibilidad en esta sala, en esta fecha.</h3>
                        @else
                            <form id="form_registro_hora_titulacion" class="" action="{{url("/titulacion/registrar_fecha_jurado/".$id_alumno)}}" role="form" method="POST" >
                                {{ csrf_field() }}
                            <div class="tw:mb-4">
                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="fecha_titulacion" name="fecha_titulacion"  value="{{ $fecha_titulacion }}" />
                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden"  id="sala_titulacion" name="sala_titulacion"  value="{{ $sala->id_sala }}" />

                                <div class="dropdown">
                                    <h3 for="hora" class="tw:text-blue-700 tw:dark:text-blue-400">Selecciona hora de titulación</h3>
                                    <select name="hora_titulacion" id="hora_titulacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                                        <option  disabled selected hidden>Selecciona hora de titulación</option>
                                        @foreach($horas_disponible as $hora)
                                            <option disabled selected hidden>Selecciona una opción</option>
                                            <option value="{{$hora['id_horario_dias']}}" >{{$hora['nombre_hora']}}</option>
                                        @endforeach
                                    </select>
                                    <br>
                                </div>
                            </div>
                            </form>

                            <p class="tw:text-center"> <button id="eliminar_fecha" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Eliminar Fecha</button>  <button id="guardar_hora_titulacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar fecha de titulación</button></p>


                        @endif
                    </div>
                </div>
            </div>
        </div>
        {{--eliminar la fecha de titulación --}}

        <x-panel.modal id="modal_eliminar_fecha_jurado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Eliminar la fecha de titulación</h4>
                    </div>
                    <form id="form_eliminar_fecha_jurado" class="" action="{{url("/titulacion/elim_fe_titulacion/".$id_alumno)}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div class="tw-modal-cuerpo">


                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                    <h3>Seguro que quiere eliminar la fecha de titulación </h3>
                                </div>
                            </div>



                        </div>
                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Aceptar</button>

                        </div>
                    </form>
                
            
        </x-panel.modal>

        {{--fin de eliminar fecha de titulación--}}


    <script type="text/javascript">
        $(document).ready( function() {
            $("#guardar_hora_titulacion").click(function (event) {

                var horario_titulacion=$("#hora_titulacion").val();



                    if(horario_titulacion == null ){
                        swal({
                            position: "top",
                            type: "error",
                            title: "Selecciona hora Titulación",
                            showConfirmButton: false,
                        });
                    }else{
                        $("#form_registro_hora_titulacion").submit();
                        $("#guardar_hora_titulacion").attr("disabled", true);
                        swal({
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 1500
                        });

                    }

            });
            $("#eliminar_fecha").click(function (){
                $("#modal_eliminar_fecha_jurado").modal('show');
            });
        });

    </script>



</div>
@endsection