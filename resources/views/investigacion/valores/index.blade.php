@extends('layouts.panel')
@section('title', 'Registro de métricas')
@include('partials.panel.recursos_app', ['datatables' => true])
@include('partials.panel.avisos_modulos')

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>
    <x-panel.encabezado titulo="Registro de métricas" :migas="['Investigación' => null]" />

    <x-panel.tarjeta titulo="Registro de métricas">
        <x-slot:acciones>
            <x-panel.boton tamano="sm" data-toggle="modal" data-target="#modal-valor">+ Agregar</x-panel.boton>
        </x-slot:acciones>
        <x-panel.tabla id="table-valores" compacta>
            <thead>
            <tr>
                <th>#</th>
                <th>Descripción</th>
                <th class="tw:text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($valores as $valor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $valor->descripcion_v }}</td>
                    <td>
                        <div class="tw:flex tw:justify-end tw:gap-2">
                            <x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal"
                                           data-target="#modal-edit-valor{{ $valor->id_valor }}">Editar</x-panel.boton>
                            <form action="{{ route('investigacion-jd-valor.destroy', $valor->id_valor) }}" method="POST"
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

    @foreach ($valores as $valor)
        @include('investigacion.valores.edit')
    @endforeach
    @include('investigacion.valores.create')
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#table-valores').DataTable({ pageLength: 10, lengthMenu: [[10, 20, 50, -1], [10, 20, 50, 'Todos']] });
            @if($errors->any() && old('id_valor'))
                $('#modal-edit-valor{{ old('id_valor') }}').modal('show');
            @elseif($errors->any())
                $('#modal-valor').modal('show');
            @endif
        });
    </script>
@endpush
