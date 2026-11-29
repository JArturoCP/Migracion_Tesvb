<!-- Modal -->
<div class="modal fade tw-modal-compat" id="actualizacanalizacion" tabindex="-1" role="dialog" aria-hidden="true" data-panel-modal hidden>
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" >Actualizar Información</h5>
                <button type="button" class="tw:text-2xl tw:leading-none tw:text-gray-400 tw:hover:text-gray-700" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                <div class="modal-body">
                    <input type="text" name="id_alumno" id="id_alumno" v-model="can.va.id_alumno" hidden="true" >

                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div class="tw:w-full tw:md:w-full tw:px-2">
                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <thead>
                                <tr>
                                    <th scope="col" colspan="4" class="tw:text-center">DATOS DEL ESTUDIANTE</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td scope="col" colspan="3">CARRERA: @{{can.va.carrera}}</td>
                                    <td scope="col">SEMESTRE: @{{can.va.descripcion}}</td>
                                    <td scope="col">FECHA CITA ANTERIOR:  @{{can.va.fecha_canalizacion}}</td>
                                </tr>
                                <tr>
                                    <td scope="row" colspan="3">NOMBRE DEL ESTUDIANTE: @{{can.va.apaterno}} @{{can.va.amaterno}} @{{can.va.nombre}}</td>
                                    <td>GRUPO: @{{can.va.grupo}}</td>
                                    <td scope="col" >FECHA DE SIGUIENTE CITA:
                                        <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_canalizacion"
                                               name="fecha_canalizacion" min="<?php echo date("Y-m-d"); ?>"
                                               v-model="can.va.fecha_canalizacion" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td scope="row" colspan="3">NOMBRE DEL TUTOR: @{{can.va.nombre_tut}}</td>
                                    <td>HORA: <input type="time" name="hora" id="hora" v-model="hora" required></td>
                                </tr>
                                </tbody>
                            </table>
</div>

                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <thead>
                                <tr>
                                    <th scope="col" colspan="4" class="tw:text-center">OBSERVACIONES</th>
                                    <th scope="col" class="tw:text-center">OBSERVACIONES GENERALES</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th scope="row" colspan="3" >Aspectos sociológicos</th>
                                    <th scope="row" colspan="6" rowspan="9" >
                                <textarea type="text" id="observaciones" name="observaciones" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500"
                                          v-model="can.va.observaciones"></textarea>
                                    </th>
                                </tr>
                                <tr>
                                    <td>Indisciplina:</td>
                                    <td>@{{can.va.aspectos_sociologicos1}}</td>
                                    <td style="width: 8%">
                                        <select id="aspectos_sociologicos1" name="aspectos_sociologicos1" v-model="aspectos_sociologicos1"
                                                class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Problemas de integración:</td>
                                    <td>@{{can.va.aspectos_sociologicos2}}</td>
                                    <td style="width: 8%">
                                        <select id="aspectos_sociologicos2" name="aspectos_sociologicos2" v-model="aspectos_sociologicos2"
                                                class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Problemas familiares:</td>
                                    <td>@{{can.va.aspectos_sociologicos3}}</td>
                                    <td style="width: 8%">
                                        <select id="aspectos_sociologicos3" name="aspectos_sociologicos3" v-model="aspectos_sociologicos3"
                                                class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" colspan="3" >Aspectos académicos</th>
                                </tr>
                                <tr>
                                    <td>Dificultades de concentración:</td>
                                    <td>@{{can.va.aspectos_academicos1}}</td>
                                    <td style="width: 8%">
                                        <select id="aspectos_academicos1" name="aspectos_academicos1" v-model="aspectos_academicos1"
                                                class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Falta de motivación académica:</td>
                                    <td>@{{can.va.aspectos_academicos2}}</td>
                                    <td style="width: 8%">
                                        <select id="aspectos_academicos2" name="aspectos_academicos2" v-model="aspectos_academicos2"
                                                class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Bajo rendimiento académico:</td>
                                    <td>@{{can.va.aspectos_academicos3}}</td>
                                    <td style="width: 8%">
                                        <select id="aspectos_academicos3" name="aspectos_academicos3" v-model="aspectos_academicos3"
                                                class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" colspan="3">OTROS (especifique):
                                        <br>
                                        <textarea type="text" id="otros" name="otros" v-model="can.va.otros" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500"></textarea>
                                    </th>
                                </tr>
                                </tbody>
                            </table>
</div>

                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                <tbody>
                                <tr>
                                    <td>
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                            <div class="tw:w-full tw:md:w-4/12 tw:mb-4 tw:px-2">
                                                <label ><b>Estatus: @{{can.va.status}}</b></label>
                                                <select name="status" id="status" v-model="status" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                    <option disabled="true" selected>--Seleccione una opción--</option>
                                                    <option value="En Proceso">En Proceso</option>
                                                    <option value="Terminado">Terminado</option>
                                                </select>
                                            </div>
                                            <div class="tw:w-full tw:md:w-4/12 tw:mb-4 tw:px-2">
                                                <label ><b>Canalizado en: @{{can.va.desc_area}}</b></label>
                                                <select name="desc_area" id="desc_area" v-model="desc_area" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                    <option value="." selected>--Seleccione una opción--</option>
                                                    <option value="Área Psicológica">Área Psicológica</option>
                                                    <option value="Área Académica">Área Académica</option>
                                                    <option value="Área de Salud">Área de Salud</option>
                                                </select>
                                            </div>
                                            <div class="tw:w-full tw:md:w-4/12 tw:mb-4 tw:px-2">
                                                <label ><b>Subárea: @{{can.va.desc_subarea}}</b></label>
                                                <select name="desc_subarea" id="desc_subarea" v-model="desc_subarea" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" required>
                                                    <option value="." selected>--Ninguna--</option>
                                                    <option value="Asesoría Académica">Asesoría Académica</option>
                                                    <option value="Departamento de Residencia">Departamento de Residencia</option>
                                                    <option value="Departamento de Servicio Social">Departamento de Servicio Social</option>
                                                    <option value="Subdirección de Servicios Escolares">Subdirección de Servicios Escolares
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click='submitActualiza()'>Actualizar</button>
                    <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>
