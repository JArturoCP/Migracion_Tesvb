@extends('layouts.panel')
@section('title', 'Roles')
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
    <button type="button"  data-toggle="modal" data-target="#modal-rol" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>

<div class="row">
    @foreach ($roles as $rol)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                <div class="row justify-content-end">
                    <div class="mx-1">
                        <button type="button" data-toggle = "modal" data-target = "#modal-edit-rol{{ $rol->id_rol}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                            <i class="far fa-edit"></i>
                        </button>
                        @include("investigacion.roles.edit")
                    </div>
                    <div class="mx-1">
                        <form action="{{route('investigacion-jd-rol.destroy', $rol->id_rol )}}" method="POST" class="eliminar-rol">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>

                    </div>
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Rol
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{$rol->descripcion_r}}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@include("investigacion.roles.create")

@if($errors->any() && old("id_rol"))
    @push("scripts")
        <script type="text/javascript">
            $(document.getElementById('modal-edit-rol{{old("id_rol")}}')).modal('show');
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            $(document.getElementById('modal-rol')).modal('show');
        </script>
    @endpush
@endif


</div>
@endsection

@push('scripts')


<script type="text/javascript">
    $(document).ready( function () {
        $('#table-aspectos').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-aspecto').submit(function(e){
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

