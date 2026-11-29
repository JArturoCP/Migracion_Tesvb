<x-panel.modal id="modal_modificar_libro" titulo="Editar libro" aria-label="Editar libro" estatico>
    <div class="tw:space-y-4">
        <div>
            <x-panel.input etiqueta="Título" id="modal_modificar_libro-titulo" name="titulo"
                v-model="lib.titulo" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_libro-titulo-error" />
            <p id="modal_modificar_libro-titulo-error" v-if="lib.titulo == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Autor" id="modal_modificar_libro-autor" name="autor"
                v-model="lib.autor" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_libro-autor-error" />
            <p id="modal_modificar_libro-autor-error" v-if="lib.autor == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
        <div>
            <x-panel.input etiqueta="Editorial" id="modal_modificar_libro-editorial" name="editorial"
                v-model="lib.editorial" onkeyup="this.value = this.value.toUpperCase()"
                required aria-describedby="modal_modificar_libro-editorial-error" />
            <p id="modal_modificar_libro-editorial-error" v-if="lib.editorial == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>

    <x-slot:pie>
        <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
        <x-panel.boton variante="primario" v-on:click="modificacion_libro" v-bind:disabled="estado_guardar_libro">Guardar cambios</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
