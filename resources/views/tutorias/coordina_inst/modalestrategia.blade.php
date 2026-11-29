<x-panel.modal id="modalestrategia" tamano="md" sin-relleno clase-cerrar="close">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                    <div v-if="estra.planeacion.id_estrategia==2">
                        <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Ver Estrategia</h5>
                    </div>
                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                {{ csrf_field() }}
                <div class="tw-modal-cuerpo">
                    <!--<pre>@{{ estra }}</pre>-->
                    <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                        <textarea required class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="8" id="estrategia" name="estrategia" v-model="estra.planeacion.estrategia" disabled></textarea>
                        <label>Requiere subir evidencia</label>
                        <div v-if="estra.planeacion.requiere_evidencia==1">
                            <input type="checkbox" class="" id="requiere_evidencia" name="requiere_evidencia" v-model="estra.planeacion.requiere_evidencia" checked disabled>
                        </div>
                        <div v-else>
                            <input type="checkbox" class="" id="requiere_evidencia" name="requiere_evidencia"  v-model="estra.planeacion.requiere_evidencia" disabled>
                        </div>
                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <div>
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </form>
        
    
</x-panel.modal>


