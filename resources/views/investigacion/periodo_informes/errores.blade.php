{{-- Errores de validación del alta/edición de periodos de informes (mismos textos que la vista original). --}}
@php
    $mensajesPeriodo = array_filter([
        $errors->has('fecha_inicial') ? 'Ingresa la fecha inicial' : null,
        $errors->has('fecha_final') ? 'Ingresa la fecha final' : null,
        $errors->has('diffDias') ? 'El intervalo de las fechas debe ser mínimo de 10 días' : null,
        $errors->has('observacion_periodo') ? 'Ingresa la observación del periodo de informes' : null,
    ]);
@endphp
@if($mensajesPeriodo)
    <x-panel.alerta tipo="error" class="tw:mb-4">
        <ul class="tw:list-disc tw:pl-5">
            @foreach($mensajesPeriodo as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </x-panel.alerta>
@endif
