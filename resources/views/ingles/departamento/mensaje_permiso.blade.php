<form action="{{url("/ingles/modificacion_carga_academica_ingles/")}}" method="POST" role="form" >

        {{ csrf_field() }}
        ¿Realmente deseas dar permiso de modificacion  de carga academia a
          {{ $alumno[0]->nombre }}  {{ $alumno[0]->apaterno }} {{ $alumno[0]->amaterno }}?
        <input type="hidden" id="id_validar_carga" name="id_validar_carga" value="{{ $id_validar_carga }}">

    <div class="modal-footer">
        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
        <input id="confirma_elimina_oficio" type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-red-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-red-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" value="Aceptar"/>
    </div>
</form>