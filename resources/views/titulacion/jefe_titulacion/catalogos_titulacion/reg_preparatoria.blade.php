@extends('layouts.panel')
@section('title', 'Titulacion')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-5/12 tw:lg:ml-[25%] tw:px-2">
                <x-panel.encabezado titulo="Preparatorias" :migas="['Titulación' => null]" />
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-2/12 tw:lg:ml-[41.6667%] tw:px-2">
                <p class="tw:text-center">Agregar preparatoria<button data-toggle="modal"  data-tooltip="true" data-placement="left" title="Agregar otra preparatoria" data-target="#modal_agregar_preparatoria" type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >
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
                        <th>Número</th>
                        <th>Nombre de la preparatoria</th>
                        <th>Nombre de la entidad</th>
                        <th>Tipo de estudio antecedente</th>
                        <th>Tipo educativo antecedente</th>
                        <th>Editar</th>


                    </tr>
                    </thead>
                    <tbody>
                    <?php $numero=0; ?>
                    @foreach($preparatorias as $preparatoria)
                        <tr>
                            <?php $numero++; ?>
                            <td>{{ $numero }}</td>
                            <td>{{$preparatoria->preparatoria}} </td>
                            <td>{{$preparatoria->nom_entidad}}</td>
                                <td>{{$preparatoria->tipo_estudio_antecedente}}</td>
                                <td>{{$preparatoria->tipo_educativo_atecedente}}</td>
                                <td class="tw:text-center">
                                    <button class="editar_preparatoria tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="{{ $preparatoria->id_preparatoria }}">Editar preparatoria</button>
                                </td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>
</div>
            </div>
        </div>

    </main>
    {{-- Modal agregar preparatoria--}}
    <x-panel.modal id="modal_agregar_preparatoria" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">

                <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    
                    <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar preparatoria</h4>
                </div>
                <form class="" id="form_reg_preparatoria" action="{{url("/titulacion/guardar_nueva_preparatoria/")}}" role="form" method="POST" >
                    {{ csrf_field() }}

                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <div class="tw:mb-4">
                                <label for="nombre_preparatoria">Nombre preparatoria</label>
                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="nombre_preparatoria"  name="nombre_preparatoria" rows="2"  onkeyup="javascript:this.value=this.value.toUpperCase();" type="text"  required></textarea>
                            </div>

                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                    <div class="dropdown">
                        <label for="id_decision">Selecciona entidad federativa de la preparatoria</label>
                        <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_entidad_federativa" name="id_entidad_federativa" >
                            <option disabled selected hidden>Selecciona una opción</option>
                            @foreach($estados as $estado)
                                <option value="{{$estado->id_entidad_federativa}}"> {{$estado->nom_entidad }}</option>
                            @endforeach
                        </select>
                    </div>
                        </div>
                    </div>

                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                            <div class="dropdown">
                                <label for="id_decision">Selecciona tipo de estudio de antecedente</label>
                                <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="id_tipo_estudio_antecedente" name="id_tipo_estudio_antecedente" >
                                    <option disabled selected hidden>Selecciona una opción</option>
                                    @foreach($tipo_estudio_antecedente as $tipo)
                                        <option value="{{$tipo->id_tipo_estudio_antecedente}}"> {{$tipo->tipo_estudio_antecedente }} (tipo educativo: {{$tipo->tipo_educativo_atecedente }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        </div>
                    </div>

                </form>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                    <button  type="button" id="guardar_preparatoria" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" >Guardar</button>
                </div>

            

        
    </x-panel.modal>



    <x-panel.modal id="modal_modificar_preparatoria" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
                <form id="form_editar_preparatoria" class="" action="{{url("/titulacion/guardar_modificacion_preparatoria/")}}" role="form" method="POST" >
                    {{ csrf_field() }}
                    <div class="tw:px-6 tw:pt-6 tw:pr-14">
                        
                        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Modificar preparatoria</h4>
                    </div>
                    <div class="tw-modal-cuerpo">
                        <div id="contenedor_modificar_preparatoria">
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                        <button  type="submit" style="" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"  >Guardar modificación</button>
                    </div>
                </form>
            
        
    </x-panel.modal>



    <script type="text/javascript">
        $(document).ready( function() {
            $("#guardar_preparatoria").click(function (){
                var nombre_preparatoria = $("#nombre_preparatoria").val();
                if( nombre_preparatoria != ''){
                    var id_entidad_federativa = $("#id_entidad_federativa").val();
                    if( id_entidad_federativa != null){
                        var id_tipo_estudio_antecedente = $("#id_tipo_estudio_antecedente").val();
                        if( id_tipo_estudio_antecedente != null) {
                            $("#form_reg_preparatoria").submit();
                            $("#guardar_preparatoria").attr("disabled", true);
                        }else{
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona tipo de estudio de antecedente",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }



                    }else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Selecciona entidad federativa de la preparatoria",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }

                }else{
                    swal({
                        position: "top",
                        type: "warning",
                        title: "Ingresa nombre de la preparatoria.",
                        showConfirmButton: false,
                        timer: 3500
                    });
                }
            });
            $(".editar_preparatoria").click(function (){
                var id_preparatoria =$(this).attr('id');

                $.get("/titulacion/modificar_preparatoria/"+id_preparatoria,function(request){
                    $("#contenedor_modificar_preparatoria").html(request);
                    $("#modal_modificar_preparatoria").modal('show');

                });
            });
            $('#aceptar_registro').click(function (){
                $("#aceptar_registro").attr("disabled", true);
                swal({
                    type: "success",
                    title: "Registro exitoso",
                    showConfirmButton: false,
                    timer: 1500
                });
            });

        });
    </script>
</div>
@endsection