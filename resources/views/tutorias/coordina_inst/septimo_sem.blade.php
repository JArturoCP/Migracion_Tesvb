@extends('layouts.panel')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <div class="tw:w-full tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-full tw:px-2">
                <nav>
                    <div class="nav-fill tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800" id="nav-tab" role="tablist">
                        <a class="tw-pestana" href="{{ url('coordina_inst')}}">Primero</a>
                        <a class="tw-pestana" href="{{ url('segundo_sem') }}">Segundo</a>
                        <a class="tw-pestana" href="{{ url('tercer_sem') }}">Tercero</a>
                        <a class="tw-pestana" href="{{ url('cuarto_sem') }}">Cuarto </a>
                        <a class="tw-pestana" href="{{ url('quinto_sem') }}">Quinto </a>
                        <a class="tw-pestana" href="{{ url('sexto_sem') }}">Sexto </a>
                        <a class="tw-pestana" href="{{ url('septimo_sem') }}">Septimo </a>
                        <a class="tw-pestana" href="{{ url('octavo_sem') }}">Octavo </a>
                    </div>
                </nav>
                <br>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="septimo" role="tabpanel" aria-labelledby="septimo-tab">
                        <br>
                        <div class="tw:mb-4 tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                            <div class="tw:w-full tw:md:w-11/12 tw:px-2" align="center"><h5>Planeación Septimo Semestre</h5></div>
                            <a class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" data-toggle="modal" data-target="#myModal_7" style="background: #067a39">+</a>
                        </div>
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-compacta">
                            <tr>
                                <th>Descripción de la actividad</th>
                                <th>Modificar Actividad</th>
                                <th>Eliminar Actividad</th>
                            </tr>

                            @foreach ($planeacion as $plan)
                                @if($plan->id_semestre==7 && $plan->id_estado==0)
                                    <tr onmouseover="this.style.backgroundColor='#DBE7F3'" onmouseout="this.style.backgroundColor='white'">
                                        <td>{{$plan->desc_actividad}}</td>
                                        <td>
                                            <form method="post">
                                                <a class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" href="{{route('coordina_inst.edit',$plan->id_planeacion)}}" style="background: #f0f0f0">
                                                    <i class="fas fa-eye tw:text-gray-800 tw:dark:text-white/90"></i></a>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('coordina_inst.destroy', $plan->id_planeacion) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base"><i class="fas fa-times-circle"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-panel.modal id="myModal_7" tamano="md" sin-relleno aria-labelledby="exampleModalLongTitle">
                <div class="tw-modal-cuerpo tw:pt-12">
                    <form id="form-expe_7">
                        {{ csrf_field() }}
                        <div class="tw:mb-4">
                            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                                @foreach($fecha as $f)
                                    <div class="col">
                                        <label >Fecha Inicio</label>
                                        <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="fecha_inicio" name="fecha_inicio" min="{{$f->dia}}">
                                    </div>
                                    <div class="col">
                                        <label >Fecha Limite</label>
                                        <input type="date" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="fecha_fin" name="fecha_fin" min="{{$f->dia}}" max="{{$f->max}}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="tw:mb-4">
                            <label>Objetivo</label>
                            <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="3" id="desc_actividad" name="desc_actividad"></textarea>
                        </div>
                        <div class="tw:mb-4">
                            <label>Descripción de la actividad</label>
                            <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="3" id="objetivo" name="objetivo"></textarea>
                        </div>
                        <div class="tw:mb-4">
                            <label>Instrucciones</label>
                            <textarea class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="3" id="instrucciones" name="instrucciones"></textarea>
                        </div>
                        <div style="display: none">
                            <input type="number" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="id_semestre" name="id_semestre" value="7">
                            <input type="number" class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11"  id="id_estado" name="id_estado" value="0">
                        </div>
                    </form>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:justify-end tw:gap-3 tw:px-6 tw:pb-6">
                    <a class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" id="final_7" data-dismiss="modal">Agregar</a>
                </div>
            
        
    </x-panel.modal>
</div>
@endsection

<script src="{{asset('js/jquery.js')}}"></script>
<script>
    $(document).ready(function () {
        $('#final_7').click(function(){
            var con= true;
            var datos = $('#form-expe_7').serialize();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "septimo_sem",
                method: "POST",
                dataType: "json",
                data:datos,
                success:function (data) {
                    location.reload();
                },
                error:function(request,status,data)
                {
                    TNotify.alert("Hubo un error al insertar el dato, intentelo de nuevo")
                    console.log(request)
                    console.log(status)
                    console.log(data)
                }
            });
        });
    });
</script>
