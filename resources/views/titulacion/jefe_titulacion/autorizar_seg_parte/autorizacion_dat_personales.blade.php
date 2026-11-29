<x-panel.modal id="modal_autorizar_datos_personales" titulo="Autorizar datos personales" aria-label="Autorizar datos personales" estatico>
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">¿Confirmas la autorización de los datos personales del estudiante?</p>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="exito" v-on:click="enviar_autorizacion" v-bind:disabled="estado_guardar_autorizar">Autorizar datos</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
