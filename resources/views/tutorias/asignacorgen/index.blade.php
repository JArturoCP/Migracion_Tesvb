@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true, 'datatables' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:w-full" id="principal" x-ignore>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:justify-center">
            <div class="tw:w-full tw:md:w-10/12 tw:px-2">
                <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                    <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4">Asigna Coordinador Institucional</div>
                    <div class="tw:p-5 tw:sm:p-6" v-if="extra.check"  >
                        Ya ha sido asignado un coordinador general
                    </div>
                    <div v-else class="tw:p-5 tw:sm:p-6 tw:text-center">
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:lg:min-w-0 tw:lg:flex-1 tw:px-2">
                                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" name="query" v-model="searchQuery" placeholder="Coloque el nombre de el docente que será asignado como coordinador institucional">
                            </div>
                        </div>
                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" id="">
                            <div class="header_fijo tw:w-5/12 tw:px-2" >
                                <!--
                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                    <thead>
                                        <th>Nombre</th>
                                    </thead>
                                    <tbody>
                                        <tr class="tw:text-left" v-on:click="funclick(profesor)"  v-for="profesor in datos">
                                            <td class="border-1 tw:pl-12" ><a class="tw:text-gray-800 tw:dark:text-white/90" href="#" style="text-decoration: none">@{{profesor.nombre}}</a></td>
                                        </tr>
                                    </tbody>
                                </table>
</div>-->
                                <div class="tableFixHeadLista">
                                    <data-table class="tw-tabla tw-tabla-compacta" :data="datos" :columns-to-display="gridColumns" :filter-key="searchQuery">
                                        <template slot="Nombre" scope="alumno">
                                            <tr class="tw:text-left" v-on:click="funclick(alumno.entry)" >
                                                <td class="border-1 tw:pl-12" ><a class="tw:text-gray-800 tw:dark:text-white/90" href="#" style="text-decoration: none">@{{ alumno.entry.nombre }}</a></td>
                                            </tr>
                                        </template>
                                    </data-table>
                                </div>
                            </div>
                            <div class="tw:w-full tw:md:w-7/12 tw:px-2">
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                        <thead>
                                        <tr>
                                            <th scope="col" >Asignar coordinador institucional</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr id='val'><td>@{{name}}</td></tr>
                                        </tbody>
                                    </table>
</div>
                                </div>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                    <div class="tw:w-full tw:px-2">
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-if="bselected==true">
                                            <div class="tw:w-6/12 tw:px-2">
                                                <button id="btnAsigCoo" v-on:click="agregarCo()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:flex tw:w-full tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Aceptar</button>
                                            </div>
                                            <div class="tw:w-6/12 tw:px-2">
                                                <button type="button" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:flex tw:w-full tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-dismiss="modal" v-on:click="borrar()">Cancelar</button>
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
    </div>
    <script>
        new Vue({
            el:"#principal",
            created:function(){
                this.getCheck();
            },
            data:{
                coor:"{{url("/tutorias/asignacoordinadorgeneral")}}",
                chec:"{{url("/tutorias/check")}}",
                datos:[],
                extra:[],
                name:"",
                bselected:false,
                idname:"",
                searchQuery: '',
                gridColumns: ['Nombre'],
            },
            methods:{
                getDatos:function () {
                    axios.get(this.coor).then(response=>{
                        TesvbDataTables.actualizarVue(this, function () { this.datos=response.data; });
                    }).catch(error=>{ });
                },
                getCheck:function () {
                    axios.get(this.chec).then(response=>{
                        this.extra=response.data;
                        this.getDatos();
                    }).catch(error=>{ });
                },
                funclick:function (datos) {
                    this.name= datos.nombre;
                    this.idname= datos.id_personal;
                    this.bselected=true;
                },
                borrar:function () {
                    this.name="";
                    this.idname="";
                    this.bselected=false;
                },
                agregarCo:function () {
                    axios.post(this.coor,{id_personal:this.idname}).then(response=>{
                        this.getCheck();
                    });
                }
            },
        });
    </script>
</div>
@endsection

