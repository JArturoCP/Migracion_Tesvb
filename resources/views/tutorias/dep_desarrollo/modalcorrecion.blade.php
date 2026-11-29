<!-- Modal -->
<x-panel.modal id="modalcorrecion" tamano="lg" sin-relleno clase-cerrar="close">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <div v-if="correct.va.comentario!=null">
                    <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Actualizar Correción</h5>
                </div>
                <div v-else>
                    <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Correción</h5>
                </div>
                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                <div class="tw-modal-cuerpo">
                    <input type="text" name="id_asigna_planeacion_actividad" id="id_asigna_planeacion_actividad" v-model="act.va.id_asigna_planeacion_actividad" hidden="true" >
                    <input type="text" name="id_asigna_generacion" id="id_asigna_generacion" v-model="act.va.id_asigna_generacion" hidden="true">
                    <input type="text" name="id_generacion" id="id_generacion" v-model="act.va.id_generacion" hidden="true">
                    <input type="text" name="generacion" id="generacion" v-model="act.va.generacion" hidden="true">
                    <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                        <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                            <textarea required class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="8" name="comentario" id="comentario" v-model="correct.va.comentario"></textarea>
                        </div>
                    </div>
                    <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click='submitCorreccion()'>Aceptar</button>
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </form>
        
    
</x-panel.modal>
