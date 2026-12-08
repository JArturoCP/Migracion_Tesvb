@if ($peri)
    <x-panel.alerta tipo="advertencia" titulo="Convocatoria fuera del periodo de solicitud" data-aviso-beca="advertencia">
        Las fechas de recepción de solicitudes son del {{ $peri->fecha_inicial }} al {{ $peri->fecha_final }}
        para el periodo {{ $peri->periodo }}.
    </x-panel.alerta>
@else
    <x-panel.alerta tipo="advertencia" titulo="No hay una convocatoria disponible para el periodo seleccionado"
        data-aviso-beca="advertencia" />
@endif
