@extends('layouts.panel')
@section('title', 'Categorías')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <main class="main">
        <div class="tw:w-full">
            <x-panel.encabezado titulo="Categorias del TESVB" :migas="['Recursos materiales' => null]" />
                <div>
                    @if($categorias->isEmpty())
                        <div class="tw:text-center tw:bg-amber-50 tw:dark:bg-amber-500/15">No hay Categorias</div><br>
                    @else
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes tw-tabla-rayas tw-tabla-compacta">
                            <thead>
                            <tr>
                                <th>No.de Registro</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Opciones</th>
                            </tr>
                            </thead>
                            @foreach($categorias as $categoria)<!-- se crea un objeto para acceder a los datos-->
                            <tbody>
                                    <!--<tr>
                                        <td>{!! $categoria->id !!}</td>
                                        <td>{!! $categoria->nombre !!}</td>  //otra manera de listar los registros
                                        <td>{!! $categoria->descripcion !!}</td>
                                    </tr>-->
                                    <tr>
                                        <td>{{$categoria->id}}</td>
                                        <td>{{$categoria->nombre}}</td>
                                        <td>{{$categoria->descripcion}}</td>
                                    </tr>
                                    @endforeach
                            </tbody>
                        </table>
</div>
                            {{$categorias->links()}}<!--para la paginacion-->
                    @endif
                </div>
        </div>
    </main>


</div>
@endsection