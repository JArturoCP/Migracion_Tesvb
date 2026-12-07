@extends('layouts.panel')
@section('title', 'Comite Investigación')
@include('partials.panel.recursos_app', ['datepicker' => true, 'datatables' => true])
@include('partials.panel.avisos_modulos')
@push('cabeza')
    {{-- Font Awesome 5 (iconos fas/far/fab de las vistas originales) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush




@push('styles')
@endpush

@section('content')
<div class="tw-pantalla plan-compat" data-modulo-investigacion>

<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-comite" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>
{{--En el controlador falta consultar los datos de manera dinamica de acuerdo al periodo--}}

<div class="row">

   @foreach ($comite_investigacion as $investigador)
        <div class="col-xl-4 col-md-4 mb-4">

            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                <div class="row justify-content-end">
                    <div class="mx-1">

                        <form action="{{route('investigacion-jd-comite.destroy', $investigador->id_comite )}}" method="POST" class="eliminar-comite">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        </form>

                    </div>
                    <div class="mx-1">
                        <button type="button" data-toggle = "modal" data-target = "#modal-edit-investigador{{ $investigador->id_ivestigador }}"  data-placement="bottom" title="Editar" class="btn btn-sm btn-success">
                            <i class="far fa-edit"></i>
                        </button>
                        @include("investigacion.comite.edit")
                    </div>

                    </div>
                    <div class="row no-gutters align-items-center mt-2">
                        <div class="col mr-2">
                            <div class="text-md  text-primary mb-1">Nombre:
                                <span class="text-md mb-0 mr-3  text-secondary">{{$investigador->investigador?->user?->name ?? 'Sin registros'}}</span>
                            </div>
                            <div class="text-md  text-primary mb-1">Carrera:

                                <span class="text-md mb-0 mr-3  text-secondary">{{$investigador->investigador ?(
                                    $investigador->investigador->user->informacionPersonal->horarioActual()?
                                         $investigador->investigador->user->informacionPersonal->horarioActual()->carrera
                                         :'Sin Horario Actual')
                                         : 'Sin Horario Actual'}}</span>
                            </div>
                            <div class="text-md text-primary mb-1">Periodo:
                                <span class="text-md mb-0 mr-3 text-secondary">{{$investigador->vigencia_inicio}} a {{$investigador->vigencia_fin}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

   @endforeach




</div>
@include("investigacion.comite.create")

@if($errors->any())
    @push("scripts")
        <script type="text/javascript">
            $(document.getElementById('modal-comite')).modal('show');
        </script>
    @endpush
@endif


</div>
@endsection

@push('scripts')
<script type="text/javascript">
    $('.eliminar-comite').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este registro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
</script>
@endpush

