<x-panel.modal id="modalsugerencia" tamano="md" sin-relleno clase-cerrar="close">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <div v-if="suge.sugerencia.id_sugerencia!=null">
                    <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Actualizar Sugerencia</h5>
                </div>
                <div v-else>
                    <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Sugerencia</h5>
                </div>
                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                {{ csrf_field() }}
                <div class="tw-modal-cuerpo">
                    <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                        <!--<pre>@{{ suge }}</pre>-->
                            <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                                <label>Decripción Actividad</label>
                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="4" disabled v-model="suge.actividad.desc_actividad"></textarea>
                            </div>
                            <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                                <label>Sugerencia de Cambio de Decripción Actividad</label>
                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="4" name="desc_actividad_cambio" disabled v-model="suge.sugerencia.desc_actividad_cambio"></textarea>
                            </div>
                            <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                                <label>Objetivo</label>
                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="4" disabled v-model="suge.actividad.objetivo_actividad"></textarea>
                            </div>
                            <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                                <label>Sugerencia de Cambio de Objetivo</label>
                                <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="4" name="objetivo_actividad_cambio" disabled v-model="suge.sugerencia.objetivo_actividad_cambio"></textarea>
                            </div>
                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <div>
                        <button type="button" @click="actualizasuge(1)" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-green-700 tw:dark:text-green-400 tw:ring-1 tw:ring-green-300 tw:ring-inset tw:hover:bg-green-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Aprobar</button>
                    </div>
                    <div>
                        <button type="button" @click="actualizasuge(3)" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Rechazar</button>
                    </div>
                    <div>
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </form>
        
    
</x-panel.modal>