@extends('layouts.panel')
@section('title', 'Calificaciones')
@section('content')
<div class="tw-pantalla">
    <x-panel.encabezado titulo="Calificaciones por grupo" :migas="['Docentes' => null]" />

    @forelse ($carreras as $carrera)
        <x-panel.tarjeta :titulo="$carrera['nombre_carrera']">
            <div class="tw-tabla-contenedor tw:overflow-x-auto">
                <table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <tr>
                            <th>Materia</th>
                            <th>Semestre</th>
                            <th>Grupo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carrera['materias'] as $materia)
                            @forelse ($materia['grupos'] as $grupo)
                                @php
                                    $parametros = [$id_docente, $materia['id_materia'], $grupo['id_grupo']];
                                    $parametrosSumativa = [$id_docente, $materia['id_materia'], $materia['id_semestre'], $grupo['id_grupo'], $carrera['nombre_carrera'], 'sumativas'];
                                @endphp
                                <tr>
                                    <td>{{ $materia['nombre_materia'] }}</td>
                                    <td>{{ $materia['nombre_semestre'] }}</td>
                                    <td>{{ $grupo['grupos'] }}</td>
                                    <td>
                                        <div class="tw:flex tw:flex-wrap tw:gap-2">
                                            <x-panel.boton tamano="sm" :href="url('docente/acciones/calificacion', $parametros)">Evaluaciones</x-panel.boton>
                                            <x-panel.boton tamano="sm" variante="secundario" :href="url('docente/acciones/periodo', $parametros)">Periodos</x-panel.boton>
                                            @if ($periodo_sumativas)
                                                <x-panel.boton tamano="sm" variante="secundario" :href="url('docente', $parametrosSumativa)">Sumativa</x-panel.boton>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td>{{ $materia['nombre_materia'] }}</td>
                                    <td>{{ $materia['nombre_semestre'] }}</td>
                                    <td colspan="2">Sin grupos asignados</td>
                                </tr>
                            @endforelse
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-panel.tarjeta>
    @empty
        <x-panel.alerta tipo="info">No tiene materias asignadas para el periodo seleccionado.</x-panel.alerta>
    @endforelse
</div>
@endsection
