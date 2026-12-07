@extends('layouts.panel')
@section('title', 'Resultados del examen de conocimientos generales')

@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">
  <x-panel.encabezado titulo="Resultados del examen de conocimientos generales" :migas="['Examen general de conocimientos' => route('admin_examen_conocimientos')]" />
  <p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Consulta el reporte de resultados de cada docente activo.</p>

  <x-panel.tarjeta titulo="Listado de docentes" sin-relleno>
    <x-slot:acciones>
      <x-panel.boton variante="secundario" tamano="sm" class="tw:whitespace-nowrap" href="{{ route('admin_examen_conocimientos') }}"><i class="fa fa-arrow-left"></i> Regresar</x-panel.boton>
      <x-panel.boton variante="exito" tamano="sm" class="tw:whitespace-nowrap" href="{{ route('admin.examen_general.excel') }}"><i class="fa fa-download"></i> Exportar Excel</x-panel.boton>
    </x-slot:acciones>

    @if(count($docentes) > 0)
    <div class="tw-tabla-contenedor tw:overflow-x-auto">
      <table class="tw-tabla tw-tabla-rayas" id="tab_pag1">
        <thead>
          <tr>
            <th class="tw:text-center">#</th>
            <th>Nombre completo</th>
            <th class="tw:text-center">Estado</th>
            <th class="tw:text-center">Escolaridad</th>
            <th class="tw:text-center">Resultados obtenidos</th>
          </tr>
        </thead>

        <tbody>
          @foreach($docentes as $index => $docente)
          <tr>
            <td class="tw:text-center">{{ $index + 1 }}</td>
            <td class="tw:font-medium tw:text-gray-800 tw:dark:text-white/90">{{ $docente->nombre }}</td>
            <td class="tw:text-center"><x-panel.badge tono="exito">Activo</x-panel.badge></td>
            <td class="tw:text-center">{{ $docente->escolaridad ?? '' }}</td>
            <td class="tw:text-center">
              <x-panel.boton variante="contorno-primario" tamano="sm" class="tw:whitespace-nowrap" href="{{ route('admin.examen_general.pdf', $docente->id_personal) }}"><i class="fa fa-file-pdf-o"></i> Ver resultados</x-panel.boton>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="tw:p-5 tw:sm:p-6">
      <x-panel.vacio titulo="Sin docentes" mensaje="No hay docentes activos registrados." />
    </div>
    @endif
  </x-panel.tarjeta>

<script>
  if ($('#tab_pag1').length) {
    $('#tab_pag1').DataTable();
  }
</script>

</div>
@endsection
