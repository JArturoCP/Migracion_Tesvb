<x-panel.modal id="modal_enviar_datos_mod" titulo="Enviar correcciones" aria-label="Enviar correcciones" estatico>
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">El Departamento de Titulación volverá a revisar tu registro con las correcciones.</p>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="primario" v-on:click="enviar_registro_datos_mod" v-bind:disabled="estado_guardar_envio_mod">Enviar correcciones</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
