<x-panel.modal id="modal_solicitar_correcciones" titulo="Solicitar correcciones" aria-label="Solicitar correcciones" estatico>
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">Indica qué datos debe corregir el estudiante.</p>
    <div class="tw:mt-4">
        <x-panel.textarea etiqueta="Correcciones solicitadas" name="comentario_modificacion" id="comentario_modificacion" rows="3"
            v-model="comentario_modificacion" onkeyup="this.value = this.value.toUpperCase()" required
            aria-describedby="comentario_modificacion-error" />
        <p id="comentario_modificacion-error" v-if="comentario_modificacion == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
    </div>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="advertencia" v-on:click="enviar_modificaciones" v-bind:disabled="estado_guardar_autorizar">Enviar solicitud</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
