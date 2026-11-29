@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:w-full" id="ind" x-ignore>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-show="menugrupos==true">
            <div class="tw:w-full tw:px-2">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" >
                    <div class="tw:w-2/12 tw:pt-2 tw:px-2" v-for="grupo in grupos">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:p-5 tw:sm:p-6 tw:text-center">
                                <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Generación @{{ grupo.generacion }}</h5>
                                <a href="#" @click="getlista(grupo)" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Ver</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-show="menu==true">
            <div class="tw:w-full tw:px-2">
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:pb-4 tw:px-2">
                        <i class="fas fa-chevron-right h5"></i>
                        <a href="{{url('/tutorias/planeacioncoorgen')}}" class="h6 tw:font-semibold tw:pb-1">GENERACIONES</a>
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:px-2">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-11/12 tw:text-center tw:px-2">PLANEACIÓN @{{ gen }}</div>
                                        <div class="tw:w-1/12 tw:text-center tw:px-2">
                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-green-700 tw:dark:text-green-400 tw:ring-1 tw:ring-green-300 tw:ring-inset tw:hover:bg-green-50 tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                    @click="agr()" data-toggle="tooltip" data-placement="bottom" title="Agregar Actividad">+
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="tw:p-5 tw:sm:p-6" v-if="(lista==true && datos.length>0)">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                        <div class="tw:w-full tw:px-2">
                                            <div class="tableFixHeadLista">
                                                <data-table class="tw:w-full tw-tabla-compacta tw:px-2" :data="datos" :columns-to-display="gridColumns">
                                                    <template slot="Fecha Inicio" scope="alumno">
                                                        <div class="tw:text-center tw:pt-2">@{{ alumno.entry.fi_acti}}</div>
                                                    </template>
                                                    <template slot="Fecha Fin" scope="alumno">
                                                        <div class="tw:text-center tw:pt-2">@{{ alumno.entry.ff_acti}}</div>
                                                    </template>
                                                    <template slot="Nombre Actividad" scope="alumno">
                                                        <div class="tw:text-center tw:pt-2">@{{ alumno.entry.desc_actividad}}</div>
                                                    </template>
                                                    <template slot="Acciones" scope="alumno">
                                                        <div class="tw:text-center" v-if="alumno.entry.id_estado==1">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="veraprobado(alumno.entry)" data-toggle="tooltip" data-placement="bottom" title="Ver Actividad"><i class="far fa-eye"></i>
                                                            </button>
                                                        </div>
                                                        <div class="tw:text-center" v-else-if="alumno.entry.id_estado==2">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="veractualizar(alumno.entry)" data-toggle="tooltip" data-placement="bottom"
                                                                    title="Editar Actividad"><i class="far fa-edit"></i>
                                                            </button>
                                                        </div>
                                                        <div class="tw:text-center" v-else-if="alumno.entry.id_estado==3">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-800 tw:dark:text-white/90 tw:ring-1 tw:ring-gray-400 tw:ring-inset tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="versugdes(alumno.entry)" data-toggle="tooltip" data-placement="bottom"
                                                                    title="Actividad con Cambios"><i class="far fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </template>
                                                    <template slot="Mensaje" scope="alumno">
                                                        <div class="tw:text-center" v-if="alumno.entry.id_estado==1">
                                                            <a>Actividad Aprobada</a>
                                                        </div>
                                                        <div class="tw:text-center" v-else-if="alumno.entry.id_estado==2">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="vereliminar(alumno.entry)" data-toggle="tooltip"
                                                                    data-placement="bottom" title="Eliminar Actividad">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                        <div class="tw:text-center" v-else-if="alumno.entry.id_estado==3">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="vereliminar(alumno.entry)" data-toggle="tooltip"
                                                                    data-placement="bottom" title="Eliminar Actividad">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </template>
                                                    <template slot="nodata">
                                                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:font-semibold tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:text-center">Ningún dato encontrado</div>
                                                    </template>
                                                </data-table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tw:p-5 tw:sm:p-6" v-if="datos.length==0">
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:border-sky-200 tw:bg-sky-50 tw:dark:bg-sky-500/10 tw:text-sky-800 tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:text-center tw:px-2">
                                        <h5 class="tw:font-semibold">No se han asignado actividades</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('tutorias.coordina_inst.modalagregar')
        @include('tutorias.coordina_inst.modalveraprobados')
        @include('tutorias.coordina_inst.modaleliminar')
        @include('tutorias.coordina_inst.modalveractualiza')
        @include('tutorias.coordina_inst.modaldesarrollosug')
    </div>

    <script type="text/javascript">
        Vue.use(DataTable);
        new Vue({
            el: "#ind",
            created: function () {
                this.getTut();
            },
            data: {
                gridColumns: ['Fecha Inicio', 'Fecha Fin', 'Nombre Actividad', 'Acciones', 'Mensaje'],
                rut: "/tutorias/actividadescoor",
                send:"/tutorias/enviaplan",
                ver_ap : '/tutorias/modalver',
                ver_elim:'/tutorias/modalelim',
                aceptaelimina:'/tutorias/aceptborrar',
                ver_actpl:'/tutorias/modalveract',
                enviactualiza:'/tutorias/enviact',
                ver_sugdes:'/tutorias/sugerenciades',
                //enviades:'tutorias/envdes',
                generacion: "/tutorias/generacion",
                datos: [],
                grupos: [],
                menugrupos: true,
                act: {
                    va: {
                        id_plan_actividad: "",
                        desc_actividad: "",
                        objetivo_actividad: "",
                        fi_acti: "",
                        ff_acti: "",
                    },
                },
                elimina:{
                    ac: {
                        id_plan_actividad: "",
                        id_asigna_planeacion_tutor:"",
                    },
                },
                actplan: {
                    p: {
                        id_plan_actividad: "",
                        desc_actividad: "",
                        objetivo_actividad: "",
                        fi_acti: "",
                        ff_acti: "",
                    },
                },
                sug:{
                    corr:{
                        id_plan_actividad: "",
                        desc_actividad: "",
                        objetivo_actividad: "",
                        fi_acti: "",
                        ff_acti: "",
                        comentario:"",
                    },
                },
            },
            methods: {
                getTut: function () {
                    axios.get(this.generacion).then(response => {
                        this.grupos = response.data;
                    }).catch(error => {
                    });
                },
                getlista: function (grupo) {
                    this.idgenera = grupo.id_generacion;
                    this.id_generacion = grupo.id_generacion;
                    this.gen = " GENERACIÓN " + grupo.generacion;
                    this.getAlumnos();
                },
                getAlumnos: function () {
                    axios.post(this.rut, {
                        id_generacion: this.idgenera,
                    }).then(response => {
                        this.menugrupos = false;
                        this.menu = true;
                        this.lista = true;
                        this.datos = response.data;
                    }).catch(error => {
                    });
                },
                agr:function (){
                    $("#modalagregar").modal("show");
                },
                enviar:function (){
                    axios.post(this.send,  {
                        desc_actividad: this.desc_actividad,
                        objetivo_actividad:this.objetivo_actividad,
                        fi_actividad :this.fi_actividad,
                        ff_actividad :this.ff_actividad,
                        id_generacion: this.id_generacion,
                    })
                        .then(response => {
                            $("#modalagregar").modal("hide");
                            this.fi_actividad="";
                            this.ff_actividad="";
                            this.desc_actividad="";
                            this.objetivo_actividad="";
                            this.popToast('Actividad Agregada');
                            this.getAlumnos();
                        });
                },
                veraprobado: function (alumno) {
                    axios.post(this.ver_ap, {id: alumno.id_plan_actividad}).then(response => {
                        this.act.va.desc_actividad = response.data.va[0].desc_actividad;
                        this.act.va.objetivo_actividad = response.data.va[0].objetivo_actividad;
                        this.act.va.fi_actividad = response.data.va[0].fi_actividad;
                        this.act.va.ff_actividad = response.data.va[0].ff_actividad;
                        $("#modalveraprobados").modal("show");
                    });
                },
                vereliminar: function(alumno){
                    axios.post(this.ver_elim, {id: alumno.id_plan_actividad}).then(response => {
                        this.elimina.ac.id_plan_actividad = response.data.ac[0].id_plan_actividad;
                        $('#modaleliminar').modal('show');
                    });
                },
                eliminactividad: function(){
                    axios.post(this.aceptaelimina,  {
                        id_plan_actividad: this.elimina.ac.id_plan_actividad,
                    })
                        .then(response => {
                            $('#modaleliminar').modal('hide');
                            this.popToast('Actividad Eliminada');
                            this.getAlumnos();
                        });
                },
                veractualizar: function(alumno){
                    axios.post(this.ver_actpl, {id: alumno.id_plan_actividad}).then(response => {
                        this.actplan.p.id_plan_actividad = response.data.p[0].id_plan_actividad;
                        this.actplan.p.desc_actividad = response.data.p[0].desc_actividad;
                        this.actplan.p.objetivo_actividad = response.data.p[0].objetivo_actividad;
                        this.actplan.p.fi_actividad = response.data.p[0].fi_actividad;
                        this.actplan.p.ff_actividad = response.data.p[0].ff_actividad;
                        $('#modalveractualiza').modal('show');
                    });
                },
                actualizarplan: function(){
                    axios.post(this.enviactualiza,  {
                        id_plan_actividad: this.actplan.p.id_plan_actividad,
                        fi_actividad: this.actplan.p.fi_actividad,
                        ff_actividad:this.actplan.p.ff_actividad,
                        desc_actividad:this.actplan.p.desc_actividad,
                        objetivo_actividad:this.actplan.p.objetivo_actividad,
                    })
                        .then(response => {
                            $("#modalveractualiza").modal("hide");
                            this.popToast('Datos Actualizados');
                            this.getAlumnos();
                        });
                },
                versugdes: function(alumno){
                    axios.post(this.ver_sugdes, {id: alumno.id_plan_actividad}).then(response => {
                        this.sug.corr.id_plan_actividad = response.data.corr[0].id_plan_actividad;
                        this.sug.corr.desc_actividad = response.data.corr[0].desc_actividad;
                        this.sug.corr.objetivo_actividad = response.data.corr[0].objetivo_actividad;
                        this.sug.corr.fi_actividad = response.data.corr[0].fi_actividad;
                        this.sug.corr.ff_actividad = response.data.corr[0].ff_actividad;
                        this.sug.corr.comentario = response.data.corr[0].comentario;
                        $('#modaldesarrollosug').modal('show');
                    });
                },
                correcion: function(){
                    axios.post(this.enviactualiza,  {
                        id_plan_actividad: this.sug.corr.id_plan_actividad,
                        fi_actividad: this.sug.corr.fi_actividad,
                        ff_actividad:this.sug.corr.ff_actividad,
                        desc_actividad:this.sug.corr.desc_actividad,
                        objetivo_actividad:this.sug.corr.objetivo_actividad,
                    })
                        .then(response => {
                            $("#modaldesarrollosug").modal("hide");
                            this.popToast('Correciones Enviadas');
                            this.getAlumnos();
                        });
                },
                popToast(Mensaje) {
                    const h = this.$createElement;
                    const vNodesMsg = h(
                        'p',
                        { class: ['text-center', 'mb-0'] },
                        [
                            h('b-spinner', { props: { type: 'grow', small: true } }),
                            h('strong', {}, Mensaje),
                            h('b-spinner', { props: { type: 'grow', small: true } })
                        ]
                    );
                    this.$bvToast.toast([vNodesMsg], {
                        solid: true,
                        variant: 'success',
                        toaster:'b-toaster-top-full',
                        noCloseButton: true,
                        noHoverPause:false,
                        autoHideDelay:'2000',
                    });
                },
            },
        });
    </script>
</div>
@endsection
