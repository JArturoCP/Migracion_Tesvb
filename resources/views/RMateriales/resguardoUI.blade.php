@extends('layouts.panel')
@section('title', 'Editar Resguardario')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <main class="main">

        <div class="tw:w-full">
            <x-panel.encabezado titulo="Cambiar de Resguardatario" :migas="['Recursos materiales' => null]" />
            <div align="center" class="tw:w-full">
                <!-- Formulario para Busqueda -->

                <form method="get" action="{{route('buscarres')}}">
                    <div class="tw:w-full tw:lg:w-5/12 tw:px-2" >
                        <select name="tipo" id="" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" >
                            <option disabled >Seleccione el tipo</option>
                            <option value="nombre">nombre</option>
                        </select>
                    </div>
                    <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="search" name="buscarpor" placeholder="Buscar " aria-label="Search" >
                    </div>
                    <button type="submit" class="tw:w-full tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:lg:w-1/12 tw:px-2 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                        <span class="fa fa-search"></span>
                    </button>

                </form>
                <!-- Fin formulario -->
            </div>
            <br>
            <div class="tw:w-full" >
                <div class="tw:w-full">
                    <div class="tw:p-5 tw:sm:p-6">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes tw-tabla-rayas tw-tabla-compacta tw:text-center"  >
                            <thead>
                            <tr>

                                <th class="tw:text-center">Resguardatario:</th>
                                <th class="tw:text-center">Categoría:</th>
                                <th class="tw:text-center">Nombre del Bien:</th>
                                <th class="tw:text-center">Cambio de Resguardatario:</th>

                            </tr>
                            </thead>
                            @foreach($resguardos as $res)<!-- se crea un objeto para acceder a los datos-->
                            <tbody>
                            <tr>
                                <td>{{$res->sectores->nombre}}</td>
                                <td>{{$res->bienes->categorias->nombre}}</td>
                                <td>{{$res->bienes->nombre}}</td>
                                <td>
                                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-sky-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-sky-600 tw:gap-1.5 tw:px-3 tw:py-1.5 tw:text-sm" data-toggle="modal" data-target="#editModal{{$res->id}}">Cambiar </button>
                                    <!--Modal Editar -->
                                    <form method="POST" action="{{route('editarres',$res->id)}}" >
                                        @csrf @method('PUT')

                                        <x-panel.modal id="editModal{{$res->id}}" tamano="md" sin-relleno>
                                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700" style="display: none"></div>
                                            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                                                <h3 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Actualizar Resguardo Actual</h3>
                                            </div>
                                            <div class="tw-modal-cuerpo">
                                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                            <div class="tw:w-full tw:mb-4 tw:lg:w-6/12 tw:px-2" align="center">
                                                                <label for="Name">Seleccione el Bien a Resguardar:</label>
                                                                <select name="id_sector" id="inputId_sector" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                                    <option value="">Seleccione el bien</option>
                                                                    @foreach($sectores as $sector)
                                                                        <option value="{{$sector->id}}" {{($sector->id) ? 'selected ' :''}}>{{$sector->nombre}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                    </div>
                                            </div>
                                            <div class="tw:mt-4 tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                                                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                                                        <button  class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" type="submit">Actualizar Resguardo</button>

                                                    </div>
                                        </x-panel.modal>
                                        </form>

                                    <!--Modal Editar -->
                                </td>

                                <!--lo borrado-->
                            </tr>

                            @endforeach
                        </table>
</div>
                        {{$resguardos->links()}}<!--para la paginacion-->
                    </div>
                </div>
            </div>

        </div>


    </main>



</div>
@endsection