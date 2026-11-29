<x-panel.modal id="modalsugerencia" tamano="md" sin-relleno clase-cerrar="close">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Sugerencia</h5>
        
      </div>
         <form id="pl">
            <div class="tw-modal-cuerpo">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                  <div class="tw:w-full tw:px-2">
                    <input type="text" name="id_plan_actividad" id="id_plan_actividad" 
                           v-model="actividad.des.id_plan_actividad" hidden="true">
                    <textarea type="text" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="comentario" name="comentario" v-model="comentario"
                              required="true"></textarea> 
                  </div>
                </div>
            </div>
            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
              <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="envsuge()">Enviar</button>
              <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
            </div>
         </form>
    
  
</x-panel.modal>