@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">


        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <x-panel.encabezado titulo="Enviar registro de jurado y fecha de titulación" :migas="['Titulación' => null]" />
            </div>
        </div>

        @if($estado == 0)

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <form id="form_guardar_fecha" class="" action="{{url("/titulacion/registrar_fecha_jurado/".$id_alumno)}}" role="form" method="POST" >
                                {{ csrf_field() }}
                            <div class="tw:mb-4">
                                <h2 for="deparamento">Selecciona fecha Titulación</h2>
                                <div class='date tw:flex tw:w-full tw:items-stretch' data-date-format="dd-mm-yyyy" id='datetimepicker11'  style="font-size: 25px; size: 25px">
                                    <input type='text' id="fecha_titulacion" name="fecha_titulacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required />
                                    <span class="tw:inline-flex tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400" >
                                        <span class="fa fa-calendar">
                                     </span>
                                    </span>
                                </div>

                            </div>
                                <div class="tw:mb-4">
                                    <div class="dropdown">
                                        <h2 for="hora">Selecciona sala de titulación</h2>
                                        <select name="sala_titulacion" id="sala_titulacion" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                                            <option  disabled selected hidden>Sala de titulación</option>
                                            @foreach($salas as $sala)
                                                <option disabled selected hidden>Selecciona una opción</option>
                                                <option value="{{$sala->id_sala}}" >{{$sala->nombre_sala}}</option>
                                            @endforeach
                                        </select>
                                        <br>
                                    </div>
                                </div>



            </form>

                            <p class="tw:text-center">  <button id="consultar_horario_titulacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Consultar hora disponible</button></p>


                        </div>
                    </div>
                </div>

            </div>


        @endif
        @if($estado == 1)
            @if($registro_fecha->id_estado_enviado == 0 || $registro_fecha->id_estado_enviado == 2)
                    @if($registro_fecha->id_estado_enviado == 2)
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[33.3333%] tw:px-2">
                            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                   <h3>Correcciones:</h3>
                                    <h2>{{ $registro_fecha->comentario }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6">
                                <h2 for="deparamento">Fecha Titulación: {{ $registro_fecha->fecha_titulacion }}</h2>
                                <h2 for="deparamento">Horario de titulación: {{ $registro_fecha->horario_dia }}</h2>
                                <p class="tw:text-center">  <button id="eliminar_fecha" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Eliminar Fecha</button></p>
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
                                        <th>Acción</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                           <td>Presidente </td>
                                        @if($presidente == 0)
                                            <td></td>
                                            <td><button id="agregar_presidente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Agregar presidente</button></td>
                                        @else
                                            <td>{{ $dato_presidente->nombre }}</td>
                                            <td></td>
                                            @endif

                                    </tr>
                                    <tr>
                                        <td>Secretario</td>
                                        @if($secretario == 0)
                                            <td></td>
                                            <td><button id="agregar_secretario" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Agregar secretario</button></td>
                                        @else
                                            <td>{{ $dato_secretario->nombre }}</td>
                                            <td></td>

                                        @endif
                                    </tr>
                                    <tr>
                                        <td>Vocal</td>
                                        @if($vocal == 0)
                                            <td></td>
                                            <td><button id="agregar_vocal" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Agregar vocal</button></td>
                                        @else
                                            <td>{{ $dato_vocal->nombre }}</td>
                                            <td><button id="modificar_vocal" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar vocal</button></td>

                                        @endif
                                    </tr>
                                    <tr>
                                        <td>Suplente</td>
                                        @if($suplente == 0)
                                            <td></td>
                                            <td><button id="agregar_suplente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Agregar suplente</button></td>
                                        @else
                                            <td>{{ $dato_suplente->nombre }}</td>
                                            <td><button id="modificar_suplente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Modificar suplente</button></td>

                                        @endif
                                    </tr>
                                    </tbody>
                                </table>
</div>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                                        @if($estado_enc == 0)
                                            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                                <div class="tw:p-5 tw:sm:p-6">
                                            <p>Estimado profesionista y egresado del TESVB. Gracias por realizar la Encuesta de Satisfacción del Cliente. No tardaras más de 5 minutos en completarla y nos será de gran ayuda para mejorar nuestros servicios los datos que en ella se viertan serán tratados de forma anónima.</p>

                                           <p class="tw:text-center">
                                            <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-amber-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-amber-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{url('/encuestas_satisfaccion/contestar_encuesta_alumno/')}}'">Contestar encuesta</button>
                                           </p>
                                                </div>
                                            </div>
                                        @else
                                            <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                                <div class="tw:p-5 tw:sm:p-6">
                                                    <p class="tw:text-center" style="color: #942a25">Se envio correctamente la Encuesta de Satisfacción del Cliente</p>
                                                </div>
                                            </div>

                                            @endif

                                    </div>
                                </div>
                                @if($presidente == 1 && $secretario == 1 && $vocal == 1 && $suplente == 1 && $registro_fecha->id_estado_enviado == 0 & $estado_enc == 1 )
                                <p style ="text-align: center;"><button id="enviar_jurado" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar jurado</button></p>
                                    @elseif($presidente == 1 && $secretario == 1 && $vocal == 1 && $suplente == 1 && $registro_fecha->id_estado_enviado == 2  & $estado_enc == 1 )
                                        <p style ="text-align: center;"><button id="enviar_jurado_modificaciones" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar jurado con las modificaciones</button></p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @elseif($registro_fecha->id_estado_enviado == 1)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                        <x-panel.encabezado titulo="Se envio correctamente tu jurado para su revisión por el Departamento de Titulación" :migas="['Titulación' => null]" />
                    </div>
                </div>
            @elseif($registro_fecha->id_estado_enviado == 3)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                        <x-panel.encabezado titulo="Se envio correctamente la modificación de tu jurado para su revisión por el Departamento de Titulación" :migas="['Titulación' => null]" />
                    </div>
                </div>
            @elseif($registro_fecha->id_estado_enviado == 4)
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                        <x-panel.encabezado titulo="Tu jurado fue autorizado por el Departamento de Titulación" :migas="['Titulación' => null]" />
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                        <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                                <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Fecha de titulación: {{ $registro_fecha->fecha_titulacion }}</h3>
                                <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Hora de titulación: {{ $registro_fecha->horario_dia }}</h3>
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
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Presidente </td>
                                            <td>{{ $dato_presidente->nombre }}</td>

                                    </tr>
                                    <tr>
                                        <td>Secretario</td>
                                        <td>{{ $dato_secretario->nombre }}</td>

                                    </tr>
                                    <tr>
                                        <td>Vocal</td>
                                        <td>{{ $dato_vocal->nombre }}</td>

                                    </tr>
                                    <tr>
                                        <td>Suplente</td>
                                        <td>{{ $dato_suplente->nombre }}</td>

                                    </tr>
                                    </tbody>
                                </table>
</div>
                            </div>
                        </div>
                    </div>
                </div>


                @endif

        @endif



    </main>
    <form id="form_editar_fecha" class="" action="{{url("/titulacion/editar_fecha_jurado/")}}" role="form" method="POST" >
        {{ csrf_field() }}
    <x-panel.modal id="modal_modificar_fecha" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar fecha de titulación</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <div id="contenedor_modificar_fecha">
                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                     <button id="guardar_modificacion_fecha" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar modificación</button>

                </div>
            
        
    </x-panel.modal>
    </form>

        {{--agregar presidente--}}

        <x-panel.modal id="modal_agregar_presidente" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar Presidente</h4>
                    </div>
                    <div class="tw-modal-cuerpo">
                        <form id="form_agregar_presidente" class="" action="{{url("/titulacion/guardar_presidente/")}}" role="form" method="POST" >
                            {{ csrf_field() }}
                        <div id="contenedor_agregar_presidente">
                        </div>
                        </form>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button id="guardar_agregar_presidente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                    </div>
                
            
        </x-panel.modal>

    {{--fin de agregar presidente--}}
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

    {{--agregar secretario--}}
        <x-panel.modal id="modal_agregar_secretario" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar secretario</h4>
                    </div>
                    <div class="tw-modal-cuerpo">
                        <form id="form_agregar_secretario" class="" action="{{url("/titulacion/guardar_secretario/")}}" role="form" method="POST" >
                            {{ csrf_field() }}
                        <div id="contenedor_agregar_secretario">
                        </div>
                        </form>
                    </div>

                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button id="guardar_agregar_secretario" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                    </div>
                
            
        </x-panel.modal>

    {{--fin de agregar secretario--}}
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

    {{--agregar vocal--}}

        <x-panel.modal id="modal_agregar_vocal" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar vocal</h4>
                    </div>
                    <form id="form_agregar_vocal" class="" action="{{url("/titulacion/guardar_vocal/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">
                        <div id="contenedor_agregar_vocal">
                        </div>
                    </div>
                    </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button id="guardar_agregar_vocal" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                    </div>
                
            
        </x-panel.modal>

    {{--fin de agregar vocal--}}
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
    {{--agregar suplente--}}

        <x-panel.modal id="modal_agregar_suplente" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar suplente</h4>
                    </div>
                    <form id="form_agregar_suplente" class="" action="{{url("/titulacion/guardar_suplente/")}}" role="form" method="POST" >
                        {{ csrf_field() }}
                    <div class="tw-modal-cuerpo">
                        <div id="contenedor_agregar_suplente">
                        </div>
                    </div>
                    </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                        <button id="guardar_agregar_suplente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>

                    </div>
                
            
        </x-panel.modal>

    {{--fin de agregar suplente--}}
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
    {{--enviar jurado con modificaciones --}}

    <x-panel.modal id="modal_enviar_jurado_mod" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Enviar jurado</h4>
                </div>
                <div class="tw-modal-cuerpo">
                    <form id="form_enviar_jurado_mod" class="" action="{{url("/titulacion/enviar_jurado_mod/".$id_alumno)}}" role="form" method="POST" >
                        {{ csrf_field() }}

                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                <h3>Seguro que quieres enviar tu jurado de titulación con las modificaciones al Departamento de Titulación para su autorización </h3>
                            </div>
                        </div>


                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    <button id="guardar_enviar_jurado_mod" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Enviar</button>

                </div>
            
        
    </x-panel.modal>

    {{--enviar--}}
    {{--eliminar la fecha de titulación --}}

    <x-panel.modal id="modal_eliminar_fecha_jurado" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Eliminar la fecha de titulación</h4>
                </div>
                <form id="form_eliminar_fecha_jurado" class="" action="{{url("/titulacion/eliminar_fecha_titulacion/".$id_alumno)}}" role="form" method="POST" >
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
            $('#datetimepicker11').datepicker({
                daysOfWeekDisabled: [0,6],
                autoclose: true,
                language: 'es',
                startDate: '+7d',
            });
            $("#fecha_titulacion").change(function(e){
                var fecha_titulacion= e.target.value;

                $.get('/titulacion/fecha_titulacion_alumnos/'+ fecha_titulacion,function(data){


                    $('#municipio3').empty();

                    $.each(data,function(datos_alumno,subcatObj){
                        //  TNotify.alert(subcatObj);
                        $('#municipio3').append('<option value="'+subcatObj.id_municipio+'" data-muni="'+subcatObj.nombre_municipio+'" >'+subcatObj.nombre_municipio+'</option>');

                    });
                });

            });
            $("#consultar_horario_titulacion").click(function () {
                var fecha_titulacion=$("#fecha_titulacion").val();
                var sala_titulacion=$("#sala_titulacion").val();

                if(fecha_titulacion !='') {
                    if (sala_titulacion == null) {
                        swal({
                            position: "top",
                            type: "error",
                            title: "Selecciona sala de  Titulación",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    } else {
                        window.location.href = '/titulacion/fecha_titulacion_alumnos/' + fecha_titulacion + '/' + sala_titulacion;

                    }
                }
                 else{
                    swal({
                        position: "top",
                        type: "error",
                        title: "Selecciona fecha Titulación",
                        showConfirmButton: false,
                        timer: 3500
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
            $("#eliminar_fecha").click(function (){
                $("#modal_eliminar_fecha_jurado").modal('show');
            });
            $("#agregar_presidente").click(function(){
                $.get("/titulacion/agregar_presidente/{{ $id_alumno }}",function (request) {
                    $("#contenedor_agregar_presidente").html(request);
                    $("#modal_agregar_presidente").modal('show');
                });
            });
            $("#modificar_presidente").click(function(){

                $.get("/titulacion/modificar_presidente/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_presidente").html(request);
                    $("#modal_modificar_presidente").modal('show');
                });
            });
            $("#agregar_secretario").click(function(){
                $.get("/titulacion/agregar_secretario/{{ $id_alumno }}",function (request) {
                    $("#contenedor_agregar_secretario").html(request);
                    $("#modal_agregar_secretario").modal('show');
                });
            });
            $("#modificar_secretario").click(function (){
                $.get("/titulacion/modificar_secretario/{{ $id_alumno }}",function (request) {
                    $("#contenedor_modificar_secretario").html(request);
                    $("#modal_modificar_secretario").modal('show');
                });
            });
            $("#guardar_agregar_presidente").click(function (){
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
                    $("#form_agregar_presidente").submit();
                    $("#guardar_agregar_presidente").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Registro exitoso",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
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
            $("#guardar_agregar_secretario").click(function (){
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
                    $("#form_agregar_secretario").submit();
                    $("#guardar_agregar_secretario").attr("disabled", true);
                    swal({
                        type: "success",
                        title: "Registro exitoso",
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
            $("#guardar_agregar_vocal").click(function (){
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
                    $("#form_agregar_vocal").submit();
                    $("#guardar_agregar_vocal").attr("disabled", true);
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

            $("#guardar_agregar_suplente").click(function (){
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
                    $("#form_agregar_suplente").submit();
                    $("#guardar_agregar_suplente").attr("disabled", true);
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
            $("#agregar_vocal").click(function(){
                $.get("/titulacion/agregar_vocal/{{ $id_alumno }}",function (request) {
                    $("#contenedor_agregar_vocal").html(request);
                    $("#modal_agregar_vocal").modal('show');
                });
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
            $("#agregar_suplente").click(function(){
                $.get("/titulacion/agregar_suplente/{{ $id_alumno }}",function (request) {
                    $("#contenedor_agregar_suplente").html(request);
                    $("#modal_agregar_suplente").modal('show');
                });
            });
            $("#enviar_jurado").click(function (){


                    $("#modal_enviar_jurado").modal('show');
            });
            $("#enviar_jurado_modificaciones").click(function (){
                $("#modal_enviar_jurado_mod").modal('show');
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
            $("#guardar_enviar_jurado_mod").click(function (){
                $("#form_enviar_jurado_mod").submit();
                $("#guardar_enviar_jurado_mod").attr("disabled", true);
                swal({
                    type: "success",
                    title: "Envio exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        });

    </script>

    <style>
        .mostrar{
            display: list-item;
            opacity: 1;
            background: rgba(44,38,75,0.849);
        }
    </style>

</div>
@endsection