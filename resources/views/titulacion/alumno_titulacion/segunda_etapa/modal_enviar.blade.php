<x-panel.modal id="modal_enviar_datos" titulo="Enviar datos personales" aria-label="Enviar datos personales" estatico>
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">El Departamento de Titulación revisará el registro que envíes.</p>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="primario" v-on:click="enviar_registro_datos" v-bind:disabled="estado_guardar_envio">Enviar datos</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
