<head>
  <style>
    #lista-opciones {
    position: absolute;
    top: 32px;
    left: 0;
    right: 0;
    background-color: white;
    border: 1px solid #ccc;
    list-style: none;
    padding: 0;
    margin: 0;
    z-index: 1;
    }
  </style>
</head>
@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-5/12 tw:ml-[25%] tw:px-2">
        <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-green-100 tw:dark:bg-green-500/15 tw:text-gray-800 tw:dark:text-white/90 tw:text-center">
            <h3>Seguiminto a los Coordinadores de Carreras</h3>
        </div>
    </div>
</div>
<div>
    <p></p>
</div>

<form action="{{ url('/tutorias/FO-40/guarda/')}}" class="" role="form" method="POST">
    {{ csrf_field() }}
    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_personal" name="id_personal" value=" {{ $id_usuario }}">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="table-responsive-lg tw-tabla tw-tabla-bordes">
                    <tr>
                        <th>PROGRAMA DE ESTUDIO</th>
                        <th>COORDINADOR</th>
                        <th>{{$per->per}}</th>
                        <th>{{$per2->per}}</th>
                        <th>OBSERVACIONES</th>
                    </tr>
                    @foreach ($cordinadores as $cordinador)                        
                        <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_asigna_coordinador" name="id_asigna_coordinador[]" value=" {{ $cordinador->id_asigna_coordinador }}">
                        <tr>
                            <td>{{$cordinador->carrera}}</td>
                            <th>{{$cordinador->nombre}}</th>
                            <th>
                            @if($con == 0)
                            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="i" name="i" value="1">
                            <select class="form-select-plaintext" name="se1[]" required>
                                <option value="">Selecciona una opción</option>
                                <option value="1">Cumplió</option>
                                <option value="2">No cumplió</option>
                                <option value="3">Avance 75%</option>
                                <option value="4">Avance 50%</option>
                                <option value="5">Avance 25%</option>
                            </select>
                            @else
                                <a>La evaluacion del seguimeinto 1 ya se ha registrado</a>
                            @endif
                            </th>    
                            <th>
                            @if($con == 1)
                            <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="i" name="i" value="2">
                                <select class="form-select-plaintext" name="se2[]" required>
                                    <option value="">Selecciona una opción</option>
                                    <option value="1">Cumplió</option>
                                    <option value="2">No cumplió</option>
                                    <option value="3">Avance 75%</option>
                                    <option value="4">Avance 50%</option>
                                    <option value="5">Avance 25%</option>
                                </select>
                            @else
                                <a>La evaluacion del seguimeinto 1 no se ha registrado</a>
                            @endif
                            </th>
                            <th>
                                <div class="tw:w-20/12 tw:px-2">
                                    <textarea  class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500" rows="1" name="com[]" id="com" placeholder="" ></textarea>
                                </div>
                            </th>
                        </tr>
                    @endforeach
                </table>
</div>
            </div>
        </div>
    </div>
    <p>

    </p>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:md:w-2/12 tw:md:ml-[75%] tw:px-2">
            <button type="submit" id="siguiente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Guardar</button>
        </div>
    </div>
</form>
</div>
@endsection