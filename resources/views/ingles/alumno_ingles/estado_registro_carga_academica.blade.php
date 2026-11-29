@extends('layouts.panel')
@section('title', 'Revisión de Carga academica ingles')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
    @include('ingles.alumno_ingles.estilos')
    <main class="ingles-estudiante ingles-inicio">
        <h1 class="ingles-titulo">Carga académica de inglés</h1>

        <div class="ingles-tarjeta">
            <form id="form_carga" class="" action="{{url("/ingles_horarios/guardar_iniciar_carga_academica/")}}" role="form" method="POST" >

                {{ csrf_field() }}
                <input type="hidden" id="id_periodo" name="id_periodo" value="{{ $periodo_ingles }}">
                <input type="hidden" id="id_alumno" name="id_alumno" value="{{ $alumno }}">
                </form>
            <p>Da clic para iniciar con el registro de carga académica.</p>
            <div class="ingles-acciones">
                <button class="iniciar_registro ingles-boton tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Iniciar registro de carga académica</button>
            </div>
        </div>
    </main>
    <script type="text/javascript">
        $(document).ready( function() {
            $(".iniciar_registro").click(function (){
               // TNotify.alert('hola');
                $("#iniciar_registro").attr("disabled", true);
                $("#form_carga").submit();

            });
        });
    </script>
</div>
@endsection
