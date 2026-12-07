@extends('layouts.panel')
@section('title', 'Docentes en plantilla')

@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">

<x-panel.encabezado titulo="Docentes candidatos a plantilla" :migas="['Examen general de conocimientos' => route('admin_examen_conocimientos')]">
    <x-slot:extra>
        <x-panel.boton tamano="sm" class="tw:whitespace-nowrap" href="{{ route('admin.examen_general.nuevos_docentes') }}"><i class="fa fa-user-plus"></i> Registrar docentes de nuevo ingreso</x-panel.boton>
    </x-slot:extra>
</x-panel.encabezado>
<p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Agrega a la plantilla a los docentes que aprobaron el examen o quita a los que ya están incorporados.</p>

<div class="tw:grid tw:grid-cols-1 tw:gap-6 tw:xl:grid-cols-2">

    <x-panel.tarjeta titulo="Docentes aprobados" subtitulo="Pendientes de incorporar a la plantilla." sin-relleno>
        <div class="tw-tabla-contenedor tw:overflow-x-auto">
            <table id="table-docentes-sin" class="tw-tabla tw-tabla-rayas">
                <thead>
                    <tr>
                        <th class="tw:text-center">#</th>
                        <th>Nombre</th>
                        <th>Escolaridad</th>
                        <th class="tw:text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($docentes as $docente)
                    <tr>
                        <td class="tw:text-center">{{ $loop->iteration }}</td>
                        <td>{{ $docente->nombre }}</td>
                        <td>{{ $docente->escolaridad ?? 'Sin datos' }}</td>
                        <td class="tw:text-center">
                            <x-panel.boton tamano="sm" class="agrega tw:whitespace-nowrap" data-id="{{ $docente->id_personal }}" title="Agregar a la plantilla"><i class="fa fa-plus"></i> Agregar</x-panel.boton>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-panel.tarjeta>

    <x-panel.tarjeta titulo="Docentes en plantilla" subtitulo="Ya incorporados a la plantilla docente." sin-relleno>
        <div class="tw-tabla-contenedor tw:overflow-x-auto">
            <table id="table-docentes-con" class="tw-tabla tw-tabla-rayas">
                <thead>
                    <tr>
                        <th class="tw:text-center">#</th>
                        <th>Nombre</th>
                        <th>Escolaridad</th>
                        <th class="tw:text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plantilla_docentes as $docente)
                    <tr>
                        <td class="tw:text-center">{{ $loop->iteration }}</td>
                        <td>{{ $docente->nombre }}</td>
                        <td>{{ $docente->escolaridad ?? 'Sin datos' }}</td>
                        <td class="tw:text-center">
                            <x-panel.boton variante="contorno-peligro" tamano="sm" class="elimina tw:whitespace-nowrap" data-id="{{ $docente->id_personal }}" title="Quitar de la plantilla"><i class="fa fa-trash"></i> Quitar</x-panel.boton>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-panel.tarjeta>

</div>

<!-- MODAL AGREGAR -->
<x-panel.modal id="modal_agrega_docentes" titulo="Agregar a la plantilla" tamano="sm" sin-relleno clase-cerrar="close">
    <div class="tw-modal-cuerpo">
        <form action="{{url('/examen_gnral_con/guardar_docente_investigacion')}}" method="POST" id="form_docente_crea">
            {{ csrf_field() }}
            <input type="hidden" name="docente" id="docente">
            <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">¿Deseas agregar este docente a la plantilla?</p>
        </form>
    </div>
    <x-panel.modal-pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton id="confirma_agrega"><i class="fa fa-check"></i> Agregar</x-panel.boton>
    </x-panel.modal-pie>
</x-panel.modal>

<!-- MODAL ELIMINAR -->
<x-panel.modal id="modal_elimina_docente" titulo="Quitar de la plantilla" tamano="sm" sin-relleno clase-cerrar="close">
    <div class="tw-modal-cuerpo">
        <form action="{{ url('/examen_gnral_con/eliminar_docente_investigacion') }}" method="POST" id="form_docente_elimina">
            {{ csrf_field() }}
            <input type="hidden" name="docente" id="docente_eliminar">
            <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">¿Deseas quitar este docente de la plantilla?</p>
        </form>
    </div>
    <x-panel.modal-pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="peligro" id="confirma_elimina"><i class="fa fa-trash"></i> Quitar</x-panel.boton>
    </x-panel.modal-pie>
</x-panel.modal>

<script>

$(document).ready(function(){

    $('#table-docentes-sin').DataTable({
        pageLength:10,
        order:[[1,'asc']]
    });

    $('#table-docentes-con').DataTable({
        pageLength:10,
        order:[[1,'asc']]
    });

    $("#table-docentes-sin").on("click",".agrega",function(){
        let id=$(this).data("id");
        $("#docente").val(id);
        $("#modal_agrega_docentes").modal("show");
    });

    $("#confirma_agrega").click(function(){
        $(this).prop("disabled",true);
        $("#form_docente_crea").submit();
    });

    $("#table-docentes-con").on("click",".elimina",function(){
        let id=$(this).data("id");
        $("#docente_eliminar").val(id);
        $("#modal_elimina_docente").modal("show");
    });

    $("#confirma_elimina").click(function(){
        $(this).prop("disabled",true);
        $("#form_docente_elimina").submit();
    });

});

</script>

</div>
@endsection
