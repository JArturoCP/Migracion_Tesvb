<x-panel.modal id="modalreportesemestral" tamano="md" sin-relleno>
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="exampleModalScrollableTitle">Agregar Datos</h5>
            </div>
            <div class="tw-modal-cuerpo">
                <input type="text" id="id_asigna_generacion" name="id_asigna_generacion" v-model="report.ver.id_asigna_generacion" 
                        hidden="true">
                <input type="text" id="nombre" name="nombre" v-model="report.ver.nombre" hidden="true">
                <input type="text" id="apaterno" name="apaterno" v-model="report.ver.apaterno" hidden="true">
                <input type="text" id="amaterno" name="amaterno" v-model="report.ver.amaterno" hidden="true">
                <input type="text" id="cuenta" name="cuenta" v-model="report.ver.cuenta" hidden="true">
                <input type="text" id="beca" name="beca" v-model="report.ver.beca" hidden="true"> 
                <input type="text" id="materias_repeticion" name="materias_repeticion" v-model="report.ver.materias_repeticion" 
                hidden="true">
                <input type="text" id="materias_especial" name="materias_especial" v-model="report.ver.materias_especial" hidden="true">
                <input type="text" id="estado" name="estado" v-model="report.ver.estado" hidden="true">
                  <form>      
                      <div align="center">
                        <h5>Tutorias</h5>
                      </div>
                      <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:mb-4 tw:md:w-6/12 tw:px-2">
                          <label>Grupal</label>
                            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="tutoria_grupal" name="tutoria_grupal" v-model="tutoria_grupal" 
                                    required="true">
                                <option>Si</option>
                                <option>No</option>
                          </select>
                        </div>
                        <div class="tw:w-full tw:mb-4 tw:md:w-6/12 tw:px-2">
                          <label>Individual</label>
                            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="tutoria_individual" name="tutoria_individual" v-model="tutoria_individual"
                                    required="true">
                                <option>Si</option>
                                <option>No</option>
                           </select>
                        </div>
                      </div>
                      <br>
                      <div align="center">
                        <h5>Apoyo</h5>
                      </div>
                      <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:mb-4 tw:md:w-4/12 tw:px-2">
                          <label>Académico</label>
                             <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="academico" name="academico"  v-model="academico"required="true">
                                <option>Si</option>
                                <option>No</option>
                            </select>
                        </div>
                        <div class="tw:w-full tw:mb-4 tw:md:w-4/12 tw:px-2">
                          <label>Médico</label>
                            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="medico" name="medico" v-model="medico" required="true">
                                <option>Si</option>
                                <option>No</option>
                            </select>
                        </div>
                        <div class="tw:w-full tw:mb-4 tw:md:w-4/12 tw:px-2">
                          <label>Psicológico</label>
                            <select class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="psicologico" name="psicologico" v-model="psicologico" required="true">
                                <option>Si</option>
                                <option>No</option>
                            </select>
                        </div>
                      </div>
                      <div class="tw:w-full tw:mb-4 tw:md:w-full tw:px-2">
                          <label>Observaciones</label>
                          <textarea type="text" id="observaciones" name="observaciones" v-model="observaciones" 
                            class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" maxlength="38"></textarea>
                          <small>Las observaciones deben contener un máximo de 38 caracteres.</small>
                      </div>
                  </form>
            </div>
            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="enviadatos()">Aceptar</button>
                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
            </div>
        
    
</x-panel.modal>