@extends('layouts.panel')
@section('title', 'Instituciones')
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
    <button type="button" data-toggle="modal" data-target="#modal-institucion" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>

<div class="content-wrapper m-4">
    <table id="table-valores" class="table table-striped hover" style="width:100%">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nombre</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($instituciones as $institucion)
            <tr class="table-sm">
                <td class="text-center">{{ $loop->iteration}}</td>
                <td>{{ $institucion->desc_institucion }}</td>
                <td>
                    <div class="row justify-content-center">
                    <div class="m-2">
                            @include('investigacion.componentes.documentos',
                                ['modal' => 'documento-institucion-'.$institucion->id_institucion,
                                'propietario_id' => $institucion->id_institucion,
                                'propietario_type' => 'App\Models\investigacion\InvInstituciones',
                                'propietario' => $institucion,
                                ])
                        </div>
                    <div class="m-2">
                            <button type="button" data-toggle = "modal" data-target = "#modal-edit-institucion{{ $institucion->id_institucion}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                                <i class="far fa-edit"></i>
                            </button>
                            @include("investigacion.instituciones.instituciones-edit")
                        </div>
                    <div class="m-2">
                        <form action="{{route('instituciones-jd-instituciones.destroy', $institucion->id_institucion)}}" method="POST" class="eliminar-institucion">

                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@include("investigacion.instituciones.create")

@if($errors->any() && old("id_institucion"))
    @push("scripts")
        <script type="text/javascript">
            $(document.getElementById('modal-edit-institucion{{old("id_institucion")}}')).modal('show');
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            $(document.getElementById('modal-institucion')).modal('show');
        </script>
    @endpush
@endif

</div>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready( function () {
        $('#table-institucion').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-institucion').submit(function(e){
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
