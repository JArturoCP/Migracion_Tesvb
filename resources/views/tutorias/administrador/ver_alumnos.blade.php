@extends('layouts.panel')
@section('title', 'Admin')
@include('partials.panel.recursos_app', ['datatables' => true])
@section('content')
<div class="tw-pantalla">

    <main class="tw:w-full tw:lg:w-full tw:px-2">
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:lg:w-5/12 tw:lg:ml-[25%] tw:px-2">
                <x-panel.encabezado titulo="Estudiantes" :migas="['Tutorías' => null]" />
            </div>
            <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="table-resposive tw-tabla tw-tabla-bordes" id="table_enviado">
                    <thead>
                    <tr>
                        <th>Numero cuenta</th>
                        <th>Nombre completo</th>
                        <th>ver</th>
                        <th>Agregar imagen</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $alumno)

                        <tr>
                            <td>{{$alumno->cuenta}}</td>
                            <td>{{$alumno->nombre}}</td>
                            <td>
                                @if($alumno->foto == 'image/jpeg')
                                    <img src="{{ asset('Fotografias/'.$alumno->cuenta.'.jpeg') }}" width="30px" height="30px" />
                                @elseif($alumno->foto == 'image/png')
                                    <img src="{{ asset('Fotografias/'.$alumno->cuenta.'.png') }}" width="30px" height="30px" />
                                @elseif($alumno->foto == 'image/jpg')
                                    <p>hola</p>
                                    <img src="{{ asset('Fotografias/'.$alumno->cuenta.'.jpg') }}" width="30px" height="30px" />
                                @endif
                            </td>
                            <td>
                                <form class="" id="form_solicitud_residencia" action="{{url("/computo/modificar_imagen/".$alumno->id_alumno)}}" role="form" method="POST" enctype="multipart/form-data" >
                                    {{ csrf_field() }}
                                    <input type="file" class="tw:h-11 tw:w-full tw:overflow-hidden tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:text-sm tw:text-gray-500 tw:dark:text-gray-400 tw:shadow-theme-xs tw:file:mr-5 tw:file:border-0 tw:file:border-r tw:file:border-solid tw:file:border-gray-200 tw:file:bg-gray-50 tw:file:py-3 tw:file:pr-3 tw:file:pl-3.5 tw:file:text-sm tw:file:text-gray-700 tw:hover:file:bg-gray-100 tw:focus:outline-hidden" accept="image/jpeg,image/png" name="foto"  id="foto" required>
                                    <button class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="submit">Enviar</button>

                                </form>
                            </td>

                        </tr>
                    @endforeach

                    </tbody>
                </table>
</div>
            </div>
        </div>

        <br>
    </main>




    <script type="text/javascript">
        $(document).ready(function() {

            $('#table_enviado').DataTable( {

            } );


        });
    </script>

    </script>
</div>
@endsection