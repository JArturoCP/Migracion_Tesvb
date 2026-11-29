<x-panel.modal id="modal_eliminar_computo" titulo="Eliminar equipo o material" aria-label="Eliminar equipo o material" estatico>
    <p class="tw:text-sm tw:text-gray-700 tw:dark:text-gray-200">¿Quieres eliminar este equipo o material de la donación?</p>
    <dl class="tw:mt-4 tw:grid tw:gap-3 tw:rounded-lg tw:bg-gray-50 tw:p-4 tw:text-sm tw:dark:bg-white/5">
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Equipo o material</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="comp.nombre_equipo"></dd>
        </div>
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Descripción</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="comp.descripcion"></dd>
        </div>
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Folio fiscal</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="comp.folio_fiscal"></dd>
        </div>
        <div>
            <dt class="tw:font-medium tw:text-gray-600 tw:dark:text-gray-300">Tienda</dt>
            <dd class="tw:break-words tw:text-gray-900 tw:dark:text-white/90" v-text="comp.nombre_tienda"></dd>
        </div>
    </dl>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="peligro" v-on:click="eliminacion_computo" v-bind:disabled="estado_guardar_computo">Eliminar</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
