{{-- Documento PDF de una actividad: si ya tiene evaluación asignada solo se descarga; si no, descargar / eliminar, o cargarlo si falta. --}}
@if($propietario->documento)
    <div class="tw:inline-flex tw:items-center tw:gap-2">
        <form method="POST" action="{{ route('investigacion-g-documento.download', $propietario->documento->id_documento) }}">
            @csrf
            <x-panel.boton type="submit" variante="info" tamano="sm" title="Descargar documento">PDF</x-panel.boton>
        </form>
        @unless($evaluacion && $propietario->asignacionEvaluacion != null)
            <form method="POST" action="{{ route('investigacion-g-documento.destroy', $propietario->documento->id_documento) }}" class="eliminar-documento">
                @csrf
                @method('DELETE')
                <x-panel.boton type="submit" variante="contorno-peligro" tamano="sm" title="Eliminar documento">Quitar PDF</x-panel.boton>
            </form>
        @endunless
    </div>
@else
    @include('investigacion.componentes.documento-carga', ['titulo_modal' => 'Documento'])
@endif

@pushOnce('scripts', 'inv-eliminar-documento')
    <script>
        $(document).on('submit', '.eliminar-documento', function (e) {
            return TNotify.confirmAction(e, this, '¿Está seguro de eliminar este documento?');
        });
    </script>
@endPushOnce
