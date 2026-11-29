@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true, 'datatables' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:w-full tw:mt-6" id="principaltutor" x-ignore>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:justify-center">
            <div class="tw:w-full tw:ml-[8.3333%] tw:lg:w-10/12 tw:px-2">
                <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:shadow-theme-xs tw:border-0">
                    <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4 tw:text-center" style="background: #ffffcc">
                        <h5 class="fw-bold tw:mb-0">Asignación de Tutores</h5>
                    </div>

                    <div class="tw:p-5 tw:sm:p-6">
                    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                        <div id="" class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:md:w-4/12 tw:px-2">
                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="header_fijo tw-tabla tw-tabla-bordes">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="tw:text-center">Nombre</th>
                                    </tr>
                                    </thead>
                                    <tbody >
                                    <tr v-for="profesor in datos.profesores" @click="profesores(profesor)" v-bind:data-id='profesor.id_personal' v-bind:data-name="profesor.nombre" >
                                        <td><a class="tw:text-gray-800 tw:dark:text-white/90 tw:text-center" href="#" style="text-decoration: none">@{{profesor.nombre}}</a></td>
                                    </tr>
                                    </tbody>
                                </table>
</div>
                            </div>
                            <div class="tw:w-full tw:md:w-6/12 tw:px-2">
                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="tw:text-center">Tutor</th>
                                        <th scope="col" class="tw:text-center">Generación</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th id=''  class="tw:text-center">@{{ nameP }}</th>
                                        <th id='' class="tw:text-center">@{{ generaciong }}</th>
                                    </tr>
                                    </tbody>
                                </table>
</div>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4"></div>
                                <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4" v-if="conP==true && conG==true">
                                    <div class="tw:w-full tw:px-2">
                                        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                            <div class="tw:w-6/12 tw:px-2">
                                                <button  @click="guardar()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:flex tw:w-full tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Asignar</button>
                                            </div>
                                            <div class="tw:w-6/12 tw:px-2">
                                                <button  @click="borrar()" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-gray-700 tw:dark:text-gray-300 tw:ring-1 tw:ring-gray-300 tw:dark:ring-gray-700 tw:ring-inset tw:shadow-theme-xs tw:hover:bg-gray-50 tw:dark:hover:bg-white/[0.03] tw:flex tw:w-full tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Cancelar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="header_fijo tw:w-full tw:md:w-2/12 tw:px-2">
                                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                                    <thead>
                                    <tr>
                                        <th scope="col">Generación</th>
                                    </tr>
                                    </thead>
                                    <tbody id="datos-tabla">
                                    <tr v-for="grupo in datos.grupos" class="gen" v-bind:id="grupo.id_asigna_generacion"  v-on:click.prevent="generaciones(grupo)" >
                                        <td> <a class="tw:text-gray-800 tw:dark:text-white/90" href="#" style="text-decoration: none">@{{grupo.generacion}} grupo: @{{grupo.grupo}}</a></td>
                                        {{--<td> <a class="tw:text-gray-800 tw:dark:text-white/90" href="#" style="text-decoration: none">@{{grupo.generacion}} grupo: @{{grupo.grupo}}</a></td>--}}
                                    </tr>
                                    <tr v-if="datos.grupos==null"><td>Se han asignado todas las generaciones</td></tr>

                                    </tbody>
                                </table>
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
            el:"#principaltutor",
            created:function(){
                this.getDatos();
            },
            data:{
                tut:"{{url("/tutorias/asignatutores")}}",
                selected:null,
                datos:[],
                grup:null,
                gen:null,
                idgene:null,
                conG:false,
                conP:false,
                nameP:"",
                idP:"",
                generaciong:"",
            },
            methods:{
                getDatos:function () {
                    axios.get(this.tut).then(response=>{
                        TesvbDataTables.actualizarVue(this, function () { this.datos=response.data; });
                    }).catch(error=>{ });
                },
                abrir:function () {
                    $('#add').modal('show');
                },
                borrar:function () {
                    this.conP=false;
                    this.conG=false;
                    this.nameP="";
                    this.generaciong="";
                },
                generaciones:function (genera) {
                    this.grup=genera.grupo;
                    this.gen=genera.generacion;
                    this.idgene=genera.id_asigna_generacion;
                    this.generaciong=this.gen+" grupo: "+this.grup;
                    this.conG=true;
                },
                profesores:function (profesor) {
                    this.nameP=profesor.nombre;
                    this.idP=profesor.id_personal;
                    this.conP=true;
                },
                guardar:function () {
                    axios.post(this.tut,{id_personal:this.idP,id_asigna_generacion:this.idgene}).then(response=>{
                        this.borrar();
                        this.getDatos();
                        this.popToast();
                    });
                },
                popToast() {
                    const h = this.$createElement;
                    const vNodesMsg = h(
                        'p',
                        { class: ['text-center', 'mb-0'] },
                        [
                            h('b-spinner', { props: { type: 'grow', small: true } }),
                            h('strong', {}, '     Asignado correctamente   '),
                            h('b-spinner', { props: { type: 'grow', small: true } })
                        ]
                    );
                    this.$bvToast.toast([vNodesMsg], {
                        solid: true,
                        variant: 'success',
                        toaster:'b-toaster-top-full',
                        noCloseButton: true,
                        noHoverPause:false,
                        autoHideDelay:'3000',

                    });
                },

            },
        });
    </script>
</div>
@endsection


