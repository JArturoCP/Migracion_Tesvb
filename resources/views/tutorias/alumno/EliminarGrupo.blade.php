<x-panel.modal id="EliminarGrupo" tamano="md" sin-relleno aria-labelledby="exampleModalLabel">
            <div class="tw:px-6 tw:pt-6 tw:pr-14">
                <h5 class="tw:text-lg tw:font-semibold tw:text-gray-800 tw:dark:text-white/90 tw:text-center" id="exampleModalLabel">Eliminar grupo</h5>
            </div>
            <div class="tw-modal-cuerpo">
                <h4 class="tw:text-center"><p>Al eliminar el grupo se elimina:</p> <p class="tw:font-semibold"> * Tutor asignado</p> <p class="tw:font-semibold">* Estudiantes asignados al grupo</p>
                    <p>¿ Seguro que deseas eliminar el grupo <b class="h3 tw:font-semibold"> @{{ nomg }}
                        </b> ?</p></h4>
            </div>
            <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                <button type="button" @click="borrarGrupo()" data-dismiss="modal" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Confirmar</button>
                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
            </div>
        
    
</x-panel.modal>
