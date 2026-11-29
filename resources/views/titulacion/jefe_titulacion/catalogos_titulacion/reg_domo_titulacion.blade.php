@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-5/12 tw:lg:ml-[25%] tw:px-2">
                <x-panel.encabezado titulo="Tomos de folios de titulos" :migas="['Titulación' => null]" />
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                <p class="tw:text-center">Agregar tomo de titulos <button data-toggle="modal"  data-tooltip="true" data-placement="left" title="Agregar otro domo de titulos" data-target="#modal_agregar_domo" type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >
                        <span class="fa fa-plus" aria-hidden="true"></span>
                    </button></p>
            </div>
        </div>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table id="paginar_table" class="table-resposive tw-tabla tw-tabla-bordes">
                    <thead>
                    <tr>
                        <th>Numero</th>
                        <th>Abreviación</th>
                        <th>Número inicial</th>
                        <th>Número final</th>
                        <th>Fecha de registro</th>
                        <th>Estado del tomo</th>
                        <th>Activar folios de titulos</th>

                    </tr>
                    </thead>
                    <tbody>
                    <?php $numero=0; ?>
                    @foreach($catalogos as $catalogo)
                        <tr>
                            <?php $numero++; ?>
                                <td>{{ $numero }}</td>
                                <td>{{$catalogo->abreviacion}} </td>
                                <td>{{$catalogo->numero_inicial}}</td>
                                <td>{{$catalogo->numero_final}}</td>
                                <td>{{$catalogo->fecha_reg}}</td>
                                @if($catalogo->id_registrado == 0)
                                <td class="tw:text-center">
                                <button class="crear_numeros_titulo tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $catalogo->id_reg_domo }}">Crear series de numeros de titulos</button>
                                </td>
                                <td></td>
                                @else
                                    <td><a style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="pill" onclick="window.location='{{ url('/titulacion/consultar_domos_numeros_titulos/'.$catalogo->id_reg_domo) }}'" href="" >Ver titulos</a></td>
                                    @if($estado_activo == 0)
                                        @if($catalogo->id_estado_tomo == 0)
                                            <td> <button class="activar_folios_titulos tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $catalogo->id_reg_domo }}">Activar</button></td>
                                        @elseif($catalogo->id_estado_tomo == 1)
                                            <td>Activado</td>
                                        @elseif($catalogo->id_estado_tomo == 2)
                                            <td>Finalizado</td>
                                        @else
                                            <td></td>
                                        @endif
                                        @else
                                        @if($catalogo->id_estado_tomo == 0)
                                        <td></td>
                                            @elseif($catalogo->id_estado_tomo == 1)
                                                <td>Activado<br><button class="finalizar_activacion_titulos tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $catalogo->id_reg_domo }}">Finalizar</button></td>
                                                @elseif($catalogo->id_estado_tomo == 2)
                                                    <td>Finalizado</td>
                                        @else
                                                    <td></td>
                                        @endif
                                    @endif

                                @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
</div>
            </div>
        </div>

    </main>
{{-- Modal agregar domo de titulo--}}
    <x-panel.modal id="modal_agregar_domo" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">

                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar domo de titulos</h4>
                    </div>
                <form class="" id="form_reg_domo" action="{{url("/titulacion/guardar_domo_titulacion/")}}" role="form" method="POST" >
                    {{ csrf_field() }}

                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <div class="tw:mb-4">
                                <label for="abreviacion">Abreviación de catalogo</label>
                                <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="abreviacion" name="abreviacion" onkeyup="javascript:this.value=this.value.toUpperCase();" type="text"  value=""  required />
                            </div>

                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <div class="tw:mb-4">
                                <label for="numero_inicial">Número inicial de los titulos del tomo</label>
                                <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_inicial" name="numero_inicial" type="int"  value=""  required />
                            </div>

                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <div class="tw:mb-4">
                                <label for="numero_final">Número final de los titulos del tomo</label>
                                <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_final" name="numero_final" type="int"  value=""  required />
                            </div>

                        </div>
                    </div>
                </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button  type="button" id="guardar_agregar_domo" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Guardar</button>
                    </div>

            

        
    </x-panel.modal>
    {{-- Modal agregar domo de titulo--}}

    <!-- agregar numero de titulos -->
    <x-panel.modal id="modal_registrar_numero_titulo" tamano="sm" sin-relleno aria-labelledby="mySmallModalLabel">
                <form id="form_crear" action="{{url("/titulos/agregar_numeros_titulos_domo/")}}" method="POST" role="form" >
                    <div class="tw-modal-cuerpo tw:pt-12">
                        {{ csrf_field() }}
                        ¿Realmente deseas crear numeros de serie de los  titulos del tomo?
                        <input type="hidden" id="id_reg_domo" name="id_reg_domo" value="">
                    </div>
                </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button id="aceptar_registro" type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Aceptar</button>
                    </div>

            
        
    </x-panel.modal>


    <!-- activacion -->
    <x-panel.modal id="modal_activar_titulo" tamano="sm" sin-relleno aria-labelledby="mySmallModalLabel">
                <form id="form_activar" action="{{url("/titulos/activar_folios_titulos/")}}" method="POST" role="form" >
                    <div class="tw-modal-cuerpo tw:pt-12">
                        {{ csrf_field() }}
                        ¿Realmente deseas activar los folios de titulo para su utilización?
                        <input type="hidden" id="id_reg_domo1" name="id_reg_domo1" value="">
                    </div>
                </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button id="aceptar_activar_titulos" type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Aceptar</button>
                    </div>

            
        
    </x-panel.modal>
    <!-- finalizar -->
    <x-panel.modal id="modal_finalizar_titulo" tamano="sm" sin-relleno aria-labelledby="mySmallModalLabel">
                <form id="finalizar" action="{{url("/titulos/finalizar_folios_titulos/")}}" method="POST" role="form" >
                    <div class="tw-modal-cuerpo tw:pt-12">
                        {{ csrf_field() }}
                        ¿Realmente deseas finalizar la utilización de los folios de titulo de este domo?
                        <input type="hidden" id="id_reg_domo2" name="id_reg_domo2" value="">
                    </div>
                </form>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button id="aceptar_finalizar_titulos" type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Aceptar</button>
                    </div>
            
        
    </x-panel.modal>

    <script type="text/javascript">
        $(document).ready( function() {
            $("#guardar_agregar_domo").click(function (){
                var abreviacion = $("#abreviacion").val();
                if( abreviacion != ''){
                    var numero_inicial = $("#numero_inicial").val();
                    if( numero_inicial != ''){
                        var numero_final = $("#numero_final").val();
                        if( numero_final != ''){
                            $("#form_reg_domo").submit();
                            $("#guardar_agregar_domo").attr("disabled", true);

                        }else{
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa número final de los titulos del domo",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }

                    }else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Ingresa número inicial de los titulos del domo",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }

                }else{
                    swal({
                        position: "top",
                        type: "warning",
                        title: "Ingresa abreviación de catalogo.",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }
            });
            $(".crear_numeros_titulo").click(function (){
                var id_reg_domo =$(this).attr('id');
                $('#id_reg_domo').val(id_reg_domo);
                $('#modal_registrar_numero_titulo').modal('show');
            });
            $('#aceptar_registro').click(function (){

                $("#aceptar_registro").attr("disabled", true);
                $("#form_crear").submit();
                swal({
                    type: "success",
                    title: "Registro exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
            $('.activar_folios_titulos').click(function (){
                var id_reg_domo =$(this).attr('id');
                $('#id_reg_domo1').val(id_reg_domo);
                $('#modal_activar_titulo').modal('show');
            });
            $('#aceptar_activar_titulos').click(function (){

                $("#aceptar_activar_titulos").attr("disabled", true);
                $("#form_activar").submit();
            });
            $('.finalizar_activacion_titulos').click(function (){

                var id_reg_domo =$(this).attr('id');
              //  TNotify.alert(id_reg_domo);
                $('#id_reg_domo2').val(id_reg_domo);
                $('#modal_finalizar_titulo').modal('show');
            });

            $('#aceptar_finalizar_titulos').click(function (){
                $("#finalizar").submit();
                $("#aceptar_finalizar_titulos").attr("disabled", true);
            });
        });
    </script>
</div>
@endsection