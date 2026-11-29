<x-panel.modal id="modal_opcion_titulacion_reg" titulo="Opción de titulación" aria-label="Opción de titulación" estatico sin-relleno>
    <form v-on:submit.prevent="guardarOpcionTitulacion($event)" novalidate>
        <div class="tw-modal-cuerpo tw:space-y-4">
            <x-panel.select id="opcion-titulacion" etiqueta="Opción de titulación" required
                v-model="docu.id_opcion_titulacion" v-on:change="limpiarArchivos($event.currentTarget.form)">
                <option value="" disabled>Selecciona una opción</option>
                <option v-for="opcion in opciones_titulacion" v-bind:value="opcion.id_opcion_titulacion">@{{ opcion.opcion_titulacion }}</option>
            </x-panel.select>

            <div v-if="documentoOpcionTitulacion">
                <x-panel.etiqueta for="opcion-titulacion-archivo" v-text="documentoOpcionTitulacion">Documento en PDF</x-panel.etiqueta>
                <x-panel.input id="opcion-titulacion-archivo" name="file" type="file"
                    accept="application/pdf" data-panel-archivo="pdf" required />
            </div>
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit" v-bind:disabled="guardandoRequisito" v-text="editandoDocumento ? 'Guardar cambios' : 'Guardar'">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
