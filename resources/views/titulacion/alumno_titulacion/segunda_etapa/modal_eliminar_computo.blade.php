<!-- Modal -->
<div  class="modal tw-modal-compat" :class="{mostrar:modal_eliminar_computo}">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" @click="cerrarModal_eliminar_computo();">&times;</button>
                <h4 class="modal-title tw:text-center">Eliminar equipo y/o material didáctico</h4>
            </div>
            <div class="modal-body">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <h4>¿ Seguro que quieres eliminar el equipo y/o material didáctico ?</h4>
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                        <p><b>Nombre del equipo o material didáctico: </b> @{{ comp.nombre_equipo }}</p>
                        <p><b>Descripción del equipo o material didáctico: </b> @{{ comp.descripcion }}</p>
                        <p><b>Folio fiscal del equipo o material didáctico: </b> @{{ comp.folio_fiscal }}</p>
                        <p><b>Nombre de la tienda del equipo o material didáctico: </b> @{{ comp.nombre_tienda }}</p>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="cerrarModal_eliminar_computo();">Cerrar</button>
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="eliminacion_computo();" >Aceptar</button>
                </div>
            </div>
        </div>

    </div>
</div>