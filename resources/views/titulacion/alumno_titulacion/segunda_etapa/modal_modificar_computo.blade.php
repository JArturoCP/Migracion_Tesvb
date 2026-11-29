<x-panel.modal id="modal_modificar_computo" titulo="Editar equipo o material didáctico" aria-label="Editar equipo o material didáctico" estatico>
    <div class="tw:space-y-4">
        <div>
            <x-panel.input etiqueta="Equipo o material" id="modal_modificar_computo-nombre_equipo" name="nombre"
                v-model="comp.nombre_equipo" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_computo-nombre_equipo-error" />
            <p id="modal_modificar_computo-nombre_equipo-error" v-if="comp.nombre_equipo == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Descripción" id="modal_modificar_computo-descripcion" name="descripcion"
                v-model="comp.descripcion" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_computo-descripcion-error" />
            <p id="modal_modificar_computo-descripcion-error" v-if="comp.descripcion == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Folio fiscal" id="modal_modificar_computo-folio_fiscal" name="folio_fiscal"
                v-model="comp.folio_fiscal" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_computo-folio_fiscal-error" />
            <p id="modal_modificar_computo-folio_fiscal-error" v-if="comp.folio_fiscal == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Tienda" id="modal_modificar_computo-nombre_tienda" name="nombre_tienda"
                v-model="comp.nombre_tienda" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_computo-nombre_tienda-error" />
            <p id="modal_modificar_computo-nombre_tienda-error" v-if="comp.nombre_tienda == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="primario" v-on:click="guardar_modificar_computo" v-bind:disabled="estado_guardar_computo">Guardar cambios</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
