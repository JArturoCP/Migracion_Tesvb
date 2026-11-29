@extends('layouts.panel')
@section('title', 'DocenteActividad')
@include('partials.panel.recursos_app', ['validacion' => true, 'datatables' => true])
@section('content')

<main class="tw-pantalla tw:space-y-6">
    <x-panel.encabezado titulo="DOCENTES EN ACTIVIDADES" />

    <x-panel.tarjeta sin-relleno>
        <x-slot:acciones>
            <x-panel.boton data-target="#nuevo_docente" data-toggle="modal" aria-haspopup="dialog" aria-controls="nuevo_docente" tamano="sm">
                <span class="fa fa-plus" aria-hidden="true"></span> Asignar Docente
            </x-panel.boton>
        </x-slot:acciones>

        <x-panel.tabla class="tabla-grande2">
            <thead>
                <tr>
                    <th>Nombre de Actividad</th>
                    <th>Categoría</th>
                    <th>Número de Horas</th>
                    <th>Docente</th>
                    <th class="tw:text-center">Editar</th>
                    <th class="tw:text-center">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($docentes_tabla as $docente)
                <tr>
                    <td class="tw:font-medium tw:text-gray-800 tw:dark:text-white/90">{{$docente->descripcion}}</td>
                    <td>{{$docente->descripcion_cat}}</td>
                    <td>{{$docente->horas}}</td>
                    <td>{{$docente->titulo}} {{$docente->nombre}}</td>
                    <td class="tw:text-center">
                        <a href="{{url("/docente_actividad/".$docente->id_docente_actividad."/edit")}}" class="tw:inline-flex tw:size-8 tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:text-brand-500 tw:hover:bg-brand-50" title="Editar">
                            <span class="fa fa-cog em" aria-hidden="true"></span>
                        </a>
                    </td>
                    <td class="tw:text-center">
                        <a class="elimina tw:inline-flex tw:size-8 tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:text-red-500 tw:hover:bg-red-50" id="{{$docente->id_docente_actividad}}" title="Eliminar">
                            <span class="fa fa-trash em" aria-hidden="true"></span>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </x-panel.tabla>
    </x-panel.tarjeta>

@if(isset($editar_docente))
    @section('editar_docente')
    @include('actividades_complementarias.partials_actividades.jefatura.editar_docente')
    @show
@endif

<x-panel.modal id="nuevo_docente" titulo="Asignar docente" tamano="lg" sin-relleno aria-label="Asignar docente">
    <form method="POST" action="{{ route('docente_actividad.store') }}" id="docente_actividad"
          class="tw:[&_label.error]:text-sm tw:[&_label.error]:text-red-600">
        @csrf
        <div class="tw-modal-cuerpo tw:grid tw:grid-cols-1 tw:gap-4 tw:md:grid-cols-2">
            <x-panel.select etiqueta="Categoría" name="categoria_docente" id="categoria_docente" required>
                <option value="" disabled selected>Selecciona una categoría</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->descripcion_cat }}</option>
                @endforeach
            </x-panel.select>
            <x-panel.select etiqueta="Actividad" name="actividad_docente" id="actividad_docente" required>
                <option value="" disabled selected>Selecciona una actividad</option>
            </x-panel.select>
            <x-panel.input etiqueta="Número de horas" id="horas_docente" disabled />
            <x-panel.select etiqueta="Docente asignado" name="docente" id="docente_asignado" required>
                <option value="" disabled selected>Selecciona un docente</option>
                @foreach ($docentes as $docenteAsignable)
                    <option value="{{ $docenteAsignable->id_personal }}">{{ $docenteAsignable->titulo }} {{ $docenteAsignable->nombre }}</option>
                @endforeach
            </x-panel.select>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Registrar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

<x-panel.modal id="modal_elimina" titulo="Eliminar asignación" tamano="sm" sin-relleno aria-label="Eliminar asignación">
    <form method="POST" id="form_delete">
        @csrf
        @method('DELETE')
        <div class="tw-modal-cuerpo">¿Deseas eliminar esta asignación?</div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton id="confirma_elimina" variante="peligro">Eliminar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

</main>

<script>
$(document).ready(function(){
    $(".elimina").click(function(){
        var id=$(this).attr('id');
        $('#confirma_elimina').data('id',id);
        $('#modal_elimina').modal('show');
    });

    $("#docente_actividad").validate({
        rules:{
            categoria_docente: "required",
            actividad_docente:"required",
            docente: "required",
        },
    });

    const actividad = $('#actividad_docente');
    $('#categoria_docente').on('change', function () {
        const categoria = this.value;
        const opcion = new Option('Selecciona una actividad', '', true, true);
        opcion.disabled = true;
        actividad.empty().append(opcion).trigger('change');

        $.get('/docente_nueva_actividad', { id_actividad: categoria }, function (datos) {
            if ($('#categoria_docente').val() !== categoria) return;
            datos.forEach(function (item) {
                const opcion = new Option(item.descripcion, item.id_actividad_comple);
                opcion.dataset.horas = item.horas;
                actividad.append(opcion);
            });
        });
    });

    actividad.on('change', function () {
        const horas = $(this).find(':selected').data('horas');
        $('#horas_docente').val(horas == null ? '' : horas + ' horas');
    });

    $("#confirma_elimina").click(function(event){
        var id_sit=($(this).data('id'));
        $("#form_delete").attr("action","/docente_actividad/"+id_sit);
        $("#form_delete").submit();
    });
});
</script>

@endsection
