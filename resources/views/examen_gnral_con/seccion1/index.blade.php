@extends('layouts.panel')
@section('title', 'Instrucciones del examen')

@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

<x-panel.encabezado titulo="Instrucciones generales" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]" />
<p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Examen de conocimientos generales, modalidad en línea con aplicación en la institución. Lee las indicaciones antes de iniciar.</p>

<x-panel.tarjeta titulo="Indicaciones" subtitulo="Lee cuidadosamente las siguientes indicaciones antes de iniciar el examen." class="tw:max-w-3xl">
    <ol class="tw:space-y-3">
        @foreach ([
            'Permanece en tu lugar durante toda la aplicación del examen.',
            'No se permite el uso de teléfonos celulares, audífonos, libros, cuadernos o apuntes.',
            'Sigue en todo momento las instrucciones del personal aplicador.',
            'Mantén una conducta respetuosa y en silencio.',
            'No abandones el área de aplicación sin autorización.',
            'Cualquier intento de copia o uso de dispositivos no permitidos será motivo de cancelación inmediata del examen.',
        ] as $indicacion)
        <li class="tw:flex tw:gap-3 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300">
            <span class="tw:flex tw:size-6 tw:shrink-0 tw:items-center tw:justify-center tw:rounded-full tw:bg-brand-50 tw:text-xs tw:font-semibold tw:text-brand-500 tw:dark:bg-brand-500/15 tw:dark:text-brand-400">{{ $loop->iteration }}</span>
            <span class="tw:pt-0.5">{{ $indicacion }}</span>
        </li>
        @endforeach
    </ol>

    <x-panel.alerta tipo="advertencia" class="tw:mt-6">
        Al continuar, aceptas cumplir con estas disposiciones.
    </x-panel.alerta>

    <div class="tw:mt-6 tw:flex tw:flex-wrap tw:justify-end tw:gap-3">
        <x-panel.boton variante="secundario" href="{{ route('examen_conocimientos') }}">Regresar</x-panel.boton>
        <x-panel.boton href="{{ route('examen_general.seccion.pregunta', ['id_seccion' => $id_seccion]) }}"><i class="fa fa-play"></i> Iniciar examen</x-panel.boton>
    </div>
</x-panel.tarjeta>

</div>
@endsection
