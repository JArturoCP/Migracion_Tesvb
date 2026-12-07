@extends('layouts.panel')
@section('title', 'Líneas de investigación')
@include('partials.panel.recursos_app', ['datatables' => true])
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Líneas de investigación" :migas="['Investigación' => null]" />

    <x-panel.tarjeta titulo="Líneas de investigación">
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal_lineas">+ Agregar línea</x-panel.boton>
        </x-slot:acciones>
        <x-panel.tabla id="table-lineas" compacta>
            <thead>
            <tr>
                <th>#</th>
                <th>Clave</th>
                <th>Descripción</th>
                <th>Carrera</th>
                <th class="tw:text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($lineas as $linea)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><x-panel.badge tono="gris">{{ $linea->clave_linea }}</x-panel.badge></td>
                    <td>{{ $linea->descripcion_l }}</td>
                    <td>
                        @if($linea->carrera)
                            {{ $linea->carrera->nombre }}
                        @else
                            <span class="tw:text-gray-400">Sin carrera</span>
                        @endif
                    </td>
                    <td>
                        <div class="tw:flex tw:justify-end tw:gap-2">
                            <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                           data-target="#modal_edit_lineas{{ $linea->id_linea }}">Editar</x-panel.boton>
                            <form action="{{ route('investigacion-jd-linea.destroy', $linea->id_linea) }}" method="POST"
                                  onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar la línea? No se puede deshacer.')">
                                @csrf
                                @method('DELETE')
                                <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm">Eliminar</x-panel.boton>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </x-panel.tabla>
    </x-panel.tarjeta>

    @foreach ($lineas as $linea)
        @include('investigacion.lineas.edit')
    @endforeach
    @include('investigacion.lineas.create')
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#table-lineas').DataTable({ pageLength: 10, lengthMenu: [[10, 20, 50, -1], [10, 20, 50, 'Todos']] });
            @if($errors->any() && old('id_linea'))
                $('#modal_edit_lineas{{ old('id_linea') }}').modal('show');
            @elseif($errors->any())
                $('#modal_lineas').modal('show');
            @endif
        });
    </script>
@endpush
