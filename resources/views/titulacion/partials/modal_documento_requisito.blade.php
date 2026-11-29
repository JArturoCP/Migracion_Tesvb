<x-panel.modal :id="$modal" :titulo="$titulo" :aria-label="$titulo" estatico sin-relleno>
    <form v-on:submit.prevent="guardarDocumento($event, '{{ $ruta }}')" novalidate>
        <div class="tw-modal-cuerpo">
            <x-panel.input :id="$modal.'-archivo'" etiqueta="Documento en PDF" name="file" type="file"
                accept="application/pdf" data-panel-archivo="pdf" required />
        </div>
        <x-panel.modal-pie>
            <x-panel.boton variante="secundario" data-dismiss="modal">Cancelar</x-panel.boton>
            <x-panel.boton type="submit" v-bind:disabled="guardandoRequisito" v-text="editandoDocumento ? 'Guardar cambios' : 'Guardar'">Guardar</x-panel.boton>
        </x-panel.modal-pie>
    </form>
</x-panel.modal>
