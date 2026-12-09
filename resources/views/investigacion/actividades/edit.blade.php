@php
    // Los errores de validación solo se muestran en el modal de la actividad que se envió.
    $erroresAqui = (string) old('id_actividad') === (string) $actividad->id_actividad;
    $valor = fn ($campo) => $erroresAqui ? old($campo) : $actividad->{$campo};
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
    $idCampo = 'autocomplete-edit'.$actividad->id_actividad;
@endphp
<x-panel.modal id="modal-edit{{ $actividad->id_actividad }}" titulo="Editar actividad" sin-relleno>
    <form method="POST" action="{{ route('investigacion-g-actividad.update', $actividad->id_actividad) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" value="{{ $actividad->id_actividad }}" name="id_actividad">
        <input type="hidden" value="{{ $mes['mes'] }}" name="mes">
        <div class="tw-modal-cuerpo tw:grid tw:grid-cols-1 tw:gap-5 tw:sm:grid-cols-2">
            <x-panel.input etiqueta="Fecha inicial" name="f_inicial" id="f_inicial-edit{{ $actividad->id_actividad }}" value="{{ $valor('f_inicial') }}" readonly
                           ayuda="Inicio del periodo del mes." :error="$errorDe('f_inicial')" />
            <x-panel.input etiqueta="Fecha final" name="f_final" id="f_final-edit{{ $actividad->id_actividad }}" value="{{ $valor('f_final') }}" readonly
                           ayuda="Fin del periodo del mes." :error="$errorDe('f_final')" />

            <div class="tw-campo tw:sm:col-span-2">
                <x-panel.etiqueta for="monto-edit{{ $actividad->id_actividad }}">Monto solicitado</x-panel.etiqueta>
                <div @class([
                    'tw:flex tw:h-11 tw:overflow-hidden tw:rounded-lg tw:border tw:shadow-theme-xs tw:focus-within:ring-3',
                    'tw:border-gray-300 tw:focus-within:border-brand-300 tw:focus-within:ring-brand-500/10 tw:dark:border-gray-700' => ! $errorDe('monto_solicitado'),
                    'tw:border-red-300 tw:focus-within:ring-red-500/10' => $errorDe('monto_solicitado'),
                ])>
                    <span class="tw:flex tw:items-center tw:border-r tw:border-gray-200 tw:bg-gray-50 tw:px-3.5 tw:text-sm tw:text-gray-500 tw:dark:border-gray-800 tw:dark:bg-white/5 tw:dark:text-gray-400">$</span>
                    <input type="number" min="0" step="1" name="monto_solicitado" id="monto-edit{{ $actividad->id_actividad }}" placeholder="0"
                           value="{{ $valor('monto_solicitado') }}"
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
                <x-panel.textarea etiqueta="Descripción *" name="descripcion" id="{{ $idCampo }}" rows="3" placeholder="Describe la actividad"
                                  ayuda="Escribe dos letras para ver actividades ya capturadas." :error="$errorDe('descripcion')">{{ $valor('descripcion') }}</x-panel.textarea>
            </div>

            <div class="tw:sm:col-span-2">
                <x-panel.input etiqueta="Evidencia comprobatoria *" name="etiqueta" id="etiqueta-edit{{ $actividad->id_actividad }}" maxlength="50" placeholder="Ej. Reporte de avance"
                               value="{{ $valor('etiqueta') }}" ayuda="Máximo 50 caracteres." :error="$errorDe('etiqueta')" />
            </div>

            {{-- La actualización valida colaboración (InvActividad::$rules) y el formulario original no la enviaba. --}}
            <fieldset class="tw:sm:col-span-2">
                <legend class="tw:mb-2 tw:text-sm tw:font-medium tw:text-gray-700 tw:dark:text-gray-400">¿Actividad con colaboración? *</legend>
                <div class="tw:flex tw:flex-wrap tw:gap-6">
                    <x-panel.radio name="colaboracion" value="0" id="no_colaboracion-edit{{ $actividad->id_actividad }}" :checked="(string) $valor('colaboracion') === '0'">Sin colaboración</x-panel.radio>
                    <x-panel.radio name="colaboracion" value="1" id="si_colaboracion-edit{{ $actividad->id_actividad }}" :checked="(string) $valor('colaboracion') === '1'">Con colaboración</x-panel.radio>
                </div>
                @if ($errorDe('colaboracion'))
                    <p class="tw:mt-1.5 tw:text-xs tw:text-red-600">{{ $errorDe('colaboracion') }}</p>
                @endif
            </fieldset>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit">Guardar cambios</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
@include('investigacion.actividades.autocompletar', ['campo' => $idCampo, 'sugerencias' => $actividades_lista ?? []])
