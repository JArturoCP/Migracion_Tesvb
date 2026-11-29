@extends('layouts.panel')
@section('title', 'Titulación')
@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">
    <main>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:lg:w-10/12 tw:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <p>
                    <span class="fa fa-arrow-right"></span>
                    <a href="{{url("/titulacion/consultar_fecha_dia_relacion_doc/".$fecha)}}">RELACIÓN DE DOCUMENTOS </a>
                    <span class="fa fa-chevron-right"></span>
                    <span>RELACIÓN DE TÍTULOS</span>
                </p>
                <br>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4">
                        <h3 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">RELACIÓN DE TÍTULOS</h3>
                        <h2 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Dia: {{ $fecha_solicitada }}</h2>
                    </div>
                </div>
            </div>
        </div>
        @if($estado_reg == 0)
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:p-5 tw:sm:p-6">
                        <h4 class="tw:text-center">Registrar número de oficio de la relación de títulos</h4>

                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <form id="form_guardar_relacion_titulos" class="" action="{{url("/titulacion/registrar_num_relac_titulo/")}}" role="form" method="POST" >
                                    {{ csrf_field() }}
                                <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[8.3333%] tw:px-2">
                                    <div class="tw:mb-4">
                                        <label for="numero_acta_titulación">Número de oficio de la relación de titulos</label>
                                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="hidden"  id="fecha_titulacion" name="fecha_titulacion"  value="{{ $fecha }}"  required>

                                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="numero_relacion_titulo" name="numero_relacion_titulo" onkeyup="javascript:this.value=this.value.toUpperCase();"   value=""  required>

                                    </div>
                                </div>
                               </form>
                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                                    <p></p>
                                    <p></p>
                                    <button type="button " class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" id="guardar_relacion_titulo" >Guardar</button>

                                </div>

                            </div>

                    </div>
                </div>
            </div>
        </div>
        @endif
            @if($estado_reg == 1)
                @if($consultar_reg->id_estado == 0)
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <h4 class="tw:text-center">Editar número de oficio de la relación de títulos</h4>

                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <form id="form_editar_relacion_titulos" class="" action="{{url("/titulacion/editar_num_relac_titulos/")}}" role="form" method="POST" >
                                    {{ csrf_field() }}
                                    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[8.3333%] tw:px-2">
                                        <div class="tw:mb-4">
                                            <label for="numero_titulo">Número de oficio de la relación de títulos</label>
                                            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="hidden"  id="id_relacion_titulo" name="id_relacion_titulo"  value="{{ $consultar_reg->id_relacion_titulo }}"  required>

                                            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="numero_relacion_titulo1" name="numero_relacion_titulo1" onkeyup="javascript:this.value=this.value.toUpperCase();"   value="{{ $consultar_reg->numero_oficio }}"  required>

                                        </div>
                                    </div>
                                </form>
                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                                    <p></p>
                                    <p></p>
                                    <button type="button " class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="editar_relacion_titulo" >Editar</button>

                                </div>
                                <div class="tw:w-full tw:lg:w-2/12 tw:px-2">
                                    <p></p>
                                    <p></p>
                                    <button type="button " class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="autorizar" >Autorizar</button>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
                <x-panel.modal id="modal_autorizacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                            <form  class="" action="{{url("/titulacion/autorizar_num_relac_titulos/$consultar_reg->id_relacion_titulo")}}" role="form" method="POST" >
                                {{ csrf_field() }}
                                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                                    
                                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Autorizacion de datos del estudiante</h4>
                                </div>
                                <div class="tw-modal-cuerpo">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                                            <h4>¿ Seguro que quiere autorizar número de oficio de la relación de títulos?</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                                    <button   type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Aceptar</button>
                                </div>
                            </form>
                        
                    
                </x-panel.modal>
                    @endif
                    @if($consultar_reg->id_estado == 1)
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                                <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                    <div class="tw:p-5 tw:sm:p-6">
                                        <h4 class="tw:text-center">Número de oficio de la relación de títulos</h4>
                                        <h2 class="tw:text-center">{{ $consultar_reg->numero_oficio }}</h2>
                                        <p class="tw:text-center"><button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.open('{{url('/titulacion/pdf_relacion_titulos/'.$consultar_reg->id_relacion_titulo)}}')">Imprimir oficio </button></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

            @endif


            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="tw:mb-4 tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:rounded-t-2xl tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-5 tw:py-4 tw:text-center">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <thead>
                                <tr>
                                    <th>NÚMERO DE CUENTA</th>
                                    <th>CARRERA</th>
                                    <th>NOMBRE DEL EGRESADO TITULADO</th>
                                    <th>FECHA TITULACIÓN</th>
                                    <th>FOLIO DEL TÍTULO</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($array_alumnos as $alumnos)
                                <tr>
                                    <td>{{ $alumnos['cuenta'] }}</td>
                                    <td>{{ $alumnos['carrera'] }}</td>
                                    <td>{{ $alumnos['nombre'] }}</td>
                                    <td>{{ $alumnos['fecha_titulacion'] }}</td>
                                    @if($alumnos['id_numero_titulo'] == 0)
                                        <td style="color: #942a25">No cuenta con folio de título.</td>
                                    @else
                                        <td>{{ $alumnos['numero_titulo'] }}</td>
                                    @endif
                                </tr>
                                @endforeach

                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                </div>

            </div>
    </main>

                <script type="text/javascript">
                    $(document).ready( function() {
                        $('#fecha_dia').datepicker({
                            daysOfWeekDisabled: [0,6],
                            autoclose: true,
                            language: 'es',

                        });

                        $("#ver_consulta_fecha").click(function (){

                            var fecha_dia=$("#fecha_dia1").val();
                            var fecha_dia = fecha_dia.split("/").reverse().join("-");
                            var fecha_dia = fecha_dia.split("-").reverse().join("-");

                            window.location.href='/titulacion/consultar_fecha_dia_relacion_doc/'+fecha_dia ;

                        });
                        $("#ver_consulta_fecha2").click(function (){

                            var fecha_dia=$("#fecha_dia2").val();
                            var fecha_dia = fecha_dia.split("/").reverse().join("-");
                            var fecha_dia = fecha_dia.split("-").reverse().join("-");

                            window.location.href='/titulacion/consultar_fecha_dia_relacion_doc/'+fecha_dia ;

                        });
                        $("#guardar_relacion_titulo").click(function (){
                            var numero_relacion_titulo=$("#numero_relacion_titulo").val();
                            if(numero_relacion_titulo != ''){
                                $("#guardar_relacion_titulo").attr("disabled", true);
                                $("#form_guardar_relacion_titulos").submit();

                                swal({
                                    type: "success",
                                    title: "Registro exitoso",
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                            }else {

                                    swal({
                                        position: "top",
                                        type: "warning",
                                        title: "Ingresa número de oficio de la relación de titulos",
                                        showConfirmButton: false,
                                        timer: 3500
                                    });

                            }
                        });
                        $("#editar_relacion_titulo").click(function (){
                            var numero_relacion_titulo=$("#numero_relacion_titulo1").val();
                            if(numero_relacion_titulo != ''){
                                $("#editar_relacion_titulo").attr("disabled", true);
                                $("#form_editar_relacion_titulos").submit();

                                swal({
                                    type: "success",
                                    title: "Registro exitoso",
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                            }else {

                                swal({
                                    position: "top",
                                    type: "warning",
                                    title: "Ingresa número de oficio de la relación de títulos",
                                    showConfirmButton: false,
                                    timer: 3500
                                });

                            }
                        });
                    });
                    $("#autorizar").click(function (){
                        $("#modal_autorizacion").modal('show');

                    });


                </script>



</div>
@endsection