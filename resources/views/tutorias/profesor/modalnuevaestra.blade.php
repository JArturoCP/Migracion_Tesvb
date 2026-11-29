<x-panel.modal id="modalnuevaestra" tamano="md" sin-relleno clase-cerrar="close">
      <div class="tw:px-6 tw:pt-6 tw:pr-14">
        <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Actualizar Estrategia</h5>
        
      </div>
         <form id="s">
            <div class="tw-modal-cuerpo">   
                <div class="tw:w-full tw:md:w-full tw:px-2">
                    <input type="text" id="id_asigna_planeacion_tutor" name="id_asigna_planeacion_tutor"
                           v-model="ingresado.env.id_asigna_planeacion_tutor" hidden="true">
                    <input type="text" id="id_asigna_generacion" name="id_asigna_generacion" 
                           v-model="ingresado.env.id_asigna_generacion" hidden="true">
                    <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="8" id="estrategia" name="estrategia" v-model="ingresado.env.estrategia" 
                              required="true"> 
                    </textarea>    
                    <label>Requiere subir evidencia</label>
                    <div>
                        <input type="checkbox" class="" id="requiere_evidencia" name="requiere_evidencia" 
                            v-model="ingresado.env.requiere_evidencia">
                    </div>   
                </div>
            </div>
            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
              <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="nueva()">Actualizar</button>
              <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
            </div>
         </form>
    
  
</x-panel.modal>