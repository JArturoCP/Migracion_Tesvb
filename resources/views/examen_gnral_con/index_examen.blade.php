@extends('layouts.panel')
@section('title', 'Inicio')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

@php
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Examen_GnralC_PeriodoController;

$carreras = DB::table('gnral_carreras')
            ->where('id_carrera', '!=', 11)
            ->where('id_carrera', '!=', 15)
            ->pluck('id_carrera');
           

        $usuario = auth()->user();

        $nuevoDocente = DB::table('egel_nuevos_docentes')
            ->where('correo', $usuario->email)
            ->whereIn('id_carrera', $carreras)
            ->first();
//dd($nuevoDocente);
if ($nuevoDocente) {
    // Es aspirante
    $esAspirante = true;

    $docente = (object)[
        'id_personal' => $nuevoDocente->id_egel_nuevo_docente,
        'id_carrera' => $nuevoDocente->id_carrera ?? 'General',
        'estado_docente_inv' => 1
    ];
//dd($docente);
    // ================= VALIDACIONES =================
$enAplicacion = Examen_GnralC_PeriodoController::enAplicacion();
$enPublicacion = Examen_GnralC_PeriodoController::enPublicacion();

// ================= EXAMEN =================
$id_examen_egel = null;

if ($docente && $docente->estado_docente_inv == 1) {
    $id_examen_egel = DB::table('egel_examenes')
        ->where('estado', 1)
        ->value('id_examen_egel');
}

// ================= SECCIONES =================
$secciones = DB::table('egel_secciones')
    ->where('id_examen_egel', $id_examen_egel)
    ->get();

    //dd($secciones);

$estados = [];

if ($docente) {
    foreach ($secciones as $sec) {
        $estados[$sec->id_seccion] = DB::table('egel_secciones_estado_docentes')
            ->where('id_docente', $docente->id_personal)
            ->where('id_seccion', $sec->id_seccion)
            ->where('completada', 1)
            ->exists();
    }
}

 $todasCompletadas = !in_array(false, $estados, true);

    // ================= RESULTADOS =================
    $resultado = null;

    if ($todasCompletadas && $docente && $enPublicacion) {
        $resultado = DB::table('egel_resultados_docentes')
            ->where('id_docente', $docente->id_personal)
            ->first();

            //dd($resultado);
    }

} else {
    // Es docente del sistema
    $esAspirante = false;

$id_docente = Session::get('id_perso');

// ================= VALIDACIONES =================
$enAplicacion = Examen_GnralC_PeriodoController::enAplicacion();
$enPublicacion = Examen_GnralC_PeriodoController::enPublicacion();


// ================= DOCENTE =================
$docente = DB::table('gnral_personales as p')
    ->join('gnral_horarios as h', 'h.id_personal', '=', 'p.id_personal')
    ->join('gnral_periodo_carreras as pc', 'pc.id_periodo_carrera', '=', 'h.id_periodo_carrera')
    ->join('gnral_carreras as c', 'c.id_carrera', '=', 'pc.id_carrera')
    ->where('p.id_personal', $id_docente)
    ->select('p.*', 'c.nombre as carrera')
    ->first();

// ================= EXAMEN =================
$id_examen_egel = null;

if ($docente && $docente->estado_docente_inv == 1) {
    $id_examen_egel = DB::table('egel_examenes')
        ->where('estado', 1)
        ->value('id_examen_egel');
}

// ================= SECCIONES =================
$secciones = DB::table('egel_secciones')
    ->where('id_examen_egel', $id_examen_egel)
    ->get();

$estados = [];

if ($docente) {
    foreach ($secciones as $sec) {
        $estados[$sec->id_seccion] = DB::table('egel_secciones_estado_docentes')
            ->where('id_docente', $docente->id_personal)
            ->where('id_seccion', $sec->id_seccion)
            ->where('completada', 1)
            ->exists();
    }
}

 $todasCompletadas = !in_array(false, $estados, true);

    // ================= RESULTADOS =================
    $resultado = null;

    if ($todasCompletadas && $docente && $enPublicacion) {
        $resultado = DB::table('egel_resultados_docentes')
            ->where('id_docente', $docente->id_personal)
            ->first();

            //dd($resultado);
    }

}
@endphp

<x-panel.encabezado titulo="Secciones del examen" :migas="['Examen general de conocimientos' => route('examen_conocimientos')]" />
<p class="tw:-mt-4 tw:mb-6 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Resuelve las secciones del cuadernillo en orden. Cada sección se habilita al terminar la anterior.</p>

{{-- ================= MENSAJE ================= --}}
@if(!$enAplicacion)
    <x-panel.alerta tipo="advertencia" titulo="Examen no disponible" class="tw:mb-6">El examen no está disponible en este momento.</x-panel.alerta>
@endif

{{-- ================= SECCIONES ================= --}}
<div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:md:grid-cols-2">
    @foreach($secciones as $index => $seccion)
        @php
            $completada = $estados[$seccion->id_seccion] ?? false;

            $bloqueada = false;

            if ($index > 0) {
                $prev = $secciones[$index - 1];
                $bloqueada = !($estados[$prev->id_seccion] ?? false);
            }
        @endphp

        <x-panel.tarjeta @class(['tw:opacity-70' => $completada])>
            <div class="tw:flex tw:flex-col tw:items-center tw:gap-3 tw:text-center">
                <span class="tw:flex tw:size-12 tw:items-center tw:justify-center tw:rounded-full tw:bg-brand-50 tw:text-brand-500 tw:dark:bg-brand-500/15 tw:dark:text-brand-400" aria-hidden="true">
                    <i class="fa fa-book tw:text-xl"></i>
                </span>
                <div>
                    <h3 class="tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Cuadernillo: sección {{ $index + 1 }}</h3>
                    <p class="tw:mt-1 tw:text-sm tw:text-gray-500 tw:dark:text-gray-400">Examen general de conocimientos</p>
                </div>

                {{-- ================= BOTONES ================= --}}
                @if($completada)
                    <x-panel.badge tono="exito"><i class="fa fa-check"></i> Sección finalizada</x-panel.badge>
                @elseif($bloqueada)
                    <x-panel.badge tono="advertencia"><i class="fa fa-lock"></i> Bloqueada</x-panel.badge>
                @elseif(!$enAplicacion)
                    <x-panel.badge tono="gris"><i class="fa fa-clock-o"></i> Fuera de periodo</x-panel.badge>
                @else
                    <x-panel.boton href="{{ route('examen_general.seccion', $seccion->id_seccion) }}"><i class="fa fa-play"></i> Iniciar sección</x-panel.boton>
                @endif
            </div>
        </x-panel.tarjeta>
    @endforeach
</div>
</div>
@endsection