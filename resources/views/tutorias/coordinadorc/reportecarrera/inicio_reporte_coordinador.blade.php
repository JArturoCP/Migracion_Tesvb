@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                    <div class="tw:w-3/12 tw:ml-[25%] tw:px-2">
                        <h3>Reporte semestral</h3>
                    </div>
</div>
@foreach($carrera as $carrera)
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">

                    <div class="tw:w-6/12 tw:ml-[25%] tw:px-2">
                    <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                        <div class="tw:p-5 tw:sm:p-6">
                            <h6>{{ $carrera->nombre }}</h6>
                            <p style="text-alingn: center"> <button class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-brand-500 tw:text-white tw:shadow-theme-xs tw:hover:bg-brand-600 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm" onclick= "window.location=('{{ url('/tutorias/reportecoordinador/inicio_reporte_coordinador/'.$carrera->id_asigna_coordinador)}}')" >Mostrar
                            </button></p>
                        </div>
                         </div>
                    </div>
</div>
@endforeach

</div>
@endsection