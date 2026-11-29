<x-panel.modal id="Alumnos" tamano="md" sin-relleno aria-labelledby="exampleModalScrollableTitle">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90" id="exampleModalScrollableTitle">Asignar Estudiantes</h5>
            </div>
            <div class="tw-modal-cuerpo">
                <form id="search1" class="tw:pb-4" v-if="alumnosgeneracion.length>0">
                    <div class="tw:flex tw:w-full tw:items-stretch">
                        <div class="tw:flex">
                            <span class="tw:inline-flex tw:h-full tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400" id="i"><i class="fas fa-search"></i></span>
                        </div>
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="query" v-model="searchQuery1" placeholder="Buscar">
                    </div>
                </form>
                <label class="form-checkbox" v-if="alumnosgeneracion.length>0">
                    <input type="checkbox" v-model="selectAll" @click="seleccionar_todos">
                    <i class="form-icon tw:text-brand-500"> Seleccionar todo</i>
                </label>
                <div class="tableFixHeadModal" v-if="alumnosgeneracion.length>0">
                    <data-table class="tw:w-full tw-tabla tw-tabla-compacta tw:px-2" :data="alumnosgeneracion" :columns-to-display="columnasM" :filter-key="searchQuery1">
                        <template slot=" " scope="alu">
                            <input type="checkbox" :value="alu.entry.id_alumno" v-model="seleccionados">
                            <i class="form-icon"></i>
                        </template>
                        <template slot="Cuenta" scope="alu">
                            <div class="tw:font-semibold tw:pt-2">
                                @{{alu.entry.cuenta}}
                            </div>
                        </template>
                        <template slot="Nombre" scope="alu">
                            <div class="tw:pt-2">@{{ alu.entry.apaterno }} @{{ alu.entry.amaterno}} @{{ alu.entry.nombre }}</div>
                        </template>
                        <template slot="nodata">
                            <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:font-semibold tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:text-center">Ningún dato encontrado</div>
                        </template>
                    </data-table>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-else>
                    <div class="tw:w-full tw:text-center tw:px-2">
                        <h5 class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:font-semibold">Se han asignado todos los estudiantes</h5>
                    </div>
                </div>
            </div>
            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" v-if="alumnosgeneracion.length>0 && seleccionados.length>0" @click="Guardar()">Asignar</button>
                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="BorrarSeleccionados()" data-dismiss="modal">Cancelar</button>
            </div>
        
    
</x-panel.modal>
