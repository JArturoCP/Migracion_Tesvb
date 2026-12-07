<x-panel.modal id="modalperiodo" titulo="Añadir fecha" tamano="lg" sin-relleno>
    <form method="POST" action="{{ route('periodos-informes.store') }}" enctype="multipart/form-data" id="periodos_create">
        @csrf
        <input type="hidden" value="create" name="mode">
        <div class="tw-modal-cuerpo tw:space-y-4">
            @if(old('mode'))
                @include('investigacion.periodo_informes.errores')
            @endif
            <div class="tw:grid tw:gap-4 tw:sm:grid-cols-2">
                <x-panel.input etiqueta="Fecha de inicio" type="date" id="fecha_inicial" name="fecha_inicial" :value="old('fecha_inicial')" />
                <x-panel.input etiqueta="Fecha de fin" type="date" id="fecha_final" name="fecha_final" :value="old('fecha_final')" />
            </div>
            <x-panel.textarea etiqueta="Observación" name="observacion_periodo" id="observacion_periodo" rows="6">{{ old('observacion_periodo') }}</x-panel.textarea>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton id="guardar_periodo">Aceptar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

@push('scripts')
    <script>
        $('#guardar_periodo').on('click', function () {
            var inicio = new Date($('#fecha_inicial').val());
            var fin = new Date($('#fecha_final').val());
            var dias = Math.ceil(Math.abs(inicio - fin) / (1000 * 60 * 60 * 24));
            TNotify.confirm('Solo existen ' + (isNaN(dias) ? 0 : dias) + ' días para generar reportes', {
                title: '¿Estás seguro?', okText: 'Aceptar', cancelText: 'Cancelar', type: 'question'
            }).then(function (ok) {
                if (ok) { document.getElementById('periodos_create').submit(); }
            });
        });
    </script>
@endpush
