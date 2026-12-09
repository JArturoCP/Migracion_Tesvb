@php
    // Los errores de validación solo se muestran en el modal del mes que se envió.
    $erroresAqui = old('mode') == 'create' && (string) old('mes_modal') === (string) $mes['mes'];
    // Mensajes en español (la app usa locale en); las fechas fallan por obligatorias o fuera de la vigencia del protocolo.
    $mensajes = [
        'f_inicial' => 'La fecha inicial debe estar dentro de la vigencia del protocolo.',
        'f_final' => 'La fecha final debe ser posterior a la inicial y estar dentro de la vigencia del protocolo.',
        'monto_solicitado' => 'Revisa el monto solicitado.',
        'descripcion' => 'El campo descripción es obligatorio.',
        'etiqueta' => 'El campo evidencia es obligatorio.',
        'colaboracion' => 'Indica si la actividad es con colaboración.',
    ];
    $errorDe = fn ($campo) => $erroresAqui && $errors->has($campo) ? $mensajes[$campo] : null;
    $colaboracion = $erroresAqui ? old('colaboracion') : null;
@endphp
<x-panel.modal id="modal-actividad-{{ $mes['mes'] }}" titulo="Agregar actividad" sin-relleno>
    <form method="POST" action="{{ route('investigacion-g-actividad.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="create" name="mode">
        <input type="hidden" value="{{ $protocolo->id_protocolo }}" name="id_protocolo">
        <input type="hidden" value="{{ $mes['mes'] }}" name="mes_modal">
        <div class="tw-modal-cuerpo tw:grid tw:grid-cols-1 tw:gap-5 tw:sm:grid-cols-2">
            <x-panel.input etiqueta="Fecha inicial" name="f_inicial" id="f_inicial{{ $mes['codigo'] }}" value="{{ $mes['f_inicio'] }}" readonly
                           ayuda="Inicio del periodo del mes." :error="$errorDe('f_inicial')" />
            <x-panel.input etiqueta="Fecha final" name="f_final" id="f_final{{ $mes['codigo'] }}" value="{{ $mes['f_fin'] }}" readonly
                           ayuda="Fin del periodo del mes." :error="$errorDe('f_final')" />

            <div class="tw-campo tw:sm:col-span-2">
                <x-panel.etiqueta for="monto{{ $mes['codigo'] }}">Monto solicitado</x-panel.etiqueta>
                <div @class([
                    'tw:flex tw:h-11 tw:overflow-hidden tw:rounded-lg tw:border tw:shadow-theme-xs tw:focus-within:ring-3',
                    'tw:border-gray-300 tw:focus-within:border-brand-300 tw:focus-within:ring-brand-500/10 tw:dark:border-gray-700' => ! $errorDe('monto_solicitado'),
                    'tw:border-red-300 tw:focus-within:ring-red-500/10' => $errorDe('monto_solicitado'),
                ])>
                    <span class="tw:flex tw:items-center tw:border-r tw:border-gray-200 tw:bg-gray-50 tw:px-3.5 tw:text-sm tw:text-gray-500 tw:dark:border-gray-800 tw:dark:bg-white/5 tw:dark:text-gray-400">$</span>
                    <input type="number" min="0" step="1" name="monto_solicitado" id="monto{{ $mes['codigo'] }}" placeholder="0"
                           value="{{ $erroresAqui ? old('monto_solicitado') : '' }}"
                           class="tw:h-full tw:min-w-0 tw:flex-1 tw:rounded-none tw:border-0 tw:bg-transparent tw:shadow-none tw:ring-0 tw:px-4 tw:text-sm tw:text-gray-800 tw:placeholder:text-gray-400 tw:outline-hidden tw:dark:text-white/90">
                    <span class="tw:flex tw:items-center tw:border-l tw:border-gray-200 tw:bg-gray-50 tw:px-3.5 tw:text-sm tw:text-gray-500 tw:dark:border-gray-800 tw:dark:bg-white/5 tw:dark:text-gray-400">.00</span>
                </div>
                @if ($errorDe('monto_solicitado'))
                    <p class="tw:mt-1.5 tw:text-xs tw:text-red-600">{{ $errorDe('monto_solicitado') }}</p>
                @else
                    <p class="tw:mt-1.5 tw:text-xs tw:text-gray-500 tw:dark:text-gray-400">Opcional. Cantidad en pesos, sin centavos.</p>
                @endif
            </div>

            <div class="tw:sm:col-span-2">
                <x-panel.textarea etiqueta="Descripción *" name="descripcion" id="autocomplete{{ $mes['codigo'] }}" rows="3" placeholder="Describe la actividad"
                                  ayuda="Escribe dos letras para ver actividades ya capturadas." :error="$errorDe('descripcion')">{{ $erroresAqui ? old('descripcion') : '' }}</x-panel.textarea>
            </div>

            <div class="tw:sm:col-span-2">
                <x-panel.input etiqueta="Evidencia comprobatoria *" name="etiqueta" id="etiqueta{{ $mes['codigo'] }}" maxlength="50" placeholder="Ej. Reporte de avance"
                               value="{{ $erroresAqui ? old('etiqueta') : '' }}" ayuda="Máximo 50 caracteres." :error="$errorDe('etiqueta')" />
            </div>

            <fieldset class="tw:sm:col-span-2">
                <legend class="tw:mb-2 tw:text-sm tw:font-medium tw:text-gray-700 tw:dark:text-gray-400">¿Actividad con colaboración? *</legend>
                <div class="tw:flex tw:flex-wrap tw:gap-6">
                    <x-panel.radio name="colaboracion" value="0" id="no_colaboracion{{ $mes['codigo'] }}" :checked="$colaboracion === '0'">Sin colaboración</x-panel.radio>
                    <x-panel.radio name="colaboracion" value="1" id="si_colaboracion{{ $mes['codigo'] }}" :checked="$colaboracion === '1'">Con colaboración</x-panel.radio>
                </div>
                @if ($errorDe('colaboracion'))
                    <p class="tw:mt-1.5 tw:text-xs tw:text-red-600">{{ $errorDe('colaboracion') }}</p>
                @endif
            </fieldset>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
@include('investigacion.actividades.autocompletar', ['campo' => 'autocomplete'.$mes['codigo'], 'sugerencias' => $actividades_lista ?? []])
@once
@push ("scripts")
    <script type="text/javascript">
        function validarExt()
        {
            var documento = document.getElementById("documento");
            var archivoRuta = documento.value;
            var extPermitidas = /(.pdf)$/i;

            if(!extPermitidas.exec(archivoRuta))
            {
                Swal.fire("Asegurate de haber seleccionado un archivo PDF");
                documento.value="";
                return false;
            }
            else
            {
                if(documento.files && documento.files[0])
                {
                    var visor = new FileReader();
                    visor.onload=function(e)
                    {
                        document.getElementById("visorArchivo").innerHTML=
                            '<embed src="'+e.target.result+'" width="500" height="500" >';
                    }
                    visor.readAsDataURL(archivoInput.files[0]);
                }
            }
        }
    </script>
@endpush
@endonce
