<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-3/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <label for="numero_acta_titulación">Número de la acta de titulación</label>
            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="hidden"  id="id_acta_titulacion" name="id_acta_titulacion"  value="{{ $datos_acta->id_acta_titulacion }}"  required>

            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="numero_acta_titulacion" name="numero_acta_titulacion"  readonly value="{{ $datos_acta->numero_acta_titulacion }}"  required>

        </div>
    </div>
    <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
        <div class="tw:mb-4">
            <label for="numero_libro_acta_titulacion	">Número del libro de actas de titulación</label>
            <input class="required tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="numero_libro_acta_titulacion" name="numero_libro_acta_titulacion" readonly value="{{ $datos_acta->numero_libro_acta_titulacion }}"  type="text"   value="" />
        </div>
    </div>
    <div class="tw:w-full tw:lg:w-3/12 tw:px-2">
        <div class="tw:mb-4">
            <label for="foja_acta_titulacion">Número de foja de la acta de titulación</label>
            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"   type="text"  id="foja_acta_titulacion" name="foja_acta_titulacion" readonly value="{{ $datos_acta->foja_acta_titulacion }}"    required>

        </div>
    </div>

</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

    <div class="tw:w-full tw:lg:w-5/12 tw:lg:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <label for="hora_conformidad_acta">Hora de conformidad de la acta  de titulación</label>
            <input id="hora_conformidad_acta" class="time tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="time" value="{{ $datos_acta->hora_conformidad_acta }}" name="hora_conformidad_acta"  />
        </div>
    </div>
    <div class="tw:w-full tw:lg:w-5/12 tw:px-2">
        <div class="tw:mb-4">
            <label for="hora_levantamiento_acta">Hora de levantamiento de la acta  de titulación</label>
            <input id="hora_levantamiento_acta" class="time tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="time" value="{{ $datos_acta->hora_levantamiento_acta }}" name="hora_levantamiento_acta"  />
        </div>
    </div>


</div>

