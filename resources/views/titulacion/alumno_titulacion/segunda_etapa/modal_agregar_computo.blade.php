<x-panel.modal id="modal_agregar_computo" titulo="Agregar equipo o material didáctico" aria-label="Agregar equipo o material didáctico" estatico>
    <div class="tw:space-y-4">
        <div>
            <x-panel.input etiqueta="Equipo o material" id="modal_agregar_computo-nombre_equipo" name="nombre"
                v-model="comput.nombre_equipo" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_agregar_computo-nombre_equipo-error" />
            <p id="modal_agregar_computo-nombre_equipo-error" v-if="comput.nombre_equipo == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.textarea etiqueta="Descripción" id="modal_agregar_computo-descripcion" name="descripcion" rows="2"
                v-model="comput.descripcion"
                required aria-describedby="modal_agregar_computo-descripcion-error" />
            <p id="modal_agregar_computo-descripcion-error" v-if="comput.descripcion == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Folio fiscal" id="modal_agregar_computo-folio_fiscal" name="folio_fiscal"
                v-model="comput.folio_fiscal" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_agregar_computo-folio_fiscal-error" />
            <p id="modal_agregar_computo-folio_fiscal-error" v-if="comput.folio_fiscal == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Tienda" id="modal_agregar_computo-nombre_tienda" name="nombre_tienda"
                v-model="comput.nombre_tienda" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_agregar_computo-nombre_tienda-error" />
            <p id="modal_agregar_computo-nombre_tienda-error" v-if="comput.nombre_tienda == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="primario" v-on:click="guardar_agregar_computo" v-bind:disabled="estado_guardar_computo">Guardar</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
