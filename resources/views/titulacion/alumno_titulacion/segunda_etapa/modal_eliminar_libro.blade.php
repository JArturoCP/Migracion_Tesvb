<x-panel.modal id="modal_eliminar_libro" titulo="Eliminar libro" aria-label="Eliminar libro" estatico>
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">¿Quieres eliminar este libro de la donación?</p>
    <dl class="tw:mt-4 tw:grid tw:gap-3 tw:rounded-lg tw:bg-gray-50 tw:p-4 tw:text-sm tw:dark:bg-white/5">
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Título</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="lib.titulo"></dd>
        </div>
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Autor</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="lib.autor"></dd>
        </div>
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Editorial</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="lib.editorial"></dd>
        </div>
    </dl>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="peligro" v-on:click="eliminacion_libro" v-bind:disabled="estado_guardar_libro">Eliminar</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
