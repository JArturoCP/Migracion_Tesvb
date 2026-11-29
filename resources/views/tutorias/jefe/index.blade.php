@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true, 'datatables' => true])
@section('content')
<div class="tw-pantalla">
    <div id="index_d" x-ignore>
        <div class="tw:w-full">
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:justify-center">
                <div class="tw:w-full tw:md:w-full tw:px-2">
                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                <div class="tw:w-full tw:md:w-6/12 tw:px-2" id="coordinador">
                                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" v-if="datos.coordinador!=null">
                                        <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4" style="background: #ffffcc">
                                            <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Coordinador Asignado</h5>
                                        </div>
                                        <div class="tw:p-5 tw:sm:p-6">
                                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw:text-center tw-tabla">
                                                <thead>
                                                <th>Nombre</th>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>@{{datos.coordinador[0].nombre}}</td>
                                                    <td><button  v-on:click="confirmC(datos.coordinador[0].id_asigna_coordinador)" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">X</button>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
</div>
                                        </div>
                                    </div>
                                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" v-if="datos.coordinador==null">
                                        <div class="tw:p-5 tw:sm:p-6 tw:text-center" style="background: #ffffcc">
                                            <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Coordinador No Asignado</h5>
                                        </div>
                                    </div>

                                </div>
                                <div class="tw:w-full tw:md:w-6/12 tw:px-2" >
                                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" v-if="datos.tutores!=null">
                                        <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4" style="background: #ffffcc"><h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90 tw:text-center">Tutores Asignados</h5></div>
                                        <div class="tw:p-5 tw:sm:p-6">
                                            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw:text-center">
                                                <thead>
                                                <th>Nombre</th>
                                                <th>Generación</th>
                                                <th>Grupo</th>
                                                </thead>
                                                <tbody id="tabla">
                                                <tr class="prof" v-for="tutor in datos.tutores">
                                                    <td >@{{tutor.nombre}}</td>
                                                    <td>@{{ tutor.generacion }}</td>
                                                    <td>@{{ tutor.grupo }}</td>
                                                    <td><button v-on:click="confirmT(tutor.id_asigna_tutor)" class="eliminar tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-white tw:dark:bg-gray-800 tw:text-red-600 tw:dark:text-red-400 tw:ring-1 tw:ring-red-300 tw:ring-inset tw:hover:bg-red-50 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">X</button></td>
                                                </tr>
                                                </tbody>
                                            </table>
</div>
                                        </div>
                                    </div>
                                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" v-if="datos.tutores==null">
                                        <div class="tw:p-5 tw:sm:p-6 tw:text-center">
                                            <h5 class="tw:text-base tw:font-medium tw:text-gray-800 tw:dark:text-white/90">Tutores no asignados</h5>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('tutorias.jefe.eliminartutor')
        @include('tutorias.jefe.eliminarcoor')
    </div>

    <script>
        new Vue({
            el:"#index_d",
            created:function(){
                this.getDatos();
            },
            data:{
                jefe:"{{url("/tutorias/jefe")}}",
                datos:[],
                id_tu:null,
                id_c:null
            },
            methods:{
                getDatos:function () {
                    axios.get(this.jefe).then(response=>{
                        TesvbDataTables.actualizarVue(this, function () { this.datos=response.data; });
                    }).catch(error=>{ });
                },
                deleteT:function () {
                    var url = '/tutorias/asignatutores/' + this.id_tu;
                    //TNotify.alert(id);
                    axios.delete(url).then(response => {
                        this.getDatos();
                    });
                },
                confirmT:function(id)
                {
                    this.id_tu=id;
                    $('#Eliminar').modal('show');
                },
                deleteC:function () {
                    var url = '/tutorias/asignacoordinador/eliminar/' + this.id_co;
                    axios.delete(url).then(response => {
                        this.getDatos();
                    });
                },
                confirmC:function (id) {
                    this.id_co=id;
                    $('#EliminarCo').modal('show');
                },

            },
        });

    </script>
</div>
@endsection


