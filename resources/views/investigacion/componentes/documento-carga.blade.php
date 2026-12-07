{{--
    Botón "cargar documento" y su modal (lo usan componentes.documentos y componentes.documentos-actividades).
    Variables: $modal, $propietario_id, $propietario_type, $propietario, $titulo_modal (opcional).
--}}
<x-panel.boton variante="contorno-primario" tamano="sm" data-toggle="modal" data-target="#{{ $modal }}" title="Cargar documento"
               class="tw:relative">
    PDF
    <span class="tw:absolute tw:-top-1.5 tw:-right-1.5 tw:flex tw:size-4 tw:items-center tw:justify-center tw:rounded-full tw:bg-red-500 tw:text-[10px] tw:font-bold tw:text-white" aria-label="Sin documento">!</span>
</x-panel.boton>
<x-panel.modal id="{{ $modal }}" :titulo="$titulo_modal ?? 'Cargar documento'" tamano="lg" sin-relleno>
    <form method="POST" action="{{ route('investigacion-g-documento.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="{{ $propietario_id }}" name="propietario_id">
        <input type="hidden" value="{{ $propietario_type }}" name="propietario_type">
        <input type="hidden" value="{{ class_basename($propietario) }}" name="propietario">
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.input etiqueta="Documento (PDF) *" type="file" accept=".pdf" name="documento" id="documento-{{ $modal }}"
                           data-visor="#visor-{{ $modal }}" onchange="return validarExtDocumentoInv(this)"
                           :error="old('propietario_id') == $propietario_id ? $errors->first('documento') : null" />
            <div id="visor-{{ $modal }}"></div>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>

@once
    @push('scripts')
        <script>
            function validarExtDocumentoInv(input) {
                var visor = document.querySelector(input.getAttribute('data-visor'));
                if (!/\.pdf$/i.test(input.value)) {
                    TNotify.warning('Asegúrate de haber seleccionado un archivo PDF');
                    input.value = '';
                    if (visor) { visor.innerHTML = ''; }
                    return false;
                }
                if (visor && input.files && input.files[0]) {
                    var lector = new FileReader();
                    lector.onload = function (e) {
                        visor.innerHTML = '<embed src="' + e.target.result + '" class="tw:h-[28rem] tw:w-full tw:rounded-lg">';
                    };
                    lector.readAsDataURL(input.files[0]);
                }
                return true;
            }
        </script>
    @endpush
@endonce
