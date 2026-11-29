<x-panel.modal id="modaldesarrollosug" tamano="md" sin-relleno clase-cerrar="close">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Sugerencias</h5>
        
      </div>
         <form id="pl">
            <div class="tw-modal-cuerpo">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                  <div class="tw:w-full tw:px-2">
                    <input type="text" id="id_plan_actividad" name="id_plan_actividad" v-model="sug.corr.id_plan_actividad" 
                          hidden="true">
                    <input type="text" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" v-model="sug.corr.comentario" disabled="true">
                    <br>
                  </div>
                  <div class="tw:min-w-0 tw:flex-1 tw:px-2">
                    <label>Fecha de Inicio</label>
                    <input type="date" id="fi_actividad" name="fi_actividad" v-model="sug.corr.fi_actividad" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" 
                     min="<?php echo date("Y-m-d"); ?>" required="true">
                  </div>
                  <div class="tw:min-w-0 tw:flex-1 tw:px-2">
                    <label>Fecha Final</label>
                    <input type="date" id="ff_actividad" name="ff_actividad" v-model="sug.corr.ff_actividad" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" 
                     min="<?php echo date("Y-m-d"); ?>" required="true">
                  </div>
                  <div class="tw:w-full tw:px-2">
                    <label>Descripción</label>
                    <textarea type="text" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="desc_actividad" name="desc_actividad" 
                    v-model="sug.corr.desc_actividad" required="true"></textarea> 
                  </div>
                  <div class="tw:w-full tw:px-2">
                    <label>Objetivo</label>
                    <textarea type="text" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" id="objetivo_actividad" name="objetivo_actividad" 
                    v-model="sug.corr.objetivo_actividad" required="true"></textarea> 
                  </div>
                </div>
            </div>
            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
              <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="correcion()">Enviar</button>
              <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
            </div>
         </form>
    
  
</x-panel.modal>