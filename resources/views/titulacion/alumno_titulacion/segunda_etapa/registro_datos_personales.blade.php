@extends('layouts.panel')
@section('title', 'Registro de datos personales')

@include('partials.panel.recursos_app', ['vue' => true, 'axios' => true])

@section('content')
    <x-panel.encabezado titulo="Registro de datos personales" :migas="['Titulación' => null]" />

    <div id="reg_datos" x-ignore data-carga-axios>

        <template v-if="cargando">
            <p role="status" class="tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">Cargando datos del estudiante…</p>
        </template>
        <template v-if="errorCarga">
            <x-panel.alerta tipo="error">No se pudieron cargar los datos del estudiante.</x-panel.alerta>
            <x-panel.boton variante="secundario" class="tw:mt-3" v-on:click="Documentacion">Reintentar</x-panel.boton>
        </template>

        <template v-if="!cargando && !errorCarga">
            <div class="tw:space-y-5">
                <x-panel.alerta v-if="registro_hecho > 0 && docu.id_estado_enviado == 1" titulo="Datos enviados">
                    El Departamento de Titulación revisará tus datos personales.
                </x-panel.alerta>
                <x-panel.alerta v-if="registro_hecho > 0 && docu.id_estado_enviado == 3" titulo="Correcciones enviadas">
                    El Departamento de Titulación volverá a revisar tu registro.
                </x-panel.alerta>
                <x-panel.alerta v-if="registro_hecho > 0 && docu.id_estado_enviado == 2" tipo="advertencia" titulo="Correcciones solicitadas">
                    <p class="tw:whitespace-pre-line tw:break-words" v-text="docu.comentario"></p>
                </x-panel.alerta>
                <x-panel.alerta v-if="registro_hecho > 0 && docu.id_estado_enviado == 4" tipo="exito" titulo="Datos autorizados">
                    Acude al Centro de Información para entregar la documentación correspondiente.
                    Si tu opción de titulación es informe técnico, proyecto de investigación, tesis o tesina, lleva el documento en PDF.
                </x-panel.alerta>
                <x-panel.tarjeta v-if="registro_hecho > 0 && docu.id_estado_enviado == 5" titulo="Documentos autorizados">
                    <p class="tw:mb-4 tw:text-sm tw:text-gray-600 tw:dark:text-gray-300">
                        Agenda una cita en el Sistema de Citas y lleva en físico los requisitos que ya fueron autorizados.
                        Descarga e imprime los siguientes documentos.
                    </p>
                    <ul class="tw:flex tw:flex-wrap tw:gap-3">
                        <li><x-panel.boton variante="secundario" :href="url('/titulacion/pdf_proyecto_titulacion/'.$id_alumno)" target="_blank" rel="noopener">Liberación del proyecto</x-panel.boton></li>
                        <li><x-panel.boton variante="secundario" :href="url('/titulacion/pdf_solicitud_opcion_titulacion/'.$id_alumno)" target="_blank" rel="noopener">Solicitud de opción de titulación</x-panel.boton></li>
                        <li><x-panel.boton variante="secundario" :href="url('/titulacion/pdf_constancia_no_incoveniencia/'.$id_alumno)" target="_blank" rel="noopener">Constancia de no inconveniencia</x-panel.boton></li>
                        <li v-if="veri_anterior_2010 == 0"><x-panel.boton variante="secundario" :href="url('/titulacion/pdf_constancia_liberación/'.$id_alumno)" target="_blank" rel="noopener">Constancia de liberación</x-panel.boton></li>
                    </ul>
                </x-panel.tarjeta>

                <template v-if="registro_hecho == 0 || docu.id_estado_enviado == 0 || docu.id_estado_enviado == 2">
                    <div class="tw:space-y-5">
                        @include('titulacion.partials.campos_datos_personales')

                        <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3">
                            <x-panel.badge v-if="registro_hecho > 0 && docu.mencion_honorifica == 1" tono="exito">Con mención honorífica</x-panel.badge>
                            <x-panel.boton v-if="registro_hecho == 0" v-on:click="guardar_datos" v-bind:disabled="estado_guardar_datos">Guardar datos</x-panel.boton>
                            <x-panel.boton v-if="registro_hecho > 0" v-on:click="modificar_datos" v-bind:disabled="estado_guardar_datos">Guardar cambios</x-panel.boton>
                        </div>
                    </div>
                </template>

                <template v-if="registro_hecho > 0 && (docu.id_estado_enviado == 0 || docu.id_estado_enviado == 2)">
                    @include('titulacion.partials.donaciones_datos_personales', ['revision' => false])
                </template>
            </div>
        </template>

        @include('titulacion.alumno_titulacion.segunda_etapa.modal_agregar_libro')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_modificar_libro')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_eliminar_libro')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_agregar_computo')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_modificar_computo')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_eliminar_computo')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_enviar')
        @include('titulacion.alumno_titulacion.segunda_etapa.modal_enviar_modificacion')
    </div>
@endsection

@push('scripts')
    <script>
        new Vue({
            el:"#reg_datos",

            data(){
                return {

                    //lo inicialisamos el array
                    datos:[],
                    registro_hecho:0,
                    cargando:true,
                    errorCarga:false,
                    carreras:[],
                    planes_estudios:[],
                    opciones_titulacion:[],
                    respuestas:[],
                    numeros_semestres:[],
                    estados:[],
                    municipios:[],
                    tipos_donaciones:[],
                    responder:[],
                    contar_formulario:0,
                    estado_guardar_datos:false,
                    datos_registrados:[],
                    libros:[],
                    computo:[],
                    contar_libro:0,
                    contar_computo:0,
                    veri_anterior_2010:[],
                    tipos_estudiantes:[],
                    redes_sociales:[],
                    nacionalidades:[],
                    estudios_antecedentes:[],


                    docu:{
                        id_reg_dato_alum: 0,
                        correo_electronico:"",
                        id_alumno:0,
                        fecha_emision_certificado:"",
                        fecha_reg_tramite_titulacion:"",
                        fecha_pag_derechos_titulacion:"",
                        no_cuenta:"",
                        id_tipo_estudiante:0,
                        nombre_al:"",
                        apaterno:"",
                        amaterno:"",
                        curp_al:"",
                        id_carrera:0,
                        id_semestre:0,
                        id_plan_estudio:0,
                        promedio_general_tesvb:0,
                        reprobacion_mat:0,
                        fecha_ingreso_tesvb:"",
                        fecha_egreso_tesvb:"",
                        num_sem_cursados:"",
                        id_opcion_titulacion:0,
                        nom_proyecto:"",
                        calle_domicilio:"",
                        numero_domicilio:"",
                        colonia_domicilio:"",
                        municipio_domicilio:0,
                        entidad_federativa:0,
                        telefono:"",
                        id_jefe_division:"",
                        nombre_jefe:"",
                        nom_empresa:"",
                        id_red_social:0,
                        nombre_usuario_red:"",
                        id_tipo_donacion:0,
                        id_tipo_donaciones:0,
                        presenta_discapacidad:0,
                        discapacidad_que_presenta:"",
                        lengua_indigena:0,
                        habla_lengua_indigena:"",
                        mencion_honorifica:0,
                        id_nacionalidad:0,
                        fecha_ingreso_preparatoria:"",
                        fecha_egreso_preparatoria:"",
                    //    id_tipo_estudio_antecedente:0,
                        id_estado_enviado:0,
                        comentario:"",


                    },
                    libro:{
                        titulo:"",
                        autor:"",
                        editorial:"",
                    },

                    lib:{
                        id_titulo_libro:0,
                        id_reg_dato_alum: 0,
                        titulo:"",
                        autor:"",
                        editorial:"",
                    },
                    comput:{
                        nombre_equipo :"",
                        descripcion :"",
                        folio_fiscal :"",
                        nombre_tienda :"",
                    },
                    comp:{
                        id_equipo_computo:0,
                        nombre_equipo :"",
                        descripcion :"",
                        folio_fiscal :"",
                        nombre_tienda :"",
                    },

                    id_tipo_descuento:0,
                    id_estado:0,
                    estado_guardar_libro:false,
                    estado_guardar_computo:false,
                    id_titulo_libro:0,
                    estado_guardar_envio:false,
                    estado_guardar_envio_mod:false,

                }
            },
            methods: {
                //meetodo para mostrar tabla
                async Documentacion() {
                    this.cargando = true;
                    this.errorCarga = false;

                    try {
                        const contar = await axios.get('/titulacion/estado_reg_personales/{{$id_alumno}}');
                        this.registro_hecho = contar.data;
                        if(this.registro_hecho == 0){
                            const responder = await axios.get('/ambiental/respuestas/');
                            this.responder = responder.data;
                            const carreras = await axios.get('/titulacion/careras_tesvb/');
                            this.carreras = carreras.data;
                            const planes_estudios = await axios.get('/titulacion/planes_estudio_tesvb/');
                            this.planes_estudios = planes_estudios.data;
                            const respuestas = await axios.get('/titulacion/respuestas_tesvb/');
                            this.respuestas = respuestas.data;
                            const num_semestres = await axios.get('/titulacion/numeros_semestres_tesvb/');
                            this.numeros_semestres = num_semestres.data;
                            const opciones_titulacion = await axios.get('/titulacion/opciones_titulacion_tesvb/');
                            this.opciones_titulacion = opciones_titulacion.data;
                            const estados = await axios.get('/titulacion/entidades_federativas/');
                            this.estados = estados.data;

                            const datos = await axios.get('/titulacion/datos_personales/{{$id_alumno}}');
                            this.datos= datos.data;

                            const tipos_donaciones = await axios.get('/titulacion/tipo_donaciones/'+this.datos.id_tipo_descuento);
                            this.tipos_donaciones= tipos_donaciones.data;

                            const nacionalidades = await axios.get('/titulacion/nacionalidades/');
                            this.nacionalidades= nacionalidades.data;

                            const antecedentes_estudios = await axios.get('/titulacion/antecedentes_estudios/');
                            this.estudios_antecedentes = antecedentes_estudios.data;

                            const tipos_estudiantes= await axios.get('/titulacion/tipos_estudiantes/');
                            this.tipos_estudiantes= tipos_estudiantes.data;
                            const redes_sociales= await axios.get('/titulacion/tipos_redes_sociales/');
                            this.redes_sociales= redes_sociales.data;






                            this.docu.id_alumno =this.datos.id_alumno;
                           this.docu.correo_electronico= this.datos.correo_electronico;
                           this.docu.curp_al = this.datos.curp;
                           this.docu.id_carrera= this.datos.id_carrera;
                           this.docu.id_semestre = this.datos.id_semestre;
                           this.id_tipo_descuento = this.datos.id_tipo_descuento;
                           this.docu.id_opcion_titulacion = this.datos.id_opcion_titulacion;
                           this.docu.nombre_jefe = this.datos.nombre_jefe;
                           this.docu.id_jefe_division = this.datos.id_personal;
                            this.docu.telefono = this.datos.telefono;



                        }else{
                            const responder = await axios.get('/ambiental/respuestas/');
                            this.responder = responder.data;
                            const carreras = await axios.get('/titulacion/careras_tesvb/');
                            this.carreras = carreras.data;
                            const planes_estudios = await axios.get('/titulacion/planes_estudio_tesvb/');
                            this.planes_estudios = planes_estudios.data;
                            const respuestas = await axios.get('/titulacion/respuestas_tesvb/');
                            this.respuestas = respuestas.data;
                            const num_semestres = await axios.get('/titulacion/numeros_semestres_tesvb/');
                            this.numeros_semestres = num_semestres.data;
                            const opciones_titulacion = await axios.get('/titulacion/opciones_titulacion_tesvb/');
                            this.opciones_titulacion = opciones_titulacion.data;
                            const estados = await axios.get('/titulacion/entidades_federativas/');
                            this.estados = estados.data;
                            const datos = await axios.get('/titulacion/datos_personales/{{$id_alumno}}');
                            this.datos= datos.data;
                            const veri_ante_2010= await axios.get('/titulacion/veri_ante_2010/{{$id_alumno}}');
                            this.veri_anterior_2010 = veri_ante_2010.data;
                            const nacionalidades = await axios.get('/titulacion/nacionalidades/');
                            this.nacionalidades= nacionalidades.data;
                            const tipos_estudiantes= await axios.get('/titulacion/tipos_estudiantes/');
                            this.tipos_estudiantes= tipos_estudiantes.data;
                            const redes_sociales= await axios.get('/titulacion/tipos_redes_sociales/');
                            this.redes_sociales= redes_sociales.data;

                            const tipos_donaciones = await axios.get('/titulacion/tipo_donaciones/'+this.datos.id_tipo_descuento);
                            this.tipos_donaciones= tipos_donaciones.data;

                                const datos_registrado = await axios.get('/titulacion/ver_datos_alumno_registrados/{{$id_alumno}}');
                                this.datos_registrados= datos_registrado.data;

                            const antecedentes_estudios = await axios.get('/titulacion/antecedentes_estudios/');
                            this.estudios_antecedentes = antecedentes_estudios.data;

                                this.docu.id_reg_dato_alum= this.datos_registrados[0].id_reg_dato_alum;
                                this.docu.correo_electronico= this.datos_registrados[0].correo_electronico;
                                this.docu.id_alumno= this.datos_registrados[0].id_alumno;
                                this.docu.fecha_emision_certificado= this.datos_registrados[0].fecha_emision_certificado;
                                this.docu.fecha_reg_tramite_titulacion= this.datos_registrados[0].fecha_reg_tramite_titulacion;
                                this.docu.fecha_pag_derechos_titulacion= this.datos_registrados[0].fecha_pag_derechos_titulacion;
                                this.docu.no_cuenta= this.datos_registrados[0].no_cuenta;
                                this.docu.id_tipo_estudiante= this.datos_registrados[0].id_tipo_estudiante;

                                this.docu.nombre_al= this.datos_registrados[0].nombre_al;
                                this.docu.apaterno= this.datos_registrados[0].apaterno;
                                this.docu.amaterno= this.datos_registrados[0].amaterno;
                                this.docu.curp_al= this.datos_registrados[0].curp_al;
                                this.docu.id_carrera= this.datos_registrados[0].id_carrera;
                                this.docu.id_semestre= this.datos_registrados[0].id_semestre;
                                this.docu.id_plan_estudio= this.datos_registrados[0].id_plan_estudio;
                                this.docu.promedio_general_tesvb= this.datos_registrados[0].promedio_general_tesvb;
                                this.docu.reprobacion_mat= this.datos_registrados[0].reprobacion_mat;
                                this.docu.fecha_ingreso_tesvb= this.datos_registrados[0].fecha_ingreso_tesvb;
                                this.docu.fecha_egreso_tesvb= this.datos_registrados[0].fecha_egreso_tesvb;
                                this.docu.num_sem_cursados= this.datos_registrados[0].num_sem_cursados;
                                this.docu.id_opcion_titulacion= this.datos_registrados[0].id_opcion_titulacion;
                                this.docu.nom_proyecto= this.datos_registrados[0].nom_proyecto;
                                this.docu.calle_domicilio= this.datos_registrados[0].calle_domicilio;
                                this.docu.numero_domicilio= this.datos_registrados[0].numero_domicilio;
                                this.docu.colonia_domicilio= this.datos_registrados[0].colonia_domicilio;
                                this.docu.municipio_domicilio= this.datos_registrados[0].municipio_domicilio;
                                this.docu.entidad_federativa= this.datos_registrados[0].entidad_federativa;
                            const municipios = await axios.get('/titulacion/municipios/'+this.docu.entidad_federativa);
                            this.municipios = municipios.data;
                                this.docu.telefono= this.datos_registrados[0].telefono;
                                this.docu.id_jefe_division= this.datos_registrados[0].id_jefe_division;
                                this.docu.nombre_jefe= this.datos_registrados[0].nombre;
                                this.docu.nom_empresa= this.datos_registrados[0].nom_empresa;
                                this.docu.id_red_social= this.datos_registrados[0].id_red_social;
                            this.docu.nombre_usuario_red= this.datos_registrados[0].nombre_usuario_red;

                                this.docu.id_tipo_donacion= this.datos_registrados[0].id_tipo_donacion;
                            this.docu.id_tipo_donaciones= this.datos_registrados[0].id_tipo_donacion;
                                this.docu.presenta_discapacidad= this.datos_registrados[0].presenta_discapacidad;
                                this.docu.discapacidad_que_presenta= this.datos_registrados[0].discapacidad_que_presenta;
                                this.docu.lengua_indigena= this.datos_registrados[0].lengua_indigena;
                                this.docu.habla_lengua_indigena= this.datos_registrados[0].habla_lengua_indigena;
                                this.docu.mencion_honorifica= this.datos_registrados[0].mencion_honorifica;
                            this.docu.id_nacionalidad= this.datos_registrados[0].id_nacionalidad;
                            this.docu.fecha_egreso_preparatoria= this.datos_registrados[0].fecha_egreso_preparatoria;
                            this.docu.fecha_ingreso_preparatoria= this.datos_registrados[0].fecha_ingreso_preparatoria;
                           // this.docu.id_tipo_estudio_antecedente= this.datos_registrados[0].id_antecedente_estudio;

                                this.docu.id_estado_enviado= this.datos_registrados[0].id_estado_enviado;
                            this.docu.comentario= this.datos_registrados[0].comentario;

                                if( this.docu.id_tipo_donacion == 1){
                                   await this.libross();
                                }
                                if( this.docu.id_tipo_donacion == 2){
                                   await this.computos();
                                }
                        }
                    } catch {
                        this.errorCarga = true;
                    } finally {
                        this.cargando = false;
                    }
                },
                async libross(){
                    const libros = await axios.get('/titulacion/ver_libros/'+this.docu.id_reg_dato_alum);
                    TesvbDataTables.actualizarVue(this, function () { this.libros = libros.data; });
                    const contar = await axios.get('/titulacion/contar_libros/'+this.docu.id_reg_dato_alum);
                    this.contar_libro = contar.data;

                },
                async computos(){
                    const computo = await axios.get('/titulacion/ver_material_computo/'+this.docu.id_reg_dato_alum);
                    TesvbDataTables.actualizarVue(this, function () { this.computo = computo.data; });
                    const contar = await axios.get('/titulacion/contar_computo/'+this.docu.id_reg_dato_alum);
                    this.contar_computo = contar.data;

                },
                async municipios_estado(event){
                    this.id_estado=event.target.value;
                    const municipios = await axios.get('/titulacion/municipios/'+this.id_estado);
                    this.municipios = municipios.data;
                },
                async guardar_datos(){

                 if(this.docu.fecha_emision_certificado !="" ){
                   this.contar_formulario++;
                 }else{
                     this.contar_formulario=0;
                     swal({
                         position: "top",
                         type: "warning",
                         title: "Ingresa fecha de emisión del certificado",
                         showConfirmButton: false,
                         timer: 3500
                     });
                 }
                 if(this.contar_formulario == 1){
                     if(this.docu.fecha_reg_tramite_titulacion !="" ){
                         this.contar_formulario++;
                     }else{
                         this.contar_formulario=0;
                         swal({
                             position: "top",
                             type: "warning",
                             title: "Ingresa fecha del registro del trámite de Titulación",
                             showConfirmButton: false,
                             timer: 3500
                         });
                     }
                 }
                    if(this.contar_formulario == 2){
                        if(this.docu.fecha_pag_derechos_titulacion !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa fecha de pago de derecho de Titulación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 3){
                        if(this.docu.no_cuenta !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa número de cuenta",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 4){
                        if(this.docu.id_tipo_estudiante !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si eres estudiante regular o de revalidación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }




                    if(this.contar_formulario == 5){
                        if(this.docu.nombre_al !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu nombre",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 6){
                        if(this.docu.apaterno !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu apellido paterno",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 7){
                        if(this.docu.amaterno !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu apellido materno",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 8){

                        if(this.docu.id_plan_estudio > 0 ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona plan de estudios",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 9){
                        if(this.docu.promedio_general_tesvb > 0 ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa promedio general del TESVB",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 10){
                        if(this.docu.reprobacion_mat > 0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si reprorbaste alguna materia",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 11){
                        if(this.docu.fecha_ingreso_tesvb != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  fecha de ingreso al TESVB ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 12){
                        if(this.docu.fecha_egreso_tesvb != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  fecha de egreso al TESVB ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 13){
                        if(this.docu.nom_proyecto != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  nombre de proyecto ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 14){
                        if(this.docu.calle_domicilio != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  el nombre de la calle de tu domicilio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 15){
                        if(this.docu.numero_domicilio != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  el numero de tu domicilio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 16){
                        if(this.docu.colonia_domicilio != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  la colonia o comunidad de tu domicilio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 17){
                        if(this.docu.entidad_federativa >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona entidad federativa",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 18){
                        if(this.docu.municipio_domicilio >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona ciudad o municipio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 19){
                        if(this.docu.nom_empresa !=""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa nombre de la empresa donde se realizó la Residencia Profesional",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 20){
                        if(this.docu.id_red_social !=""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona Red Social que utilizas habitualmente",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 21){
                        if(this.docu.nombre_usuario_red !=""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu nombre de usuario de la red social",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }

                    if(this.contar_formulario == 22){
                        if(this.docu.id_tipo_donacion >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona Tipo de donación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 23) {
                        if (this.docu.presenta_discapacidad > 0) {
                            if (this.docu.presenta_discapacidad == 1) {
                                if (this.docu.discapacidad_que_presenta != "") {
                                    this.contar_formulario++;
                                } else {
                                    this.contar_formulario=0;
                                    swal({
                                        position: "top",
                                        type: "warning",
                                        title: "Ingresa que discapacidad presentas",
                                        showConfirmButton: false,
                                        timer: 3500
                                    });
                                }

                            } else {
                                this.contar_formulario++;
                            }
                        }
                        else{
                            this.contar_formulario = 0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si Presentas alguna discapacidad ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 24) {
                        if (this.docu.lengua_indigena > 0) {
                            if (this.docu.lengua_indigena == 1) {
                                if (this.docu.habla_lengua_indigena != "") {
                                    this.contar_formulario++;
                                } else {
                                    this.contar_formulario=0;
                                    swal({
                                        position: "top",
                                        type: "warning",
                                        title: "Ingresa que la lengua indigena que hablas",
                                        showConfirmButton: false,
                                        timer: 3500
                                    });
                                }

                            } else {
                                this.contar_formulario++;
                            }
                        }
                        else{
                            this.contar_formulario = 0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si hablas alguna lengua indígena ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 25){
                        if(this.docu.id_nacionalidad >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona tu nacionalidad",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 26){
                        if(this.docu.fecha_ingreso_preparatoria !=''){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona fecha de ingreso de la preparatoria o bachillerato que estudiaste",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 27){
                        if(this.docu.fecha_egreso_preparatoria !=''){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona fecha de egreso de la preparatoria o bachillerato que estudiaste",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }

                    if(this.contar_formulario == 28){
                        this.estado_guardar_datos = true;
                        this.contar_formulario = 0;

                        try {
                            await axios.post('/titulacion/registrar_datos_alumno/', this.docu);
                            await this.Documentacion();
                            swal({
                                position: "top",
                                type: "success",
                                title: "Registro exitoso",
                                showConfirmButton: false,
                                timer: 10000
                            });
                        } catch {
                            swal({ type: "error", title: "No se pudieron guardar los datos. Intenta de nuevo." });
                        } finally {
                            this.estado_guardar_datos = false;
                        }

                    }







                },
                async modificar_datos(){

                    if(this.docu.fecha_emision_certificado !="" ){
                        this.contar_formulario++;
                    }else{
                        this.contar_formulario=0;
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Ingresa fecha de emisión del certificado",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                    if(this.contar_formulario == 1){
                        if(this.docu.fecha_reg_tramite_titulacion !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa fecha del registro del trámite de Titulación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 2){
                        if(this.docu.fecha_pag_derechos_titulacion !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa fecha de pago de derecho de Titulación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 3){
                        if(this.docu.no_cuenta !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa número de cuenta",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 4){
                        if(this.docu.id_tipo_estudiante !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si eres estudiante regular o de revalidación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }




                    if(this.contar_formulario == 5){
                        if(this.docu.nombre_al !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu nombre",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 6){
                        if(this.docu.apaterno !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu apellido paterno",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 7){
                        if(this.docu.amaterno !="" ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu apellido materno",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 8){

                        if(this.docu.id_plan_estudio > 0 ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona plan de estudios",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 9){
                        if(this.docu.promedio_general_tesvb > 0 ){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa promedio general del TESVB",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 10){
                        if(this.docu.reprobacion_mat > 0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si reprorbaste alguna materia",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 11){
                        if(this.docu.fecha_ingreso_tesvb != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  fecha de ingreso al TESVB ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 12){
                        if(this.docu.fecha_egreso_tesvb != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  fecha de egreso al TESVB ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 13){
                        if(this.docu.nom_proyecto != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  nombre de proyecto ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 14){
                        if(this.docu.calle_domicilio != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  el nombre de la calle de tu domicilio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 15){
                        if(this.docu.numero_domicilio != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  el numero de tu domicilio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 16){
                        if(this.docu.colonia_domicilio != ""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa  la colonia o comunidad de tu domicilio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 17){
                        if(this.docu.entidad_federativa >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona entidad federativa",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 18){
                        if(this.docu.municipio_domicilio >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona ciudad o municipio",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 19){
                        if(this.docu.nom_empresa !=""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa nombre de la empresa donde se realizó la Residencia Profesional",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 20){
                        if(this.docu.id_red_social !=""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona Red Social que utilizas habitualmente",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 21){
                        if(this.docu.nombre_usuario_red !=""){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Ingresa tu nombre de usuario de la red social",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }

                    if(this.contar_formulario == 22){
                        if(this.docu.id_tipo_donacion >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona Tipo de donación",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 23) {
                        if (this.docu.presenta_discapacidad > 0) {
                            if (this.docu.presenta_discapacidad == 1) {
                                if (this.docu.discapacidad_que_presenta != "") {
                                    this.contar_formulario++;
                                } else {
                                    this.contar_formulario=0;
                                    swal({
                                        position: "top",
                                        type: "warning",
                                        title: "Ingresa que discapacidad presentas",
                                        showConfirmButton: false,
                                        timer: 3500
                                    });
                                }

                            } else {
                                this.contar_formulario++;
                            }
                        }
                        else{
                            this.contar_formulario = 0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si Presentas alguna discapacidad ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 24) {
                        if (this.docu.lengua_indigena > 0) {
                            if (this.docu.lengua_indigena == 1) {
                                if (this.docu.habla_lengua_indigena != "") {
                                    this.contar_formulario++;
                                } else {
                                    this.contar_formulario=0;
                                    swal({
                                        position: "top",
                                        type: "warning",
                                        title: "Ingresa que la lengua indigena que hablas",
                                        showConfirmButton: false,
                                        timer: 3500
                                    });
                                }

                            } else {
                                this.contar_formulario++;
                            }
                        }
                        else{
                            this.contar_formulario = 0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona si hablas alguna lengua indígena ",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 25){
                        if(this.docu.id_nacionalidad >0){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona tu nacionalidad",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 26){
                        if(this.docu.fecha_ingreso_preparatoria !=''){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona fecha de ingreso de la preparatoria o bachillerato que estudiaste",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }
                    if(this.contar_formulario == 27){
                        if(this.docu.fecha_egreso_preparatoria !=''){
                            this.contar_formulario++;
                        }else{
                            this.contar_formulario=0;
                            swal({
                                position: "top",
                                type: "warning",
                                title: "Selecciona fecha de egreso de la preparatoria o bachillerato que estudiaste",
                                showConfirmButton: false,
                                timer: 3500
                            });
                        }
                    }

                    if(this.contar_formulario == 28){
                        this.estado_guardar_datos = true;
                        this.contar_formulario = 0;

                        try {
                            await axios.post('/titulacion/modificar_datos_alumno/', this.docu);
                            await this.Documentacion();
                            swal({
                                position: "top",
                                type: "success",
                                title: "Modificación exitosa",
                                showConfirmButton: false,
                                timer: 10000
                            });
                        } catch {
                            swal({ type: "error", title: "No se pudieron guardar los datos. Intenta de nuevo." });
                        } finally {
                            this.estado_guardar_datos = false;
                        }

                    }







                },
                async agregar_donacion_libro(){
                    PanelModal.abrir('modal_agregar_libro', document.activeElement);
                    this.libro.titulo="";
                    this.libro.autor="";
                    this.libro.editorial="";
                },
                async guardar_libro(){
                    if(this.libro.titulo !="" && this.libro.autor !="" && this.libro.editorial !="" ){
                        if (this.estado_guardar_libro) {
                            return;
                        }
                        this.estado_guardar_libro = true;

                        try {
                            await axios.post('/titulacion/registrar_libro/'+this.docu.id_reg_dato_alum, this.libro);
                        } catch {
                            swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                            return;
                        } finally {
                            this.estado_guardar_libro = false;
                        }
                        this.cerrarModal_agregar_libro();
                        this.libross();
                        swal({
                            position: "top",
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Hay campos vacios",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                },
                async modificar_libro(libro){
                        this.lib.id_titulo_libro=libro.id_titulo_libro;
                        this.lib.id_reg_dato_alum=libro.id_reg_dato_alum;
                        this.lib.titulo=libro.titulo;
                        this.lib.autor=libro.autor;
                        this.lib.editorial=libro.editorial;
                    PanelModal.abrir('modal_modificar_libro', document.activeElement);

                },

                async modificacion_libro(){
                    if(this.lib.titulo !="" && this.lib.autor !="" && this.lib.editorial !="" ){
                        if (this.estado_guardar_libro) {
                            return;
                        }
                        this.estado_guardar_libro = true;

                        try {
                            await axios.post('/titulacion/modificacion_libro/', this.lib);
                        } catch {
                            swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                            return;
                        } finally {
                            this.estado_guardar_libro = false;
                        }
                        this.cerrarModal_modificar_libro();
                        this.libross();
                        swal({
                            position: "top",
                            type: "success",
                            title: "Modificación exitosa",
                            showConfirmButton: false,
                            timer: 3500

                        });

                    }else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Hay campos vacios",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                },
                async enviar_datos_alumno(){
                    PanelModal.abrir('modal_enviar_datos', document.activeElement);
                      },

                async enviar_datos_alumno_mod(){
                    PanelModal.abrir('modal_enviar_datos_mod', document.activeElement);
                },
                async enviar_registro_datos(){
                    if (this.estado_guardar_envio) {
                        return;
                    }
                    this.estado_guardar_envio = true;

                    try {
                        await axios.post('/titulacion/enviar_datos_alumno/'+this.docu.id_reg_dato_alum);
                    } catch {
                        swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                        return;
                    } finally {
                        this.estado_guardar_envio = false;
                    }
                    this.cerrarModal_enviar_datos();
                    this.Documentacion();
                    swal({
                        position: "top",
                        type: "success",
                        title: "Envio exitoso",
                        showConfirmButton: false,
                        timer: 7000
                    });
                },
                async enviar_registro_datos_mod(){
                    if (this.estado_guardar_envio_mod) {
                        return;
                    }
                    this.estado_guardar_envio_mod = true;

                    try {
                        await axios.post('/titulacion/enviar_datos_alumno_mod/'+this.docu.id_reg_dato_alum);
                    } catch {
                        swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                        return;
                    } finally {
                        this.estado_guardar_envio_mod = false;
                    }
                    this.cerrarModal_enviar_datos_mod();
                    this.Documentacion();
                    swal({
                        position: "top",
                        type: "success",
                        title: "Envio exitoso",
                        showConfirmButton: false,
                        timer: 3000
                    });

                },
                async eliminar_libro(libro){
                    this.lib.id_titulo_libro=libro.id_titulo_libro;
                    this.lib.id_reg_dato_alum=libro.id_reg_dato_alum;
                    this.lib.titulo=libro.titulo;
                    this.lib.autor=libro.autor;
                    this.lib.editorial=libro.editorial;
                    PanelModal.abrir('modal_eliminar_libro', document.activeElement);
                },
                async eliminacion_libro(){
                    if (this.estado_guardar_libro) {
                        return;
                    }
                    this.estado_guardar_libro = true;

                    try {
                        await axios.post('/titulacion/eliminacion_libro/', this.lib);
                    } catch {
                        swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                        return;
                    } finally {
                        this.estado_guardar_libro = false;
                    }
                    this.cerrarModal_eliminar_libro();
                    this.libross();
                    swal({
                        position: "top",
                        type: "success",
                        title: "Eliminación exitosa",
                        showConfirmButton: false,
                        timer: 3500
                    });
                },
                async agregar_donacion_computo(){
                    PanelModal.abrir('modal_agregar_computo', document.activeElement);
                    this.comput.nombre_equipo="";
                    this.comput.descripcion="";
                    this.comput.folio_fiscal="";
                    this.comput.nombre_tienda="";
                },
                async guardar_agregar_computo(){
                    if(this.comput.nombre_equipo !="" && this.comput.descripcion !="" && this.comput.folio_fiscal !="" && this.comput.nombre_tienda !=""  ){
                        if (this.estado_guardar_computo) {
                            return;
                        }
                        this.estado_guardar_computo = true;

                        try {
                            await axios.post('/titulacion/registrar_computo/'+this.docu.id_reg_dato_alum, this.comput);
                        } catch {
                            swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                            return;
                        } finally {
                            this.estado_guardar_computo = false;
                        }
                        this.cerrarModal_agregar_computo();
                        this.computos();
                        swal({
                            position: "top",
                            type: "success",
                            title: "Registro exitoso",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Hay campos vacios",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                },
                async modificar_computo(computo){
                    PanelModal.abrir('modal_modificar_computo', document.activeElement);
                    this.comp.id_equipo_computo=computo.id_equipo_computo;
                    this.comp.nombre_equipo=computo.nombre_equipo;
                    this.comp.descripcion =computo.descripcion;
                    this.comp.folio_fiscal=computo.folio_fiscal;
                    this.comp.nombre_tienda=computo.nombre_tienda;
                },
                async guardar_modificar_computo(){
                    if(this.comp.nombre_equipo !="" && this.comp.descripcion !="" && this.comp.folio_fiscal !="" && this.comp.nombre_tienda !=""  ){
                        if (this.estado_guardar_computo) {
                            return;
                        }
                        this.estado_guardar_computo = true;

                        try {
                            await axios.post('/titulacion/modificar_computo/', this.comp);
                        } catch {
                            swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                            return;
                        } finally {
                            this.estado_guardar_computo = false;
                        }
                        this.cerrarModal_modificar_computo();
                        this.computos();
                        swal({
                            position: "top",
                            type: "success",
                            title: "Modificación exitosa",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }else{
                        swal({
                            position: "top",
                            type: "warning",
                            title: "Hay campos vacios",
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                },
                async eliminar_computo(computo){
                    this.comp.id_equipo_computo=computo.id_equipo_computo;
                    this.comp.nombre_equipo=computo.nombre_equipo;
                    this.comp.descripcion =computo.descripcion;
                    this.comp.folio_fiscal=computo.folio_fiscal;
                    this.comp.nombre_tienda=computo.nombre_tienda;
                    PanelModal.abrir('modal_eliminar_computo', document.activeElement);
                },
                async eliminacion_computo(){
                    if (this.estado_guardar_computo) {
                        return;
                    }
                    this.estado_guardar_computo = true;

                    try {
                        await axios.post('/titulacion/eliminacion_computo/', this.comp);
                    } catch {
                        swal({ type: "error", title: "No se pudo completar la acción. Intenta de nuevo." });
                        return;
                    } finally {
                        this.estado_guardar_computo = false;
                    }
                    this.cerrarModal_eliminar_computo();
                    this.computos();
                    swal({
                        position: "top",
                        type: "success",
                        title: "Eliminación exitosa",
                        showConfirmButton: false,
                        timer: 3500
                    });
                },

                async cerrarModal_agregar_libro(){
                    PanelModal.cerrar('modal_agregar_libro');
                },
                async cerrarModal_modificar_libro(){
                    PanelModal.cerrar('modal_modificar_libro');
                },
                async cerrarModal_eliminar_libro(){
                    PanelModal.cerrar('modal_eliminar_libro');
                },
                async cerrarModal_agregar_computo(){
                    PanelModal.cerrar('modal_agregar_computo');
                },
                async cerrarModal_modificar_computo(){
                    PanelModal.cerrar('modal_modificar_computo');
                },
                async cerrarModal_eliminar_computo(){
                    PanelModal.cerrar('modal_eliminar_computo');
                },
                async cerrarModal_enviar_datos() {
                    PanelModal.cerrar('modal_enviar_datos');
                },
                async cerrarModal_enviar_datos_mod(){
                    PanelModal.cerrar('modal_enviar_datos_mod');
                },



            },

            //funciones para cuando se cargue la vista
            async created(){
                //disparar la funcion
                this.Documentacion();

            },

        })
    </script>
@endpush
