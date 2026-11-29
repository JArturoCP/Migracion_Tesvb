@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <form id="form_encuesta" class="" action="{{url("/tutoria/guardar_encuesta/")}}" role="form" method="POST" >
        {{ csrf_field() }}
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
        <thead>
        <tr>
            <th>pregunta</th>
            <th>opcion 1</th>
            <th>opcion 2</th>
            <th>opcion 3</th>
            <th>opcion 4</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Pregunta 1 cuestionario sobre algo</td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio1" value="1" ></label></td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio1" value="2" ></label></td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio1" value="3" ></label></td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio1" value="4" ></label></td>
        </tr>
        <tr>
            <td>Pregunta 2 cuestionario sobre algo</td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio2" value="1" ></label></td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio2" value="2" ></label></td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio2" value="3" ></label></td>
            <td><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input type="radio" name="optradio2" value="4" ></label></td>
        </tr>
        </tbody>
    </table>
</div>



</div>
    </form>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:md:w-2/12 tw:md:ml-[41.6667%] tw:px-2">
        <button type="button" id="siguiente" class="tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700" >Siguiente</button>
    </div>
</div>
<script type="text/javascript">
    $(document).ready( function() {
     $("#siguiente").click(function (){

         var  optradio1 = $('input[name="optradio1"]:checked').val();
         var  optradio2 = $('input[name="optradio2"]:checked').val();

         if(optradio1 != undefined && optradio2 != undefined ){
             $("#siguiente").attr("disabled", true); // se utiliza para bloquear el boton
             $("#form_encuesta").submit(); // se utiliza para el submit del formulario

         }else{
               TNotify.alert("Pregunta vacia");

         }


     });
    });
</script>
</div>
@endsection

