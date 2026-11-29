<x-panel.modal id="modal_modificar_semestre_grupo" tamano="md" sin-relleno clase-cerrar="close">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Modificar semestre al grupo</h5>
                
            </div>
            <form>
                <div class="tw-modal-cuerpo">
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:md:w-full tw:px-2">
                            <h5 class="tw:text-center">Carrera:@{{ datos_generacion.carrera }} <br>
                                Generación:@{{ datos_generacion.generacion }}<br>
                                Grupo:@{{ datos_generacion.grupo }}</h5>

                        </div>
                    </div>
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:md:w-full tw:px-2">

                            <label for="personal">Selecciona el semestre del grupo</label>
                            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  v-validate="'required'" v-model="datos_generacion.id_grupo_tutoria">
                                <option disabled selected hidden :value="0">Selecciona una opción</option>
                                <option v-for="respuesta in catalogo_semestres" v-bind:value="respuesta.id_grupo_tutorias" >@{{respuesta.descripcion }}</option>
                            </select>


                        </div>
                    </div>
                    <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                        <input type="text" id="id_semestre_grupo" name="id_semestre_grupo"
                               v-model="datos_generacion.id_semestre_grupo"  hidden>

                    </div>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <div>
                        <button type="button" @click="guardar_mod_semestre_grupo()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>
                    </div>
                    <div>
                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        
    
</x-panel.modal>