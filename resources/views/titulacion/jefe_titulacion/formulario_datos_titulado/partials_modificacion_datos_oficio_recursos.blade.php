<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
<div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
    <div class="tw:mb-4">
        <label for="fecha_oficio_recurso">Fecha de registro del oficio de recurso</label>
        <input class="datepicker tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" readonly  type="text"  id="fecha_oficio_recurso" name="fecha_oficio_recurso" data-date-format="dd/mm/yyyy" placeholder="DD/MM/YYYY" value="{{ $reg_oficio_recursos->fecha_oficio_recursos }}" required>

    </div>
</div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
    <div class="tw:mb-4">
        <label for="numero_oficio_recurso">Número del oficio de recurso</label>
        <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_oficio_recurso" name="numero_oficio_recurso" onkeyup="javascript:this.value=this.value.toUpperCase();"  value="{{ $reg_oficio_recursos->numero_oficio_recursos }}" />
    </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready( function() {
        $( '.fecha_oficio_recur').datepicker({
            pickTime: false,
            autoclose: true,
            language: 'es',

        });
    });
</script>