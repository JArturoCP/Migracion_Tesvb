@extends('layouts.panel')
@section('title', 'Exámenes de Conocimientos Generales')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
    <div class="tw-pantalla">
        <main class="tw:w-full tw:lg:w-full tw:px-2">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-y-4 tw:mb-4">
                <div class="tw:px-2">
                    <x-panel.encabezado titulo="Exámenes de Conocimientos Generales" :migas="['Examen general de conocimientos' => null]" />
                </div>

                <div class="tw:px-2 tw:flex tw:flex-wrap tw:items-center tw:gap-3">
                    <a href="{{ url()->previous() }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-gray-700 tw:ring-1 tw:ring-gray-300 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:bg-gray-800 tw:dark:text-gray-400 tw:dark:ring-gray-700 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap">
                        <i class="fa fa-arrow-left"></i> Regresar
                    </a>
                    <a href="{{ route('admin.examen_general.create') }}" class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:disabled:bg-brand-300 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm tw:whitespace-nowrap">
                        <i class="fa fa-plus"></i> Nuevo Examen
                    </a>
                </div>
            </div>

            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:px-2">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <table id="table_examenes" class="tw-tabla tw-tabla-bordes tw-tabla-centrada">
                            <thead>
                            <tr>
                                <th>No.</th>
                                <th>Carrera</th>
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($examenes as $e)
                                <tr>
                                    <td>{{ $e->id_examen_egel }}</td>
                                    <td>{{ $e->carrera }}</td>
                                    <td>{{ $e->nombre }}</td>
                                    <td>
                                        <div class="tw:flex tw:items-center tw:justify-center tw:gap-2">
                                            <a href="{{ route('admin.examen_general.edit', $e->id_examen_egel) }}"
                                               class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:size-9 tw:text-base"
                                               title="Editar">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <a href="{{ route('admin.examen_general.delete', $e->id_examen_egel) }}"
                                               class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-red-600 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:dark:bg-gray-800 tw:dark:text-red-500 tw:dark:ring-red-500/40 tw:dark:hover:bg-red-500/10 tw:size-9 tw:text-base"
                                               onclick="return TNotify.confirmAction(event, this, '¿Seguro que deseas eliminar este examen?')"
                                               title="Eliminar">
                                                <i class="fa fa-trash"></i>
                                            </a>

                                            <a href="{{ route('admin.examen_general.rapido', $e->id_examen_egel) }}"
                                               class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:size-9 tw:text-base"
                                               title="Carga rápida">
                                                <i class="fa fa-bolt"></i>
                                            </a>

                                            <a href="{{ route('admin.examen_general.preguntas', $e->id_examen_egel) }}"
                                               class="tw:inline-flex tw:cursor-pointer tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:bg-white tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:dark:bg-gray-800 tw:dark:text-brand-400 tw:dark:ring-brand-500/40 tw:dark:hover:bg-brand-500/10 tw:size-9 tw:text-base"
                                               title="Ver preguntas">
                                                <i class="fa fa-list-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        @if(isset($ver) && $ver == 'create')
            @section('modal_examen_create')
                @include('examen_gnral_con.admin.examenes.create')
            @show
        @endif

        @if(isset($ver) && $ver == 'edit')
            @section('modal_examen_edit')
                @include('examen_gnral_con.admin.examenes.edit')
            @show
        @endif

        @include('partials.panel.validacion_envio')

        <script type="text/javascript">
            $(document).ready(function() {
                $('#table_examenes').DataTable({});
            });
        </script>
    </div>
@endsection
