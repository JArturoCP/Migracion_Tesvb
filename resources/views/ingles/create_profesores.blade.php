@extends('layouts.panel')
@section('title', 'Creación Docentes')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

<main>
<!-- Modal para agregar facilitador -->
<x-panel.modal id="modal_agregar_facilitador" tamano="lg" sin-relleno clase-cerrar="close" aria-labelledby="myModalLabel">
      <form data-panel-envio id="form_profesores_ingles" class="" role="form" method="POST">
        {{ csrf_field() }}
        <div class="tw:px-6 tw:pt-6 tw:pr-14">
          
          <h4 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="myModalLabel">Agregar Facilitador</h4>
        </div>
        <div class="tw-modal-cuerpo">
          <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="nombre_docente">Nombre Completo</label>
                <input type="text" id="nombre_profesor" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11 tw:uppercase" name="nombre_profesor" data-panel-etiqueta="el nombre" maxlength="100" placeholder="Nombre" required>
              </div>
            </div>
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="apellido_paterno">Apellido Paterno</label>
                <input type="text" id="ap_paterno" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11 tw:uppercase" name="ap_paterno" data-panel-etiqueta="el apellido paterno" maxlength="100" placeholder="Apellido Paterno" required>
              </div>
            </div>
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="apellido_materno">Apellido Materno</label>
                <input type="text" id="ap_materno" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11 tw:uppercase" name="ap_materno" data-panel-etiqueta="el apellido materno" maxlength="100" placeholder="Apellido Materno" required>
              </div>
            </div>
          </div>
          <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="nivel_ingles">Sexo</label>
                <select name="sexo" data-panel-etiqueta="el sexo" id="sexo" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                  <option value="" disabled selected>Selecciona ...</option>
                  @foreach($sexos as $sexo)
                    <option value="{{$sexo->id_sexo}}" >{{$sexo->descripcion}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="nivel_ingles">Nivel ingles</label>
                <select name="nivel_ingles" data-panel-etiqueta="el nivel de inglés" id="nivel_ingles" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                  <option value="" disabled selected>Selecciona nivel de ingles...</option>
                  @foreach($nivel_ingles as $nivel)
                    <option value="{{$nivel->id_nivel_ingles}}" >{{$nivel->descripcion}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="titulo">Certificado o Constancia</label>
                <select name="titulo" data-panel-etiqueta="el tipo de certificado o constancia" id="titulo" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                  <option value="" disabled selected>Selecciona ...</option>
                  @foreach($titulos as $titulo)
                    <option value="{{$titulo->id_titulo}}" >{{$titulo->descripcion}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-4/12 tw:px-2">
              <div class="tw:mb-4">
                <label for="fecha_termino">Fecha emision de Constancia o Certificado</label>
                <input class="datepicker fecha_termino tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="text" id="fecha_termino" name="fecha_termino" data-flatpickr-date="Y/m/d" data-flatpickr-min-days="0" data-panel-etiqueta="la fecha de emisión" data-date-format="yyyy/mm/dd" placeholder="AAAA/MM/DD" required>
              </div>
            </div>
          </div>
        </div>
        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
          <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"><span class="fa fa-floppy-o" aria-hidden="true"></span> Guardar datos</button>
        </div>
      </form>
    
  
</x-panel.modal>
</main>

<script type="text/javascript">
  $(document).ready(function(){

    $("#modal_agregar_facilitador").modal("show");


  });
</script>

@include('partials.panel.validacion_envio')
</div>
@endsection
