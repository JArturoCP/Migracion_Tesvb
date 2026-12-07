@extends('layouts.panel')
@section('title', 'Registro de dictamen')
@include('partials.panel.recursos_app', ['datatables' => true])
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Registro de dictamen" :migas="['Investigación' => null]" />

    <x-panel.tarjeta titulo="Registro de dictamen">
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal-resultado">+ Agregar</x-panel.boton>
        </x-slot:acciones>
        <x-panel.tabla id="table-resultados" compacta>
            <thead>
            <tr>
                <th>#</th>
                <th>Descripción</th>
                <th class="tw:text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($resultados as $resultado)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $resultado->descripcion_r }}</td>
                    <td>
                        <div class="tw:flex tw:justify-end tw:gap-2">
                            <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                           data-target="#modal-edit-resultado{{ $resultado->id_resultado }}">Editar</x-panel.boton>
                            <form action="{{ route('investigacion-jd-resultado.destroy', $resultado->id_resultado) }}" method="POST"
                                  onsubmit="return TNotify.confirmAction(event, this, '¿Eliminar este registro? No se puede deshacer.')">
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

    @foreach ($resultados as $resultado)
        @include('investigacion.resultados.edit')
    @endforeach
    @include('investigacion.resultados.create')
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#table-resultados').DataTable({ pageLength: 10, lengthMenu: [[10, 20, 50, -1], [10, 20, 50, 'Todos']] });
            @if($errors->any() && old('id_resultado'))
                $('#modal-edit-resultado{{ old('id_resultado') }}').modal('show');
            @elseif($errors->any())
                $('#modal-resultado').modal('show');
            @endif
        });
    </script>
@endpush
