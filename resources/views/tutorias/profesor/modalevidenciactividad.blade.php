<x-panel.modal id="evidalumn" tamano="lg" sin-relleno clase-cerrar="close">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" >Evidencias</h5>
                
            </div>
            <form id="s">
                <div class="tw-modal-cuerpo">
                    <div class="tw:w-full tw:md:w-full tw:px-2">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla">
                            <thead>
                            <tr>
                                <td>Actividad</td>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-bind:value="es.evidencia" v-for="es in v">
                                <td>
                                    <label>@{{es.desc_actividad}}</label>
                                </td>
                                <td>
                                    <a :href="'/pdf/' + es.evidencia" target="_blank" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:float-right tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
</div>
                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        
    
</x-panel.modal>