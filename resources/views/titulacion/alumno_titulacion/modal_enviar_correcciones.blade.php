<x-panel.modal id="modal_enviar_correcciones" titulo="Enviar correcciones" aria-label="Enviar correcciones" estatico sin-relleno>
    <form v-on:submit.prevent="guardar_enviar_correcciones($event)" novalidate>
        <p class="tw-modal-cuerpo tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">Envía al Departamento de Titulación los documentos que corregiste.</p>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit" v-bind:disabled="guardandoRequisito">Enviar correcciones</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
