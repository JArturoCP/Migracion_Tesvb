@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-5/12 tw:ml-[25%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-green-100 tw:dark:bg-green-500/15 tw:text-gray-800 tw:dark:text-white/90 tw:text-center">
                <h3 >Seguimiento al Tutor</h3>
            </div>
        </div>
    </div>
    <div>
        <p></p>
    </div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <th>Nombre del Tutor(a):</th>
                        <th>Carrera</th>
                        <th>Grupo</th>
                    </thead>
                    <tbody>
                        <td> {{ $datos1->nombre_tutor }} </td>
                        <td> {{ $datos1->carrera }} </td>
                        <td> {{ $datos1->grupo }} </td>
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <th>Cuenta con experiencia como tutor(a):</th>
                        <th>Años como tutor(a):</th>
                    </thead>
                    <tbody>
                        <td>Respuesta: {{$res->experiencia}} </td>
                        <td>{{$res->anos_tutor}}</td>
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <th>Entrego la Planeación:</th>
                        <th>Comentario: </th>
                    </thead>
                    <tbody>
                        <td>Entrego la Planeación: {{$res->planeacion}}</td>
                        <td>
                            <p>{{$res->com_planeacion}}</p>
                        </td>
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <th>Fecha establecida</th>
                        <th>Fecha real</th>
                    </thead>
                    <tbody>
                        <td> 
                           <p>{{$res->fecha_establecida}}</p> 
                        </td>
                        <td>  
                            <p>{{$res->fecha_final}}</p> 
                        </td>
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </div>
</div>
<p><center> La ponderación para el juicio de valor es: Excelente= 5, Muy buena = 4, Buena = 3, Regular = 2, Mala = 1 </center></p>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <th>Pregunta</th>
                        <th>Respuesta</th>
                    </thead>
                    <tbody>
                        <td><label>1. El tutor explica la forma de trabajar en el l el programa de tutorías.</label></td>
                        <td><p>{{$res->pregunta1}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>2. El tutor conoce la Normativa del Tecnológico.</label></td>
                        <td><p>{{$res->pregunta2}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>3. Asiste a las reuniones de tutorías y apoya en las actividades del programa.</label></td>
                        <td><p>{{$res->pregunta3}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>4. Participa con su grupo en las actividades de tutorías solicitadas.</label></td>
                        <td><p>{{$res->pregunta4}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>5. Colabora en asesorías y actividades Complementarias.</label></td>
                        <td><p>{{$res->pregunta5}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>6.Propicia un ambiente de confianza con el tutorado.</label></td>
                        <td><p>{{$res->pregunta6}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>7. Propicia el interés por las tutorías.</label></td>
                        <td><p>{{$res->pregunta7}}</p></td>
                    </tbody>
                    <tbody>
                        <td><label>8.Entrega en tiempo y forma la información solicitada de su grupo tutorado.</label></td>
                        <td><p>{{$res->pregunta8}}</p></td>
                    </tbody>
                    <tbody>
                    <td><label>9. Entrega en tiempo y forma los informes de tutorías.</label></td>
                    <td><p>{{$res->pregunta9}}</p></td>
                    <tbody>
                    <td><label>10. Resuelve dudas.</label></td>
                    <td><p>{{$res->pregunta10}}</p></td>
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
        <div class="tw:mb-4">
            <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                    <thead>
                        <th><p>Observaciones:</p></th>
                    </thead>
                    <tbody>
                        <td> {{ $res->comentario }} </td>
                    </tbody>
                </table>
</div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection