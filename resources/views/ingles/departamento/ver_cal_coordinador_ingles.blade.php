@extends('layouts.panel')
@section('title', 'Calificaciones de Ingles')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
<diV class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <x-panel.encabezado titulo="Calificaciones del Periodo {{$periodo->periodo_ingles}}" :migas="['Inglés' => null]" />
                </div>
      </div>

      <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
          <ul class="nav-stacked tw-pestanas tw:mb-6 tw:flex tw:flex-wrap tw:gap-2 tw:border-b tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]" style="border: 2px solid black; border-radius: 7px">
            @foreach($carreras as $carrera)
            <li><a data-toggle="pill" href="#" onclick="window.location='{{ url('/ingles/departamento/mostrar_calificacion_ingles_coordinador/'.$carrera->id_carrera ) }}'"  style="border-bottom: 2px solid black">   {{$carrera->nombre}}</a></li>
            @endforeach
          </ul>
        </div>    
      </div> 
      <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <p>
          <br>
          <br>
        </p>
      </div>
</diV>
</div>
@endsection
