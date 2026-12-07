@extends('layouts.panel')
@section('title', 'Unidades')
@include('partials.panel.recursos_app', ['datepicker' => true])
@include('partials.panel.avisos_modulos')
@push('cabeza')
    {{-- Font Awesome 5 (iconos fas/far/fab de las vistas originales) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush


@section('content')
<div class="tw-pantalla plan-compat" data-modulo-planeaciones>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Unidades') }}
                            </span>
                            <button type="button" action="{{route('plan-unidades.create')}}" data-toggle="modal"
                                    data-target="#myModal" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>Unidad</th>
                                    <th>Nombre</th>
                                    <th>Id Temarios</th>
                                    <th>Competencia</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planUnidades as $planUnidade)
                                    <tr>
                                        <td>{{ $planUnidade->numero }}</td>
                                        <td>{{ $planUnidade->nombre }}</td>
                                        <td>{{ $planUnidade->id_temario }}</td>
                                        <td>{{ $planUnidade->competencia }}</td>
                                        <td>
                                            <form action="{{ route('plan-unidades.destroy',$planUnidade->id_unidad) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"><i
                                                            class="fas fa-trash-alt"></i></button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('plan-unidades.edit',$planUnidade->id_unidad) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $planUnidades->links() !!}
            </div>
        </div>
    </div>
    @include("planeaciones.plan-unidades.create")
    @include("planeaciones.plan-unidades.edit")
</div>
@endsection
