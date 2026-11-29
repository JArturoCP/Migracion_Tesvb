<x-panel.modal id="modal_enviar" titulo="Enviar requisitos de titulación" aria-label="Enviar requisitos de titulación" estatico sin-relleno>
    <form v-on:submit.prevent="guardar_enviar($event)" novalidate>
        <p class="tw-modal-cuerpo tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">Envía tus documentos al Departamento de Titulación para su revisión.</p>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit" v-bind:disabled="guardandoRequisito">Enviar documentación</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
