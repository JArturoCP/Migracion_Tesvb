@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
   <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
       <div class="tw:w-full tw:md:w-10/12 tw:ml-[8.3333%] tw:px-2">
           <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-brand-200 tw:bg-brand-50 tw:text-brand-700">
               <h3> Grupos del periodo {{ $nombre_periodo }}</h3>
           </div>
       </div>
   </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        @foreach($array_grupos_tutorias as $grupo_tutorias)
                                    <div class="tw:w-full tw:md:w-4/12 tw:ml-[8.3333%] tw:px-2" >
                                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:text-gray-800 tw:dark:text-white/90">
                                            <div class="tw:p-5 tw:sm:p-6">
                                                @if($grupo_tutorias['id_estado_semestre'] == 0)
                                                 <p class="tw:text-center">   <button type="button" class="agregar_semestre tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $grupo_tutorias['id_asigna_tutor']  }}">Agregar semestre</button></p>


                                                @else
                                                    <h3 class="tw:text-center"> Semestre: {{ $grupo_tutorias['nombre_semestre'] }}</h3>
                                                    <p class="tw:text-center">   <button type="button" class="editar_semestre tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-id="{{ $grupo_tutorias['id_asigna_tutor']  }}">Editar semestre</button></p>
                                                    <p class="tw:text-center">   <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick="window.location='{{ url('/tutorias/ver_estudiantes_grupo/'.$grupo_tutorias['id_asigna_tutor'] ) }}'">Ver estudiantes</button></p>


                                                @endif
                                                    <h5 class="tw:text-center">Generación: {{ $grupo_tutorias['generacion'] }}</h5>
                                                    <h5 class="tw:text-center">Grupo: {{ $grupo_tutorias['grupo'] }}</h5>
                                                    <p class="tw:text-center"> Tutor: {{ $grupo_tutorias['nombre'] }}</p>

                                            </div>
                                        </div>
                                    </div>

                        @endforeach
                        </div>
   {{---modal_agregar_semestre_grupo--}}
   <x-panel.modal id="modal_agregar_semestre_grupo" tamano="md" sin-relleno clase-cerrar="close">
               <form class="" id="formulario_guardar_semestre" action="{{url("/tutorias/guardar_registro_semestre/")}}" role="form" method="POST" >
                   {{ csrf_field() }}
                   <div class="tw:px-6 tw:pt-6 tw:pr-14">
                       <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Agregar semestre grupo</h4>
                       
                   </div>
                   <div class="tw-modal-cuerpo">
                   <div id="contenedor_agregar_semestre_grupo">


                   </div>
                   </div>
               </form>
                   <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                       <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                       <button type="button" id="guardar_registro" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Guardar</button>
                   </div>

           

       
   </x-panel.modal>
   {{---modal_modificar_semestre_grupo--}}
   <x-panel.modal id="modal_modificar_semestre_grupo" tamano="md" sin-relleno clase-cerrar="close">
               <form class="" id="formulario_guardar_mod_semestre" action="{{url("/tutorias/guardar_modificacion_semestre/")}}" role="form" method="POST" >
                   {{ csrf_field() }}
                   <div class="tw:px-6 tw:pt-6 tw:pr-14">
                       <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Modificar semestre grupo</h4>
                       
                   </div>
                   <div class="tw-modal-cuerpo">
                       <div id="contenedor_modificar_semestre_grupo">


                       </div>
                   </div>
               </form>
               <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                   <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                   <button type="button" id="guardar_modificacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Guardar</button>
               </div>

           

       
   </x-panel.modal>


   <script type="text/javascript">

       $(document).ready(function() {

           $(".agregar_semestre").click(function(){
               var id_asigna_tutor=$(this).data("id");
               $.get("/tutorias/agregar_semestre_grupo/"+id_asigna_tutor,function(request){
                   $("#contenedor_agregar_semestre_grupo").html(request);
                   $("#modal_agregar_semestre_grupo").modal('show');

               });
           });
           $("#guardar_registro").click(function (){
               var id_grupo_tutorias = $("#id_grupo_tutorias").val();
               if( id_grupo_tutorias == null){
                   TNotify.alert('Selecciona semestre');
               }else{
                   $("#formulario_guardar_semestre").submit();
                   $("#guardar_registro").attr("disabled", true);
               }
           });
           $(".editar_semestre").click(function (){
               var id_asigna_tutor=$(this).data("id");
               $.get("/tutorias/modificar_semestre_grupo/"+id_asigna_tutor,function(request){
                   $("#contenedor_modificar_semestre_grupo").html(request);
                   $("#modal_modificar_semestre_grupo").modal('show');

               });
           });
           $("#guardar_modificacion").click(function (){

                   $("#formulario_guardar_mod_semestre").submit();
                   $("#guardar_modificacion").attr("disabled", true);

           });
       });
   </script>



</div>
@endsection
