@extends('layouts.panel')
@section('title', 'Roles')
@include('partials.panel.recursos_app', ['datepicker' => true, 'datatables' => true])
@include('partials.panel.avisos_modulos')
@push('cabeza')
    {{-- Font Awesome 5 (iconos fas/far/fab de las vistas originales) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush




@section('content')
<div class="tw-pantalla plan-compat" data-modulo-investigacion>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Roles') }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">

                        <form>
                            <div class="form-row mt-3">

                            </div>

                            <div class="form-row mt-3">
                                <div class="col">
                                    <label for="descripcion_pe">Descripcion</label>
                                    <textarea id="descripcion_pe" name="descripcion_pe" class="form-control">
                                        </textarea>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
