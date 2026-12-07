@extends('layouts.panel')
@section('title', 'Aspectos de evaluación')
@include('partials.panel.recursos_app', ['datatables' => true])
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Aspectos de evaluación" :migas="['Investigación' => null]" />

    <x-panel.tarjeta titulo="Aspectos de evaluación">
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal-aspecto">+ Agregar</x-panel.boton>
        </x-slot:acciones>
        <x-panel.tabla id="table-aspectos" compacta>
            <thead>
            <tr>
                <th>#</th>
                <th>Descripción</th>
                <th class="tw:text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($aspectos as $aspecto)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $aspecto->descripcion_a }}</td>
                    <td>
                        <div class="tw:flex tw:justify-end tw:gap-2">
                            <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                           data-target="#modal-edit-aspecto{{ $aspecto->id_aspecto }}">Editar</x-panel.boton>
                            <form action="{{ route('investigacion-jd-aspecto.destroy', $aspecto->id_aspecto) }}" method="POST"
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

    @foreach ($aspectos as $aspecto)
        @include('investigacion.aspectos.edit')
    @endforeach
    @include('investigacion.aspectos.create')
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#table-aspectos').DataTable({ pageLength: 10, lengthMenu: [[10, 20, 50, -1], [10, 20, 50, 'Todos']] });
            @if($errors->any() && old('id_aspecto'))
                $('#modal-edit-aspecto{{ old('id_aspecto') }}').modal('show');
            @elseif($errors->any())
                $('#modal-aspecto').modal('show');
            @endif
        });
    </script>
@endpush
