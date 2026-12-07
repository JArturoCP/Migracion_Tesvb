@extends('layouts.panel')
@section('title', 'Incidencias')
@include('partials.panel.recursos_app', ['datepicker' => true])
@section('content')
<div class="tw-pantalla">

<main>
<!-- Modal para subir evidencia -->
<x-panel.modal id="modal_cargar_evidencia" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        
        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="myModalLabel">Subir evidencia de conocimiento que no requiere autorización de jefe inmediato<span class="tw:mt-1 tw:block tw:text-sm tw:font-normal tw:text-gray-500 tw:dark:text-gray-400">
          Tipo de evidencia: {{ $tipo_evidencia->nombre_evidencia }}</span></h4>
      </div>
      <div class="tw-modal-cuerpo">
        <form data-panel-envio id="form_enviar_evidencia" action="{{url('/incidencias/guardar_evidencia_fecha_solicita/'.$tipo_evidencia->id_tipo_evid.'/'.$tipo_fecha)}}" role="form" method="POST" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="tw:mb-4">
            <label>Instrucciones: </label><br>
            <label> Para poder subir la evidencia correspondiente es necesario que su archivo, que desea subir este en formato PDF y que este legible.</label>
          </div>
          <div class="tw:mb-4" id="fecha_r1">
            <label for="fecha_requerida">Fecha requerida:</label>
            <input class="datepicker fecha_requerida1 tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="text" id="fecha_req1" name="fecha_req1" data-panel-etiqueta="la fecha solicitada" required data-date-format="yyyy/mm/dd" placeholder="DD/MM/AAAA">
          </div>
          <div class="tw:mb-4">
            <label for="archivo_subir">Archivo a subir:</label>
            <input class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:dark:text-gray-400 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" id="arch_evidencia" name="arch_evidencia" data-panel-etiqueta="el archivo PDF" data-panel-archivo="pdf" type="file" accept="application/pdf" required />
          </div>
          @if($tipo_evidencia->id_tipo_evid == 1 || $tipo_evidencia->id_tipo_evid == 3 ||  $tipo_evidencia->id_tipo_evid == 5  ||  $tipo_evidencia->id_tipo_evid == 6)
          <div class="tw:mb-4">
            <label for="archivo_subir">Número de folio:</label>
            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" onkeyup="javascript:this.value=this.value.toUpperCase();" id="no_folio" name="no_folio" data-panel-etiqueta="el número de folio" type="text" placeholder="Ingresa número de folio" required>
          </div>
          @endif
        </form>
      </div>
      <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
        <button type="button" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
        <button id="enviar_evidencia" type="submit" form="form_enviar_evidencia" class="tw:whitespace-nowrap tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar Evidencia</button>
      </div>
    </x-panel.modal>
</main>

<script>
$(function () {
    $("#modal_cargar_evidencia").modal("show");
    $(".fecha_requerida1").datepicker({pickTime: false, autoclose: true, language: "es", startDate: "-7d"});
});
</script>

@include('partials.panel.validacion_envio')
</div>
@endsection
