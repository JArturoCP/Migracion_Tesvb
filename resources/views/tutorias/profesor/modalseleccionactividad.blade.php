<x-panel.modal id="modalseleccionactividad" tamano="md" sin-relleno clase-cerrar="close">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                
            </div>
            <form>
                <div class="tw-modal-cuerpo">
                    <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                        <h5>¿Desea agregar esta actividad a su planeación?</h5>
                        <input type="hidden" id="id_plan_actividad" name="id_plan_actividad"
                            v-model="estra.planeacion.id_plan_actividad">

                        <input type="hidden" id="id_asigna_generacion" name="id_asigna_generacion"
                            v-model="estra.planeacion.id_asigna_generacion">

                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <div>
                        <button type="button" @click="enviaseleccionado()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Aceptar</button>
                    </div>
                    <div>
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        
    
</x-panel.modal>