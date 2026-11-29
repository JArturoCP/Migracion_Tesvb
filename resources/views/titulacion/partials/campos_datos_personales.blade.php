<x-panel.tarjeta titulo="Identificación y contacto">
    <div class="tw:grid tw:gap-5 tw:sm:grid-cols-2 tw:xl:grid-cols-3">
        <div>
            <x-panel.input etiqueta="Número de cuenta" id="no_cuenta" name="no_cuenta"
                v-model="docu.no_cuenta" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-no_cuenta" />
            <p id="error-no_cuenta" v-if="docu.no_cuenta == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Nombre" id="nombre" name="nombre"
                v-model="docu.nombre_al" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-nombre" />
            <p id="error-nombre" v-if="docu.nombre_al == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Apellido paterno" id="apaterno" name="apaterno"
                v-model="docu.apaterno" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-apaterno" />
            <p id="error-apaterno" v-if="docu.apaterno == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Apellido materno" id="amaterno" name="amaterno"
                v-model="docu.amaterno" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-amaterno" />
            <p id="error-amaterno" v-if="docu.amaterno == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <x-panel.input etiqueta="CURP" id="curp" name="curp"
            v-model="docu.curp_al" disabled class="tw:disabled:cursor-not-allowed tw:opacity-70" required />

        <div>
            <x-panel.select etiqueta="Nacionalidad" id="id_nacionalidad" name="id_nacionalidad"
                v-model="docu.id_nacionalidad" required aria-describedby="error-id_nacionalidad">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="nacionalidad in nacionalidades" v-bind:value="nacionalidad.id_nacionalidad">@{{ nacionalidad.nacionalidad }}</option>
            </x-panel.select>
            <p id="error-id_nacionalidad" v-if="docu.id_nacionalidad == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <x-panel.input etiqueta="Correo electrónico" id="correo_electronico" name="correo_electronico" type="email"
            v-model="docu.correo_electronico" disabled class="tw:disabled:cursor-not-allowed tw:opacity-70" required />

        <div>
            <x-panel.input etiqueta="Teléfono" id="telefono" name="telefono" type="tel"
                v-model="docu.telefono" disabled class="tw:disabled:cursor-not-allowed tw:opacity-70" required aria-describedby="error-telefono" />
            <p id="error-telefono" v-if="docu.telefono == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.select etiqueta="Red social habitual" id="id_red_social" name="id_red_social"
                v-model="docu.id_red_social" required aria-describedby="error-id_red_social">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="red_social in redes_sociales" v-bind:value="red_social.id_red_social">@{{ red_social.red_social }}</option>
            </x-panel.select>
            <p id="error-id_red_social" v-if="docu.id_red_social == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Usuario de la red social" id="nombre_usuario_red" name="nombre_usuario_red"
                v-model="docu.nombre_usuario_red" required aria-describedby="error-nombre_usuario_red" />
            <p id="error-nombre_usuario_red" v-if="docu.nombre_usuario_red == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>
</x-panel.tarjeta>

<x-panel.tarjeta titulo="Trayectoria escolar">
    <div class="tw:grid tw:gap-5 tw:sm:grid-cols-2 tw:xl:grid-cols-3">
        <div>
            <x-panel.select etiqueta="Tipo de estudiante" id="id_tipo_estudiante" name="id_tipo_estudiante"
                v-model="docu.id_tipo_estudiante" required aria-describedby="error-id_tipo_estudiante">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="tipo_estudiante in tipos_estudiantes" v-bind:value="tipo_estudiante.id_tipo_estudiante">@{{ tipo_estudiante.tipo_estudiante }}</option>
            </x-panel.select>
            <p id="error-id_tipo_estudiante" v-if="docu.id_tipo_estudiante == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <x-panel.select etiqueta="Carrera" id="id_carrera" name="id_carrera"
            v-model="docu.id_carrera" disabled class="tw:disabled:cursor-not-allowed tw:opacity-70" required>
            <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
            <option v-for="carrera in carreras" v-bind:value="carrera.id_carrera">@{{ carrera.nombre }}</option>
        </x-panel.select>

        <div>
            <x-panel.select etiqueta="Plan de estudios" id="id_plan_estudio" name="id_plan_estudio"
                v-model="docu.id_plan_estudio" required aria-describedby="error-id_plan_estudio">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="plan in planes_estudios" v-bind:value="plan.id_plan_estudio">@{{ plan.plan_estudio }}</option>
            </x-panel.select>
            <p id="error-id_plan_estudio" v-if="docu.id_plan_estudio == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Promedio general del TESVB" id="promedio_general_tesvb" name="promedio_general_tesvb" type="number"
                v-model="docu.promedio_general_tesvb" min="0" max="100" step="any" required aria-describedby="error-promedio_general_tesvb" />
            <p id="error-promedio_general_tesvb" v-if="docu.promedio_general_tesvb == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.select etiqueta="¿Reprobaste alguna materia?" id="reprobacion_mat" name="reprobacion_mat"
                v-model="docu.reprobacion_mat" required aria-describedby="error-reprobacion_mat">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="responder in responder" v-bind:value="responder.id_respuesta">@{{ responder.descripcion }}</option>
            </x-panel.select>
            <p id="error-reprobacion_mat" v-if="docu.reprobacion_mat == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Ingreso al TESVB" id="fecha_ingreso_tesvb" name="fecha_ingreso_tesvb" type="date"
                v-model="docu.fecha_ingreso_tesvb" required aria-describedby="error-fecha_ingreso_tesvb" />
            <p id="error-fecha_ingreso_tesvb" v-if="docu.fecha_ingreso_tesvb == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Egreso del TESVB" id="fecha_egreso_tesvb" name="fecha_egreso_tesvb" type="date"
                v-model="docu.fecha_egreso_tesvb" required aria-describedby="error-fecha_egreso_tesvb" />
            <p id="error-fecha_egreso_tesvb" v-if="docu.fecha_egreso_tesvb == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <x-panel.select etiqueta="Semestres cursados" id="id_semestre" name="id_semestre"
            v-model="docu.id_semestre" required>
            <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
            <option v-for="numeros_sem in numeros_semestres" v-bind:value="numeros_sem.id_semestre">@{{ numeros_sem.id_semestre }}</option>
        </x-panel.select>

        <div>
            <x-panel.input etiqueta="Ingreso a preparatoria o bachillerato" id="fecha_ingreso_preparatoria" name="fecha_ingreso_preparatoria" type="date"
                v-model="docu.fecha_ingreso_preparatoria" required aria-describedby="error-fecha_ingreso_preparatoria" />
            <p id="error-fecha_ingreso_preparatoria" v-if="docu.fecha_ingreso_preparatoria == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Egreso de preparatoria o bachillerato" id="fecha_egreso_preparatoria" name="fecha_egreso_preparatoria" type="date"
                v-model="docu.fecha_egreso_preparatoria" required aria-describedby="error-fecha_egreso_preparatoria" />
            <p id="error-fecha_egreso_preparatoria" v-if="docu.fecha_egreso_preparatoria == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>
</x-panel.tarjeta>

<x-panel.tarjeta titulo="Trámite de titulación">
    <div class="tw:grid tw:gap-5 tw:sm:grid-cols-2 tw:xl:grid-cols-3">
        <div>
            <x-panel.input etiqueta="Emisión del certificado" id="fecha_emision_certificado" name="fecha_emision_certificado" type="date"
                v-model="docu.fecha_emision_certificado" required aria-describedby="error-fecha_emision_certificado" />
            <p id="error-fecha_emision_certificado" v-if="docu.fecha_emision_certificado == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Registro del trámite" id="fecha_reg_tramite_titulacion" name="fecha_reg_tramite_titulacion" type="date"
                v-model="docu.fecha_reg_tramite_titulacion" required aria-describedby="error-fecha_reg_tramite_titulacion" />
            <p id="error-fecha_reg_tramite_titulacion" v-if="docu.fecha_reg_tramite_titulacion == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Pago de derecho de titulación" id="fecha_pag_derechos_titulacion" name="fecha_pag_derechos_titulacion" type="date"
                v-model="docu.fecha_pag_derechos_titulacion" required aria-describedby="error-fecha_pag_derechos_titulacion" />
            <p id="error-fecha_pag_derechos_titulacion" v-if="docu.fecha_pag_derechos_titulacion == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <x-panel.select etiqueta="Opción de titulación" id="id_opcion_titulacion" name="id_opcion_titulacion"
            v-model="docu.id_opcion_titulacion" disabled class="tw:disabled:cursor-not-allowed tw:opacity-70" required>
            <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
            <option v-for="opcion in opciones_titulacion" v-bind:value="opcion.id_opcion_titulacion">@{{ opcion.opcion_titulacion }}</option>
        </x-panel.select>

        <div class="tw:sm:col-span-2">
            <x-panel.textarea etiqueta="Nombre del proyecto" id="nom_proyecto" name="nom_proyecto" rows="2"
                v-model="docu.nom_proyecto" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-nom_proyecto" />
            <p id="error-nom_proyecto" v-if="docu.nom_proyecto == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <x-panel.input etiqueta="Jefe de división" id="nombre_jefe" name="nombre_jefe"
            v-model="docu.nombre_jefe" disabled class="tw:disabled:cursor-not-allowed tw:opacity-70" required />


        <div class="tw:sm:col-span-2">
            <x-panel.textarea etiqueta="Empresa de residencia profesional" id="nom_empresa" name="nom_empresa" rows="2"
                v-model="docu.nom_empresa" v-on:keyup="registro_hecho == 0 && ($event.target.value = $event.target.value.toUpperCase())" required aria-describedby="error-nom_empresa" />
            <p id="error-nom_empresa" v-if="docu.nom_empresa == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.select etiqueta="Tipo de donación" id="id_tipo_donacion" name="id_tipo_donacion"
                v-model="docu.id_tipo_donacion" required aria-describedby="error-id_tipo_donacion">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="donacion in tipos_donaciones" v-bind:value="donacion.id_tipo_donacion">@{{ donacion.tipo_donacion }}</option>
            </x-panel.select>
            <p id="error-id_tipo_donacion" v-if="docu.id_tipo_donacion == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>
</x-panel.tarjeta>

<x-panel.tarjeta titulo="Domicilio">
    <div class="tw:grid tw:gap-5 tw:sm:grid-cols-2 tw:xl:grid-cols-3">
        <div>
            <x-panel.input etiqueta="Calle" id="calle_domicilio" name="calle_domicilio"
                v-model="docu.calle_domicilio" v-on:keyup="registro_hecho == 0 && ($event.target.value = $event.target.value.toUpperCase())" required aria-describedby="error-calle_domicilio" />
            <p id="error-calle_domicilio" v-if="docu.calle_domicilio == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Número" id="numero_domicilio" name="numero_domicilio"
                v-model="docu.numero_domicilio" v-on:keyup="registro_hecho == 0 && ($event.target.value = $event.target.value.toUpperCase())" required aria-describedby="error-numero_domicilio" />
            <p id="error-numero_domicilio" v-if="docu.numero_domicilio == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.input etiqueta="Colonia o comunidad" id="colonia_domicilio" name="colonia_domicilio"
                v-model="docu.colonia_domicilio" v-on:keyup="registro_hecho == 0 && ($event.target.value = $event.target.value.toUpperCase())" required aria-describedby="error-colonia_domicilio" />
            <p id="error-colonia_domicilio" v-if="docu.colonia_domicilio == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.select etiqueta="Entidad federativa" id="entidad_federativa" name="entidad_federativa"
                v-model="docu.entidad_federativa" v-on:change="municipios_estado($event)" required aria-describedby="error-entidad_federativa">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="estado in estados" v-bind:value="estado.id_estado">@{{ estado.nombre_estado }}</option>
            </x-panel.select>
            <p id="error-entidad_federativa" v-if="docu.entidad_federativa == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.select etiqueta="Municipio o ciudad" id="municipio_domicilio" name="municipio_domicilio"
                v-model="docu.municipio_domicilio" required aria-describedby="error-municipio_domicilio">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="municipio in municipios" v-bind:value="municipio.id_municipio">@{{ municipio.nombre_municipio }}</option>
            </x-panel.select>
            <p id="error-municipio_domicilio" v-if="docu.municipio_domicilio == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>
</x-panel.tarjeta>

<x-panel.tarjeta titulo="Información complementaria">
    <div class="tw:grid tw:gap-5 tw:sm:grid-cols-2 tw:xl:grid-cols-3">
        <div>
            <x-panel.select etiqueta="¿Presentas alguna discapacidad?" id="presenta_discapacidad" name="presenta_discapacidad"
                v-model="docu.presenta_discapacidad" required aria-describedby="error-presenta_discapacidad">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="responder in responder" v-bind:value="responder.id_respuesta">@{{ responder.descripcion }}</option>
            </x-panel.select>
            <p id="error-presenta_discapacidad" v-if="docu.presenta_discapacidad == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div v-if="docu.presenta_discapacidad == 1">
            <x-panel.input etiqueta="Discapacidad que presentas" id="discapacidad_que_presenta" name="discapacidad_que_presenta"
                v-model="docu.discapacidad_que_presenta" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-discapacidad_que_presenta" />
            <p id="error-discapacidad_que_presenta" v-if="docu.discapacidad_que_presenta == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div>
            <x-panel.select etiqueta="¿Hablas alguna lengua indígena?" id="lengua_indigena" name="lengua_indigena"
                v-model="docu.lengua_indigena" required aria-describedby="error-lengua_indigena">
                <option disabled selected hidden v-bind:value="0">Selecciona una opción</option>
                <option v-for="responder in responder" v-bind:value="responder.id_respuesta">@{{ responder.descripcion }}</option>
            </x-panel.select>
            <p id="error-lengua_indigena" v-if="docu.lengua_indigena == 0" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>

        <div v-if="docu.lengua_indigena == 1">
            <x-panel.input etiqueta="Lengua indígena que hablas" id="habla_lengua_indigena" name="habla_lengua_indigena"
                v-model="docu.habla_lengua_indigena" onkeyup="this.value = this.value.toUpperCase()" required aria-describedby="error-habla_lengua_indigena" />
            <p id="error-habla_lengua_indigena" v-if="docu.habla_lengua_indigena == ''" class="tw:mt-1.5 tw:text-xs tw:text-red-600 tw:dark:text-red-400">Este campo es obligatorio</p>
        </div>
    </div>
</x-panel.tarjeta>
