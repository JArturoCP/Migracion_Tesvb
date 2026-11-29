@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:w-full" id="alumnoP" x-ignore>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:justify-center">
            <div class="tw:w-full tw:md:w-11/12 tw:px-2">
                <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:text-center" style="background: #ffffcc">Estudiantes</div>
                        <div class="tw:p-5 tw:sm:p-6">
                            <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800" id="myTab" role="tablist">
                                <li class="">
                                  <a class="active tw-pestana" id="generacion-tab" data-toggle="tab" href="#generacion" role="tab"  aria-controls="generacion" aria-selected="false">Generaciones</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active tw:pt-6" id="generacion" role="tabpanel" aria-labelledby="generacion-tab">
                                    <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800 tw:mb-4" id="pills-tab" role="tablist">
                                        <li class="" v-for="gen in generacion">
                                            <a class="tw-pestana tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:m-1" @click="borrarAlumno(gen.generacion)" :id="'pills-'+gen.generacion+'-tab'" data-toggle="pill" :href="'#pills-'+gen.generacion" role="tab" :aria-controls="'pills-'+gen.generacion" aria-selected="true">@{{ gen.generacion }}</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade" v-for="gen in generacion" :id="'pills-'+gen.generacion" role="tabpanel" :aria-labelledby="'pills-'+gen.generacion+'-tab'">
                                            <div class="border-bottom tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pb-4 tw:pl-4">
                                                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-green-700 tw:dark:text-green-400 tw:ring-1 tw:ring-green-300 tw:ring-inset tw:hover:bg-green-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="confirma(gen)"> <i class="fas fa-plus"></i> Crear grupo</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <ul class="tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800 tw:mb-4" id="grupo-tab" role="tablist">
                                                <li class="">
                                                    <a class="tw-pestana tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:m-1" @click="getAlumnosGeneracion(gen.generacion)" id="pills-generalgen-tab" data-toggle="pill" href="#generalgen" role="tab" aria-controls="'pills-generalgen" >General</a>
                                                </li>
                                                <li class="tw:inline-flex tw:gap-2" v-for="grupo in gen.grupos">
                                                    <a class="tw-pestana tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:m-1"  @click="getAlumnosGrupo(grupo.id_asigna_generacion)" :id="'pills-'+grupo.id_asigna_generacion+'-tab'" data-toggle="pill" :href="'#pills-'+grupo.id_asigna_generacion" role="tab" :aria-controls="'pills-'+grupo.id_asigna_generacion">Grupo @{{ grupo.grupo }}</a>
                                                    <a href="#"><i class="fas fa-times h4 tw:text-red-600 tw:dark:text-red-400 tw:pt-4" data-toggle="tooltip" data-placement="bottom" title="Eliminar Grupo" @click="ConfirmaBorrar(grupo)"></i></a>
                                                </li>
                                            </ul>
                                            <div class="border-bottom-1 tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" >
                                                <div class="tw:w-full tw:px-2">
                                                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pb-4 tw:pl-4">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-content" id="grupo-tabContent">
                                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                    <div class="tw:w-7/12 tw:pb-4 tw:px-2" v-if="(alumno.length>0)">
                                                        <form id="search">
                                                            <div class="tw:flex tw:w-full tw:items-stretch">
                                                                <div class="tw:flex">
                                                                    <span class="tw:inline-flex tw:h-full tw:items-center tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-gray-50 tw:dark:bg-gray-900 tw:px-3 tw:text-sm tw:text-gray-600 tw:dark:text-gray-400" id="inputGroupPrepend3"><i class="fas fa-search"></i></span>
                                                                </div>
                                                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="query" v-model="searchQuery" placeholder="Buscar">
                                                            </div>
                                                        </form>
                                                        <br>
                                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                                            <div class="tw:w-full tw:md:w-4/12 tw:px-2">
                                                                <label class="form-checkbox" v-if="clicgrupo" v-if="alumno.length>1">
                                                                    <input type="checkbox" v-model="selectAllE" @click="seleccionar_todosE">
                                                                    <i class="form-icon tw:text-brand-500"> Seleccionar todo</i>
                                                                </label>
                                                            </div>
                                                            <div class="tw:w-full tw:md:w-1/12 tw:px-2">
                                                                <button  type="button" @click="EliminaAlumnoE()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" v-if="alumno.length>0 && seleccionadosE.length>0">Eliminar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tw:w-3/12 tw:px-2" v-bind:class="[alumno.length==0? 'offset-9': 'offset-2']" v-if="clicgrupo">
                                                        <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-green-700 tw:dark:text-green-400 tw:ring-1 tw:ring-green-300 tw:ring-inset tw:hover:bg-green-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="Agregar()"> <i class="fas fa-plus"></i> Asignar estudiantes</button>
                                                    </div>
                                                </div>
                                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-if="(alumno.length>0)">
                                                    <div class="tw:w-full tw:px-2">
                                                        <div class="tableFixHead" id="LISTA">
                                                            <data-table class="tw:w-full tw-tabla tw-tabla-compacta tw:px-2" :data="alumno" :columns-to-display="gridColumns" :filter-key="searchQuery">
                                                                <template v-if="clicgrupo" slot=" " slot-scope="alu">
                                                                    <input type="checkbox" :value="alu.entry.id_alumno" v-model="seleccionadosE">
                                                                    <i class="form-icon"></i>
                                                                </template>
                                                                <template slot="Cuenta" slot-scope="alu">
                                                                    <div class="tw:font-semibold tw:pt-2">@{{alu.entry.cuenta}}</div>
                                                                </template>
                                                                <template slot="Nombre" slot-scope="alu">
                                                                    <div class="tw:pt-2">@{{ alu.entry.apaterno }} @{{ alu.entry.amaterno}} @{{ alu.entry.nombre }}</div>
                                                                </template>
                                                                <template slot="Acción" slot-scope="alu">
                                                                    <div v-if="clicgrupo"><button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" @click="ConfirmaAlumno(alu.entry)"><i class="fas fa-times" data-toggle="tooltip" data-placement="bottom" title="Eliminar"></i></button></div>
                                                                </template>
                                                               <template v-if="clicgeneracion" slot="Revalidación" slot-scope="alu">
                                                                    <a v-if="alu.entry.revalidacion==0" @click="confirmaRevalidacion(alu.entry)" class="cursorM tw:pt-2"><i class="fas fa-toggle-off h1 tw:text-gray-500 tw:dark:text-gray-400" data-toggle="tooltip" data-placement="bottom" title="Desactivado"></i></a>
                                                                    <a v-if="alu.entry.revalidacion==1" @click="quitaRevalidacion(alu.entry)" class="cursorM tw:pt-2"><i class="fas fa-toggle-on h1 tw:text-gray-500 tw:dark:text-gray-400" data-toggle="tooltip" data-placement="bottom" title="Activo"></i></a>
                                                                </template>
                                                                <template slot="nodata">
                                                                    <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:font-semibold tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700 tw:text-center">Ningún dato encontrado</div>
                                                                </template>
                                                            </data-table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:pt-4" v-if="alumno.length==0 && clicgrupo==true">
                                                <div class="border-danger tw:w-full tw:px-2">
                                                    <h5 class="tw:font-semibold tw:text-center tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700">No existen estudiantes asignados al grupo</h5>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @include('tutorias.alumno.modalCrearGrupo')
        @include('tutorias.alumno.EliminarGrupo')
        @include('tutorias.alumno.AgregarAlumnos')
        @include('tutorias.alumno.EliminarAlumno')
        @include('tutorias.alumno.ConfirmaRevalidacion')
        @include('tutorias.alumno.QuitarRevalidacion')
        </div>
    <script>
        new Vue({
            el:"#alumnoP",
            created:function(){
                this.getGeneracion();
            },
            data:{
                gene:'/tutorias/generaciones',
                alugeneracion:'/tutorias/alumnosgeneracion',
                alugrupo:'/tutorias/alumnosgrupo',
                grup:'/tutorias/creargrupo',
                buscar:'/tutorias/buscaalumnos',
                asignar:'/tutorias/asignaralumnos',
                eliminar:'/tutorias/eliminaralumno',
                eliminarU:'/tutorias/eliminaralumnouno',
                generacion:[],
                alumno:[],
                alumnosgeneracion:[],
                idgeneracion:null,
                nomg:null,
                nomgen:null,
                idasignagen:null,
                clicgrupo:false,
                clicgeneracion:false,
                idasignageneracion:null,
                nombregeneracion:null,
                seleccionados:[],
                selectAll: false,
                seleccionadosE:[],
                selectAllE: false,
                nombrealumno:null,
                idalumno:null,
                searchQuery: '',
                searchQuery1: '',
                gridColumns: [],
                columnasM:[' ','Cuenta','Nombre'],
                id_revalida:null,
            },
            methods:{
                getGeneracion:function () {
                    axios.get(this.gene).then(response=>{
                        console.log("Generaciones cargadas:", response.data);
                        this.generacion=response.data;
                    }).catch(error=>{
                        console.error("Error en getGeneracion:", error);
                    });
                },
                getAlumnosGrupo:function (grupo) {
                   this.searchQuery='';
                    this.searchQuery1='';
                    this.idasignageneracion=grupo;
                    this.clicgrupo=true;
                    this.gridColumns= [' ','Cuenta','Nombre','Acción'];
                    this.clicgeneracion=false;
                    axios.post(this.alugrupo,{generacion:grupo}).then(response=>{
                        this.alumno=response.data;
                    }).catch(error=>{ });
                },
                getAlumnosGeneracion:function(genera)
                {
                    this.searchQuery='';
                    this.searchQuery1='';
                    this.clicgrupo=false;
                    this.gridColumns= [' ','Cuenta','Nombre','Revalidación'];
                    this.clicgeneracion=true;
                    axios.post(this.alugeneracion,{generacion:genera}).then(response=>{
                        this.alumno=response.data;
                    }).catch(error=>{ });
                },
                borrarAlumno:function (nombre) {
                    this.alumno=[];
                    this.clicgrupo=false;
                    this.nombregeneracion=nombre;
                },
                confirma:function(genera)
                {
                    this.idgeneracion=genera.id_generacion;
                    this.nomgen=genera.generacion;
                    this.nomg=genera.grupos.length+1;
                    $('#CrearGrupo').modal('show');
                },
                crearGrupo:function () {
                    axios.post(this.grup,{id_generacion:this.idgeneracion,nombre:this.nomg}).then(response=>{
                        $('#CrearGrupo').modal('hide');
                        this.getGeneracion();
                    }).catch(error=>{ });
                },
                ConfirmaBorrar:function(grupo)
                {
                    this.nomg=grupo.grupo;
                    this.idasignagen=grupo.id_asigna_generacion;
                    $('#EliminarGrupo').modal('show');
                },
                borrarGrupo:function () {
                    var url = '/tutorias/alumnos/'+this.idasignagen;
                    axios.delete(url).then(response => {
                        this.getGeneracion();
                        this.alumno=[];
                        this.clicgrupo=false;
                        this.popToast("Grupo eliminado correctamente");
                    });
                },
                Agregar:function () {
                    axios.post(this.buscar,{generacion:this.nombregeneracion,id_asigna_generacion:this.idasignageneracion}).then(response=>{
                        this.alumnosgeneracion=response.data;
                        $('#Alumnos').modal('show');
                    }).catch(error=>{ });
                },
                Guardar:function()
                {
                    axios.post(this.asignar,{alumnos:this.seleccionados,id_asigna_generacion:this.idasignageneracion}).then(response=>{
                        this.BorrarSeleccionados();
                        $('#Alumnos').modal('hide');
                        this.getAlumnosGrupo(response.data);
                        this.popToast('Registro exitoso!');
                    }).catch(error=>{ });
                },
                /*aqui*/
                EliminaAlumnoE:function () {

                    axios.post(this.eliminar,{id_alumno:this.seleccionadosE,id_asigna_generacion:this.idasignageneracion}).then(response=>{
                        this.BorrarSeleccionadosE();
                        this.getAlumnosGrupo(response.data);
                        this.popToast('Eliminado correctamente');

                    }).catch(error=>{ });
                },
                seleccionar_todos: function () {
                    this.seleccionados = [];
                    if (!this.selectAll) {
                        for (let i in this.alumnosgeneracion) {
                            this.seleccionados.push(this.alumnosgeneracion[i].id_alumno);
                        }
                    }
                },
                seleccionar_todosE: function () {
                    this.seleccionadosE = [];
                    if (!this.selectAllE) {
                        for (let i in this.alumno) {
                            this.seleccionadosE.push(this.alumno[i].id_alumno);
                        }
                    }
                },
                ConfirmaAlumno:function (alumno) {

                    this.nombrealumno=alumno.apaterno+" "+alumno.amaterno+" "+alumno.nombre;
                    this.idalumno=alumno.id_asigna_alumno;
                    $('#EliminarAlumno').modal('show');
                },
                EliminaAlumno:function () {

                    axios.post(this.eliminarU,{id_asigna_alumno:this.idalumno,id_asigna_generacion:this.idasignageneracion}).then(response=>{
                        $('#EliminarAlumno').modal('hide');
                        this.getAlumnosGrupo(response.data);
                        this.popToast('Eliminado correctamente');

                    }).catch(error=>{ });
                },
                confirmaRevalidacion:function(alumno)
                {
                    this.nombrealumno=alumno.apaterno+" "+alumno.amaterno+" "+alumno.nombre;
                    this.id_revalida=alumno.id_alumno;
                    $('#confirmarevalidacion').modal('show');
                },
                revalidaSI:function(){
                    axios.post('/tutorias/revalida',{id_alumno:this.id_revalida}).then(response=>{
                        $('#confirmarevalidacion').modal('hide');
                        this.getAlumnosGeneracion(response.data);
                        this.popToast('Asignación exitosa');
                    }).catch(error=>{ });
                },
                quitaRevalidacion:function(alumno){
                    this.nombrealumno=alumno.apaterno+" "+alumno.amaterno+" "+alumno.nombre;
                    this.id_revalida=alumno.id_alumno;
                    $('#quitarevalidacion').modal('show');
                },
                revalidaNO:function(){
                    axios.post('/tutorias/revalidano',{id_alumno:this.id_revalida}).then(response=>{
                        $('#quitarevalidacion').modal('hide');
                        this.getAlumnosGeneracion(response.data);
                        this.popToast('Se ha eliminado la revalidación correctamente');
                    }).catch(error=>{ });
                },
                BorrarSeleccionados:function () {
                    this.seleccionados=[];
                    this.selectAll=false;
                },
                BorrarSeleccionadosE:function () {
                    this.seleccionadosE=[];
                    this.selectAllE=false;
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


