@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
             <div class="tw:w-3/12 tw:ml-[25%] tw:px-2"> <h3>Reporte semestral</h3></div>       
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-3/12 tw:ml-[25%] tw:px-2">
    <button type="button" class="tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:text-center" onclick="window.open
    ('{{url('/tutorias/reportecoordinador/tutorias_reportesemestralcarrera/'.$id_asigna_coordinador)}}')">Imprimir</button>
    </div>       
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
<div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
<div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
    <thead>
      <tr>
        <th>No.</th>
        <th>Nombre</th>
        <th>Grupo</th>
        <th>Observaciones</th>
      </tr>
    </thead>
    <tbody>
        @foreach($array_tutores as $key => $tutores)
      <tr>
        <td>{{ $key + 1}}</td>
        <td>{{ $tutores['nombre_tutor']}}</td>
        <td>{{ $tutores['grupo']}}</td>
        @if($tutores['estado_observacion'] == 1)
        <td> <botton title="agregar observacion" id="{{$tutores['id_asigna_generacion']}}" 
        class="agregar_observacion tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">agregar </botton>
        @elseif($tutores['estado_observacion'] == 2)
        <td><botton title="editar_observacion" id="{{$tutores['id_asigna_generacion']}}" 
        class="editar_observacion tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">editar </botton>
        </td>
        @endif
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</div>

<!-- Modal -->
<x-panel.modal id="modal_agregar_observacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="exampleModalLongTitle">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="exampleModalLongTitle">Agregar Observación</h5>
        
      </div>
      <div class="tw-modal-cuerpo">
        <form id="form_agregar_observacion" class="" action="{{url("/tutorias/reportecoordinador/guardar_observacion")}}" role ="from" method="POST">
        {{csrf_field()}}
        <input type="hidden" id="id_asigna_gen" name="id_asigna_gen" value="">
        <div class = "row"> 
          <div class = "col-md-10" col-md-offset-1>
          <div align="center">
                        <h5>Tutorias</h5>
                      </div>
        <div class="tw:mb-4">
          <label>Agregar Observación</label>
          <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="observacion" name="observacion" rows="3" 
          onkeyup="javascript::this.values=this.value.toUpperCase();" required></textarea>
          <small>Las observaciones deben contener un máximo de 38 caracteres.</small>
        </div>  
        </div> 
        </div>
        </form>
      </div>
      <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
        <button type="button" id="guardar_observacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>
      </div>
    
  
</x-panel.modal>

<!-- Modal -->
<x-panel.modal id="modal_mod_observacion" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="exampleModalLongTitle">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="exampleModalLongTitle">Editar Observación</h5>
        
      </div>
      <div class="tw-modal-cuerpo">
        <div id="contenedor_mod_observacion">

        </div>

      </div>
      <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
        <button type="button" id="guardar_mod_observacion" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>
      </div>
    
  
</x-panel.modal>


<script>

$(document).ready(function(){
  
  $(".agregar_observacion").click(function (){

  var id_asigna_generacion = $(this).attr('id');
  //TNotify.alert(id_asigna_generacion);
       $('#id_asigna_gen').val(id_asigna_generacion);
       $('#modal_agregar_observacion').modal('show');
  });
  $("#guardar_observacion").click(function(){
  
    var observacion = $('#observacion').val();
  if(observacion == ''){
      TNotify.alert("Agrega observacion");
  }else{
    $("#form_agregar_observacion").submit();
    $("#guardar_observacion").attr("disabled",true);
  }
  });
  $(".editar_observacion").click(function(){
    var id_asigna_generacion = $(this).attr('id');
    $.get("/tutorias/reportecoordinador/editar_observacion_tutor/"+id_asigna_generacion, function(request){
       $("#contenedor_mod_observacion").html(request);
       $("#modal_mod_observacion").modal('show');
    });

  });
  $("#guardar_mod_observacion").click(function(){
    var observacion = $('#observacion_mod').val();
  if(observacion == ''){
      TNotify.alert("Agrega observacion");
  }else{
    $("#form_mod_observacion").submit();
    $("#guardar_mod_observacion").attr("disabled",true);
  }
  });
});


</script>
</div>
@endsection