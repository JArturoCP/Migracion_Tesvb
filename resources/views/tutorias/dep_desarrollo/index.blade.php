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
                        <a href="{{url('/tutorias/planeaciondesarrollo')}}" class="h6 tw:font-semibold tw:pb-1">GENERACIONES</a>
                    </div>
                </div>
                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-full tw:px-2">
                        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                                <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4">
                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4"><div class="tw:w-full tw:text-center tw:px-2">PLANEACIÓN @{{ gen }}</div></div>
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
                                                    <template slot="Revisar" scope="alumno">
                                                        <div class="tw:text-center" v-if="alumno.entry.id_estado==1">
                                                            <a>Actividad Aprobada</a>
                                                        </div>
                                                        <div class="tw:text-center" v-else-if="alumno.entry.id_estado==2" class="tw:text-center">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-brand-500 tw:ring-1 tw:ring-brand-300 tw:ring-inset tw:hover:bg-brand-50 tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="des_ver(alumno.entry)" data-toggle="tooltip" data-placement="bottom" title="Revisar Actividad"><i class="far fa-edit"></i>
                                                            </button>
                                                        </div>
                                                        <div class="tw:text-center" v-else-if="alumno.entry.id_estado==3">
                                                            <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-800 tw:dark:text-white/90 tw:ring-1 tw:ring-gray-400 tw:ring-inset tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:m-1 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm"
                                                                    @click="ver_corr(alumno.entry)" data-toggle="tooltip"
                                                                    data-placement="bottom"
                                                                    title="Actividad con Cambios"><i class="far fa-edit"></i>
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
            @include('tutorias.dep_desarrollo.modalveractividades')
            @include('tutorias.dep_desarrollo.modalsugerencia')
            @include('tutorias.dep_desarrollo.modalvercorrecion')
            @include('tutorias.dep_desarrollo.modalsugerencia2')
        </div>
    </div>
    <script type="text/javascript">
        Vue.use(DataTable);
        new Vue({
            el: "#ind",
            created: function () {
                this.menugrupos = true;
                this.getTut();
            },
            data: {
                gridColumns: ['Fecha Inicio', 'Fecha Fin', 'Nombre Actividad', 'Revisar'],
                rut: "/tutorias/actividades",
                ver_des:'/tutorias/desver',
                apruebades:'/tutorias/apruebadesarrollo',
                sendsug:'/tutorias/enviasug',
                sendsug2:'/tutorias/enviasug2',
                vercorr:'/tutorias/vercorrecion',
                apcorr:'/tutorias/apc',
                generacion: "/tutorias/generacion",
                datos: [],
                grupos: [],
                actividad: {
                    des: {
                        id_plan_actividad: "",
                        desc_actividad: "",
                        objetivo_actividad: "",
                        fi_acti: "",
                        ff_acti: "",
                    },
                },
                act:{
                    coor_c:{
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
                des_ver: function (alumno) {
                    axios.post(this.ver_des, {id: alumno.id_plan_actividad}).then(response => {
                        this.actividad.des.id_plan_actividad = response.data.des[0].id_plan_actividad;
                        this.actividad.des.desc_actividad = response.data.des[0].desc_actividad;
                        this.actividad.des.objetivo_actividad = response.data.des[0].objetivo_actividad;
                        this.actividad.des.fi_actividad = response.data.des[0].fi_actividad;
                        this.actividad.des.ff_actividad = response.data.des[0].ff_actividad;
                        $("#modalveractividades").modal("show");
                    });
                },
                aprobaract: function (alumno) {
                    axios.post(this.apruebades,  { id_plan_actividad: this.actividad.des.id_plan_actividad })
                        .then(response => {
                            $("#modalveractividades").modal("hide");
                            this.popToast('Actividad Aprobada');
                            this.getAlumnos();
                        });
                },
                sugdes: function(){
                    $("#modalveractividades").modal("hide");
                    $("#modalsugerencia").modal("show");
                },
                envsuge: function(){
                    axios.post(this.sendsug,  { id_plan_actividad: this.actividad.des.id_plan_actividad,
                        comentario: this.comentario })
                        .then(response => {
                            this.comentario="";
                            $("#modalsugerencia").modal("hide");
                            this.popToast('Sugerencias Enviadas');
                            this.getAlumnos();
                        });
                },
                ver_corr: function(alumno){
                    axios.post(this.vercorr, {id: alumno.id_plan_actividad}).then(response => {
                        this.act.coor_c.id_plan_actividad = response.data.coor_c[0].id_plan_actividad;
                        this.act.coor_c.desc_actividad = response.data.coor_c[0].desc_actividad;
                        this.act.coor_c.objetivo_actividad = response.data.coor_c[0].objetivo_actividad;
                        this.act.coor_c.fi_actividad = response.data.coor_c[0].fi_actividad;
                        this.act.coor_c.ff_actividad = response.data.coor_c[0].ff_actividad;
                        this.act.coor_c.comentario = response.data.coor_c[0].comentario;
                        $("#modalvercorrecion").modal("show");
                    });
                },
                apruebac: function(){
                    axios.post(this.apcorr,  { id_plan_actividad: this.act.coor_c.id_plan_actividad })
                        .then(response => {
                            $("#modalvercorrecion").modal("hide");
                            this.popToast('Actividad Aprobada');
                            this.getAlumnos();
                        });
                },
                sugdes2: function(){
                    $("#modalvercorrecion").modal("hide");
                    $("#modalsugerencia2").modal("show");
                },
                envsuge2: function(){
                    axios.post(this.sendsug2,  { id_plan_actividad: this.act.coor_c.id_plan_actividad,
                        comentario: this.comentario })
                        .then(response => {
                            $("#modalsugerencia2").modal("hide");
                            this.comentario="";
                            this.popToast('Sugerencias Enviadas');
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