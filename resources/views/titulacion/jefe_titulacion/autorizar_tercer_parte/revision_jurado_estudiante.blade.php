@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <p>
                    <span class="fa fa-arrow-right"></span>
                    <a href="{{url("/titulacion/autorizar_jurado_estudiantes")}}">Autorización de  jurado de titulación</a>
                    <span class="fa fa-chevron-right"></span>
                    <span>Revision de jurado de Titulación del Estudiante</span>
                </p>
                <br>
            </div>
        </div>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Revision de jurado de Titulación del Estudiante" :migas="['Titulación' => null]" />
            </div>
        </div>
       @if($datos_alumno->mencion_honorifica == 1)
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                <x-panel.encabezado titulo="Con Mención honorifica" :migas="['Titulación' => null]" />
            </div>
        </div>
        @endif

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:p-5 tw:sm:p-6">
                        <h4 for="deparamento">Número de cuenta: {{ $datos_alumno->no_cuenta}}  </h4>
                        <h4 for="deparamento"> Nombre del estudiante: {{ $datos_alumno->nombre_al }} {{ $datos_alumno->apaterno }} {{ $datos_alumno->amaterno }}</h4>
                        <h4 for="deparamento"> Carrera: {{ $datos_alumno->carrera}}</h4>
                        <h4 for="deparamento"> Telefono: {{ $datos_alumno->telefono}}</h4>
                        <h4 for="deparamento"> Correo electronico: {{ $datos_alumno->correo_electronico}}</h4>

                    </div>
                </div>
            </div>
        </div>

                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <p class="tw:text-center">  <button id="consultar_dia_titulacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Consultar titulaciones del dia {{ $datos_alumno->fecha_titulacion }} </button></p>
                                <h2 for="deparamento">Fecha Titulación: {{ $datos_alumno->fecha_titulacion }}</h2>
                                <h2 for="deparamento">Horario de titulación: {{ $hora->horario_dia }}</h2>
                                <h2 for="deparamento">Nombre de sala: {{ $datos_alumno->nombre_sala }}</h2>
                               </div>
                        </div>
                    </div>
                </div>

                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                    <thead>
                                    <tr>
                                        <th>Jurado</th>
                                        <th>Nombre del integrante de jurado</th>
                                        <th>Cedula</th>
                                        <th>Acción</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Presidente </td>
                                            <td>{{ $dato_presidente->titulo }} {{ $dato_presidente->nombre }}</td>
                                            <td>{{ $dato_presidente->cedula }}</td>
                                            <td><button id="modificar_presidente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar presidente</button></td>
                                    </tr>
                                    <tr>
                                        <td>Secretario</td>

                                            <td>{{ $dato_secretario->titulo }} {{ $dato_secretario->nombre }}</td>
                                            <td>{{ $dato_secretario->cedula }}</td>
                                            <td><button id="modificar_secretario" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar secretario</button></td>
                                    </tr>
                                    <tr>
                                        <td>Vocal</td>
                                            <td>{{ $dato_vocal->titulo }} {{ $dato_vocal->nombre }} <br> </td>
                                            <td>{{ $dato_vocal->cedula }}</td>
                                            <td><button id="modificar_vocal" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar vocal</button></td>


                                    </tr>
                                    <tr>
                                        <td>Suplente</td>
                                            <td>{{ $dato_suplente->titulo }} {{ $dato_suplente->nombre }}</td>
                                             <td>{{ $dato_suplente->cedula }}</td>
                                            <td><button id="modificar_suplente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar suplente</button></td>
                                    </tr>
                                    </tbody>
                                </table>
</div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[33.3333%] tw:px-2">
                    <button id="enviar_modificaciones" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar modificaciones</button>
                </div>
                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                    <button id="enviar_autorizacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Autorizar jurado del estudiante</button>
                </div>
                <p><br></p>
            </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <p></p>

        </div>





    </main>

        <x-panel.modal id="modal_modificar_fecha" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar fecha de titulación</h4>
                    </div>
                    <form id="form_editar_fecha" class="" action="{{url("/titulacion/editar_fecha_jurado/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">
                        <div id="contenedor_modificar_fecha">
                        </div>
                    </div>
                    </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button id="guardar_modificacion_fecha" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar modificación</button>

                    </div>
                
            
        </x-panel.modal>



    {{--modificar presidente--}}

    <x-panel.modal id="modal_modificar_presidente" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar Presidente</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_modificar_presidente" class="" action="{{url("/titulacion/guardar_modificacion_presidente/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div id="contenedor_modificar_presidente">
                        </div>
                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_modificar_presidente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                </div>
            
        
    </x-panel.modal>

    {{--fin de modificar presidente--}}

    {{--modificar secretario--}}

    <x-panel.modal id="modal_modificar_secretario" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar Secretario</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_modificar_secretario" class="" action="{{url("/titulacion/guardar_modificacion_secretario/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div id="contenedor_modificar_secretario">
                        </div>
                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_modificar_secretario" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                </div>
            
        
    </x-panel.modal>

    {{--fin de modificar secretario--}}

    {{--modificar vocal--}}

    <x-panel.modal id="modal_modificar_vocal" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar Vocal</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_modificar_vocal" class="" action="{{url("/titulacion/guardar_modificacion_vocal/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div id="contenedor_modificar_vocal">
                        </div>
                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_modificar_vocal" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                </div>
            
        
    </x-panel.modal>

    {{--fin de modificar vocal--}}

    {{--modificar suplente--}}

    <x-panel.modal id="modal_modificar_suplente" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar Suplente</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_modificar_suplente" class="" action="{{url("/titulacion/guardar_modificacion_suplente/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                        <div id="contenedor_modificar_suplente">
                        </div>
                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_modificar_suplente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                </div>
            
        
    </x-panel.modal>

    {{--fin de modificar suplente--}}
    {{--enviar --}}

    <x-panel.modal id="modal_enviar_jurado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Enviar jurado</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_enviar_jurado" class="" action="{{url("/titulacion/enviar_jurado/".$id_alumno)}}" role="form" method="POST" >
                        {{ csrf_field() }}

                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                <h3>Seguro que quieres enviar tu jurado de titulación al Departamento de Titulación para su autorización </h3>
                            </div>
                        </div>


                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_enviar_jurado" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar</button>

                </div>
            
        
    </x-panel.modal>

    {{--enviar--}}

    {{--consultar titulacion --}}

    <x-panel.modal id="modal_dia_titulacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h2 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Consultar titulaciones del dia {{ $datos_alumno->fecha_titulacion }}</h2>
                    <h3 class="tw:text-center">Nombre de la sala: {{ $datos_alumno->nombre_sala }}</h3>
                </div>
                <div class="tw-modal-cuerpo">
                    <div id="contenedor_dia_titulacion">

                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                </div>
            
        
    </x-panel.modal>

    {{--consultar titulacion--}}
    {{--enviar modificaciones titulacion --}}

    <x-panel.modal id="modal_enviar_modificaciones" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Enviar modificacion de jurado de titulación</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_enviar_modificaciones" class="" action="{{url("/titulacion/guardar_modificaciones_jurado/".$id_alumno)}}" role="form" method="POST" >
                        {{ csrf_field() }}

                        <div id="contenedor_enviar_modificaciones">

                        </div>


                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_enviar_modificaciones" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar</button>

                </div>
            
        
    </x-panel.modal>

    {{--enviar modificaciones titulacion--}}
    {{--enviar autorizacion titulacion --}}

    <x-panel.modal id="modal_enviar_autorizacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Enviar autorización de jurado de titulación</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_enviar_autorizacion" class="" action="{{url("/titulacion/guardar_autorizacion_jurado/".$id_alumno)}}" role="form" method="POST" >
                        {{ csrf_field() }}

                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                <h4>¿ Seguro que quieres autorizar el jurado del estudiante ?</h4>
                            </div>
                        </div>


                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_enviar_autorizacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar</button>

                </div>
            
        
    </x-panel.modal>

    {{--enviar autorizacion titulacion--}}

    <script type="text/javascript">
        $(document).ready( function() {
            $('#datetimepicker11').datepicker({
                daysOfWeekDisabled: [0,6],
                autoclose: true,
                language: 'es',
                startDate: '+0d',
            });
            $("#enviar_modificaciones").click(function (){
                $.get("/titulacion/enviar_modificaciones_jurado/{{ $id_alumno }}",function (request) {
                    $("#contenedor_enviar_modificaciones").html(request);
                    $("#modal_enviar_modificaciones").modal('show');
                });
            });
            $("#guardar_enviar_modificaciones").click(function (){
                var comentario_modificacion=$("#comentario_modificacion").val();
                if(comentario_modificacion == ''){
                    swal({
                        position: "top",
                        type: "error",
                        title: "Ingrese las modificaciones",
                        showConfirmButton: false,
                    });
                }else{
                    $("#form_enviar_modificaciones").submit();
                    $("#guardar_enviar_modificaciones").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Envio de modificaciones exitosas",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });

            $("#guardar_modificacion_fecha").click(function (event) {
                var fecha_titulacion=$("#fecha_titulacion").val();
                var horario=$("#horario").val();

                if(fecha_titulacion !=''){
                    if(horario == null ){
                        swal({
                            position: "top",
                            type: "error",
                            title: "Selecciona hora Titulación",
                            showConfirmButton: false,
                        });
                    }else{
                        $("#form_editar_fecha").submit();
                        $("#guardar_modificacion_fecha").attr("disabled", true);
                        swal({
                            type: "success",
                            title: "Modificación exitosa",
                            showConfirmButton: false,
                            timer: 1500
                        });

                    }
                }else{
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona fecha Titulación",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }
            });
            $("#editar_fecha").click(function(){
                $.get("/titulacion/modificar_fecha_titulacion/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_fecha").html(request);
                    $("#modal_modificar_fecha").modal('show');
                });


            });

            $("#modificar_presidente").click(function(){

                $.get("/titulacion/modificar_presidente/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_presidente").html(request);
                    $("#modal_modificar_presidente").modal('show');
                });
            });

            $("#modificar_secretario").click(function (){
                $.get("/titulacion/modificar_secretario/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_secretario").html(request);
                    $("#modal_modificar_secretario").modal('show');
                });
            });
            $("#guardar_modificar_presidente").click(function (){
                var presidente=$("#presidente").val();
                if(presidente == null){
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona presidente",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }else{
                    $("#form_modificar_presidente").submit();
                    $("#guardar_modificar_presidente").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Modificación exitosa",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });

            $("#guardar_modificar_secretario").click(function (){
                var secretario=$("#secretario").val();
                if(secretario == null){
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona secretario",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }else{
                    $("#form_modificar_secretario").submit();
                    $("#guardar_modificar_secretario").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Registro exitoso",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });

            $("#guardar_modificar_vocal").click(function (){
                var vocal=$("#vocal").val();
                if(vocal == null){
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona vocal",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }else{
                    $("#form_modificar_vocal").submit();
                    $("#guardar_modificar_vocal").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Registro exitoso",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });


            $("#guardar_modificar_suplente").click(function (){
                var suplente=$("#suplente").val();
                if(suplente == null){
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona suplente",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }else{
                    $("#form_modificar_suplente").submit();
                    $("#guardar_modificar_suplente").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Modificación exitosa",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });

            $("#modificar_suplente").click(function (){

                $.get("/titulacion/modificar_suplente/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_suplente").html(request);
                    $("#modal_modificar_suplente").modal('show');
                });
            });
            $("#modificar_vocal").click(function (){
                $.get("/titulacion/modificar_vocal/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_vocal").html(request);
                    $("#modal_modificar_vocal").modal('show');
                });
            });

            $("#enviar_jurado").click(function (){


                $("#modal_enviar_jurado").modal('show');
            });
            $("#guardar_enviar_jurado").click(function (){
                $("#form_enviar_jurado").submit();
                $("#guardar_enviar_jurado").attr("disabled", true);
                swal({
                    type: "success",
                    title: "Envio exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
            $("#enviar_autorizacion").click(function (){
                $("#modal_enviar_autorizacion").modal('show');
            });
            $("#guardar_enviar_autorizacion").click(function (){
                $("#form_enviar_autorizacion").submit();
                $("#guardar_enviar_autorizacion").attr("disabled", true);
                swal({
                    type: "success",
                    title: "Envio exitoso de la autorización",
                    showConfirmButton: false,
                    timer: 1500
                });
            });

            $("#consultar_dia_titulacion").click(function (){
                $.get("/titulacion/dia_titulacion/{{ $datos_alumno->fecha_titulacion }}/{{ $id_alumno }}/{{ $datos_alumno->id_sala }}",function (request) {
                    $("#contenedor_dia_titulacion").html(request);
                    $("#modal_dia_titulacion").modal('show');
                });
            });
        });

    </script>

    <style>
        /*
Full screen Modal
*/
        .fullscreen-modal .modal-dialog {
            margin: 0;
            margin-right: auto;
            margin-left: auto;
            width: 100%;
        }
        @media (min-width: 768px) {
            .fullscreen-modal .modal-dialog {
                width: 750px;
            }
        }
        @media (min-width: 992px) {
            .fullscreen-modal .modal-dialog {
                width: 970px;
            }
        }
        @media (min-width: 1200px) {
            .fullscreen-modal .modal-dialog {
                width: 1170px;
            }
        }
    </style>

</div>
@endsection