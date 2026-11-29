@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">

<main>
<!-- Modal para comentario de seguimiento -->
<x-panel.modal id="modal_comentario" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
      <form data-panel-envio action="{{ url('/seguimiento_tutorias/formulario/comentario/') }}" class="" role="form" method="POST">
        {{ csrf_field() }}
        <div class="tw:px-6 tw:pt-6 tw:pr-14">
          <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="myModalLabel">Comentario</h4>
          
        </div>
        <div class="tw-modal-cuerpo">
          <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="per" name="per" value=" {{ $come->per }}">
          <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_asigna_tutor" name="id_asigna_tutor" value=" {{ $come->id_asigna_tutor }}">
          <p>Observaciones:</p>
          <p>En caso de No cumplir describir en Observaciones las causas</p>
          <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="3" name="comentarios" data-panel-etiqueta="el comentario" id="comentarios" required></textarea>
        </div>
        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
          <button type="submit" id="siguiente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>
        </div>
      </form>
    
  
</x-panel.modal>
</main>

<script>
  $(document).ready(function(){

    $("#modal_comentario").modal("show");

  });

</script>

@include('partials.panel.validacion_envio')
</div>
@endsection
