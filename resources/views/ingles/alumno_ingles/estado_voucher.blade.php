@extends('layouts.panel')
@section('title', 'Revisión de Carga academica ingles')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
@include('ingles.alumno_ingles.estilos')

<main class="ingles-estudiante ingles-inicio">
    <h1 class="ingles-titulo">Carga académica de inglés</h1>
<!-- Modal de estado de voucher -->
<x-panel.modal id="modal_estado_voucher" tamano="md" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        
        <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Carga académica de inglés</h4>
      </div>
      <div class="tw-modal-cuerpo">
        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:text-center">Todavia no te autorizan tu voucher de pago, dirígete al apartado de "Cargar voucher de pago" para subirlo y poder continuar</div>
      </div>
      <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
        <button type="button" class="ingles-boton tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Aceptar</button>
      </div>
    
  
</x-panel.modal>
</main>

<script>
  $(document).ready(function(){

    $("#modal_estado_voucher").modal("show");

  });

</script>

</div>
@endsection
