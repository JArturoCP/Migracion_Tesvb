@extends('layouts.panel')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <div class="tw:w-full tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
        <br>

        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

            <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla" id="Table">
                <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">No cuenta</th>
                    <th scope="col">Expediente</th>
                </tr>
                </thead>
                <tbody>
                @foreach($alumnos as $alumno)
                    @if($alumno->exp_generales->count()>0)
                    <tr onmouseover="this.style.backgroundColor='#DBE7F3'" onmouseout="this.style.backgroundColor='white'">
                        <td>{{$alumno->exp_generales[0]->nombre}}</td>
                        <td>{{$alumno->exp_generales[0]->no_cuenta}}</td>
                        <td>
                            <a class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:gap-2 tw:px-5 tw:py-3.5 tw:text-base" href="{{url("pdf_expediente/".$alumno->id_asigna_expediente)}}" target="_blank" style="background: #f0f0f0;">
                                <i class="fas fa-print tw:text-gray-800 tw:dark:text-white/90"></i></a>
                        </td>
                    </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
</div>

        </div>
        </div>
    </div>
</div>
@endsection