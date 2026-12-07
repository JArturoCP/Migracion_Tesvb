@extends('layouts.panel')
@section('title', 'Tipo de Personal')
@include('partials.panel.recursos_app', ['validacion' => true, 'datatables' => true])
@section('content')

<main class="tw-pantalla tw:space-y-6">
    <x-panel.encabezado titulo="Tipos de personales" />

    @if (session()->has('flash_notification.message'))
        <div class="alert alert-{{ session('flash_notification.level') }}">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {!! session('flash_notification.message') !!}
        </div>
    @endif

    <x-panel.tarjeta class="tw:mx-auto tw:max-w-3xl" sin-relleno>
        <x-slot:acciones>
            <x-panel.boton data-toggle="modal" data-target="#modal_crea" tipo="primario" tamano="sm">
                <span class="fa fa-plus" aria-hidden="true"></span> Nuevo Tipo de Personal
            </x-panel.boton>
        </x-slot:acciones>

        <x-panel.tabla id="paginar_table">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th class="tw:text-center">Editar</th>
                    <th class="tw:text-center">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($personales as $personal)
                <tr>
                    <td class="tw:font-medium tw:text-gray-800 tw:dark:text-white/90">{{ $personal->descripcion }}</td>
                    <td class="tw:text-center">
                        <a href="/generales/personales/{{ $personal->id_tipo_personal }}/edit" class="tw:inline-flex tw:size-8 tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:text-brand-500 tw:hover:bg-brand-50" title="Editar">
                            <span class="fa fa-cog em2" aria-hidden="true"></span>
                        </a>
                    </td>
                    <td class="tw:text-center">
                        <a class="elimina tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-red-600 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:dark:bg-gray-800 tw:dark:text-red-500 tw:dark:ring-red-500/40 tw:dark:hover:bg-red-500/10 tw:gap-1.5 tw:px-3 tw:py-2 tw:text-sm" id="{{ $personal->id_tipo_personal }}" title="Eliminar">
                            <span class="fa fa-trash em2" aria-hidden="true"></span>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </x-panel.tabla>
    </x-panel.tarjeta>

    @if(isset($edit))
        @section('modifica_personal')
        @include('generales.partialsg.partial_mo_personal')
        @show
    @endif
</main>

<!-- MODAL PARA ELIMINAR -->
<x-panel.modal id="modal_elimina" titulo="Eliminar" tamano="sm" sin-relleno>
    <form action="" method="POST" role="form" id="form_delete">
        {{ method_field('DELETE') }}
        {{ csrf_field() }}
        <div class="tw-modal-cuerpo">
            <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">¿Realmente deseas eliminar este elemento?</p>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton variante="peligro" id="confirma_elimina">Aceptar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

<!-- Modal para crear-->
<form id="form_personal_crea" class="form" role="form" method="POST" action="/generales/personales">
    <x-panel.modal id="modal_crea" titulo="Agregar tipo de personal" sin-relleno clase-cerrar="close">
        <div class="tw-modal-cuerpo">
            {{ csrf_field() }}
            <x-panel.input etiqueta="Descripción" id="caja-error" name="nombre_personal" placeholder="Nombre..." style="text-transform:uppercase" :error="$errors->first('nombre_personal') ?: null" />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton id="guarda_personal">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </x-panel.modal>
</form>

<script>
$(document).ready(function() {

    $(".elimina").click(function(){
        var id=$(this).attr('id');
        $('#confirma_elimina').data('id',id);
        $('#modal_elimina').modal('show');
    });

    $("#guarda_personal").click(function(event){
        $("#form_personal_crea").submit();
    });

    $("#form_personal_crea").validate({
        rules: {
            nombre_personal: {
                required: true,
            },
        },
    });

    $("#confirma_elimina").click(function(event){
        var id_personal=($(this).data('id'));
        $("#form_delete").attr("action","/generales/personales/"+id_personal);
        $("#form_delete").submit();
    });

});
</script>
@endsection
