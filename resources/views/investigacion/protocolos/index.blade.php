@extends('layouts.panel')
@section('title', 'Protocolos')
@include('partials.panel.recursos_app', ['datepicker' => true, 'datatables' => true])
@include('partials.panel.avisos_modulos')
@push('cabeza')
    {{-- Font Awesome 5 (iconos fas/far/fab de las vistas originales) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush




@push('scripts')
    <script type="text/javascript">
        var datasrcAlumno ={!!$usuarios_alumnos!!}

    </script>
    <script type="text/javascript">
        var datasrcDocente ={!!$usuarios_docentes!!}
    </script>
@endpush

@section('content')
<div class="tw-pantalla" data-modulo-investigacion>

    {{--@if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('comite'))--}}

    @php
        $tipoProtocolo = Session::get('tipo_protocolo', $convocatoria != null ? 1 : 2);
        $pestanasProtocolo = [];
        if ($convocatoria != null) {
            $pestanasProtocolo[] = ['etiqueta' => 'Captura de protocolos', 'destino' => '#tabRegistroProtocolo', 'activa' => $tipoProtocolo == 1];
        }
        foreach ([2 => ['Enviados', '#tabEnviados'], 5 => ['Aceptados', '#tabAceptado'], 6 => ['Rechazados', '#tabRechazado'],
                  7 => ['Aceptados con cambios', '#tabAceptadoconCambios'], 14 => ['Extensión de vigencia', '#tabExtensionVigencia']] as $tipo => [$texto, $destino]) {
            $pestanasProtocolo[] = ['etiqueta' => $texto, 'destino' => $destino, 'activa' => $tipoProtocolo == $tipo];
        }
    @endphp
    <x-panel.encabezado titulo="Protocolos" :migas="['Investigación' => null]">
        @if($convocatoria != null)
            <x-slot:extra><x-panel.badge tono="exito">Convocatoria abierta</x-panel.badge></x-slot:extra>
        @endif
    </x-panel.encabezado>
    <x-panel.pestanas :items="$pestanasProtocolo" />


    <!--Tab Panes-->
    <div class="tab-content">
        @if($convocatoria!=null)
            {{--@if($convocatoria->id_estado==1||$convocatoria->id_estado==3) --}}
            <div class="tab-pane {{ $tipoProtocolo == 1 ? 'active' : '' }}" id="tabRegistroProtocolo">
                <div class="tw:mb-4 tw:flex tw:justify-end">
                    <x-panel.boton id="botonmodal_protocolo" title="Agregar nuevo protocolo">+ Agregar protocolo</x-panel.boton>
                </div>

                {{--Protocolos captura--}}
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoCapura as $protocolo)--}}
                        @include("investigacion.protocolos.protocolo")
                        @if(collect($proyectoCapura ?? [])->isEmpty())
                            <x-panel.vacio class="tw:w-full tw:mt-4" titulo="Sin protocolos en captura" mensaje="No tienes protocolos en captura." />
                        @endif
                    {{--@endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}
                </div>
            </div>
        @endif

            {{--Enviados--}}
            <div class="tab-pane {{ $tipoProtocolo == 2 ? 'active' : '' }}" id="tabEnviados">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoEnviado as $protocolo)--}}
                        @include("investigacion.protocolos.protocoloesEnviados")
                        @if(collect($proyectoEnviado ?? [])->isEmpty())
                            <x-panel.vacio class="tw:w-full tw:mt-4" titulo="Sin protocolos enviados" mensaje="Aún no hay protocolos enviados." />
                        @endif
                    {{--@endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}
                </div>
            </div>

            {{--Aceptados--}}
            <div class="tab-pane {{ $tipoProtocolo == 5 ? 'active' : '' }}" id="tabAceptado">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoAceptado as $protocolo)--}}
                        @include("investigacion.protocolos.protocolosAceptados")
                        @if(collect($proyectoAceptado ?? [])->isEmpty())
                            <x-panel.vacio class="tw:w-full tw:mt-4" titulo="Sin protocolos aceptados" mensaje="Aún no hay protocolos aceptados." />
                        @endif
                    {{--@endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}
                </div>
            </div>

            {{--Rechazados--}}
            <div class="tab-pane {{ $tipoProtocolo == 6 ? 'active' : '' }}" id="tabRechazado">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoRechazado as $protocolo)--}}
                        @include("investigacion.protocolos.protocolosRechazados")
                        @if(collect($proyectoRechazado ?? [])->isEmpty())
                            <x-panel.vacio class="tw:w-full tw:mt-4" titulo="Sin protocolos rechazados" mensaje="No hay protocolos rechazados." />
                        @endif
                    {{--@endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}
                </div>
            </div>

            {{--AceptadoConCambios--}}
            <div class="tab-pane {{ $tipoProtocolo == 7 ? 'active' : '' }}" id="tabAceptadoconCambios">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoAceptadoconCambios as $protocolo)--}}
                        @include("investigacion.protocolos.protocoloAceptadosCambios")
                        @if(collect($proyectoAceptadoconCambios ?? [])->isEmpty())
                            <x-panel.vacio class="tw:w-full tw:mt-4" titulo="Sin protocolos aceptados con cambios" mensaje="No hay protocolos aceptados con cambios." />
                        @endif
                    {{--@endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}
                </div>
            </div>

            {{--Extensión de Vigencia--}}
            <div class="tab-pane {{ $tipoProtocolo == 14 ? 'active' : '' }}" id="tabExtensionVigencia">
                <div class="row content-wrapper">
                    @include("investigacion.protocolos.protocolosExtensionVigencia")
                    @if(collect($proyectoExtensionVigencia ?? [])->isEmpty())
                        <x-panel.vacio class="tw:w-full tw:mt-4" titulo="Sin extensiones de vigencia" mensaje="No hay protocolos con extensión de vigencia." />
                    @endif
                </div>
            </div>
    </div>
    <!--fin Tab Panes-->

{{--proyectos--}}
@include("investigacion.protocolos.create")

</div>
@endsection



    @if($errors->any() && old("mode")=='producto-esperado-create'))
    @push("scripts")
        <script type="text/javascript">
            $(document.getElementById('modal-productos-esperados-{{old("id_protocolo")}}')).modal('show');
            $(document.getElementById('modal-productos-esperados-create-{{old("id_protocolo")}}')).modal('show');
        </script>
    @endpush
    @elseif($errors->any() && (old("id_rol") || old("mode")=='investigador-externo'))
        @push("scripts")
            <script type="text/javascript">
                $(document.getElementById('modal-investigadores-{{old("id_protocolo")}}')).modal('show');
                $(document.getElementById('modal-investigador')).modal('show');
            </script>
        @endpush
    @elseif($errors->any() && old("id_protocolo"))
        @push("scripts")
            <script type="text/javascript">
                $(document.getElementById('modal-edit-{{old("id_protocolo")}}')).modal('show');
            </script>
        @endpush
    @elseif($errors->any() && old("propietario_id"))
        @push("scripts")
            <script type="text/javascript">
                $(document.getElementById('documento-convocatoria-{{old("propietario_id")}}')).modal('show');
            </script>
        @endpush
    @elseif($errors->any() && old("id_rol"))
        @push("scripts")
            <script type="text/javascript">
                $(document.getElementById('modal-investigadores-{{old("id_protocolo")}}')).modal('show');
                $(document.getElementById('modal-investigador')).modal('show');
            </script>
        @endpush
    @elseif($errors->any())
        @push("scripts")
            <script type="text/javascript">
                $(document.getElementById('modal-protocolo')).modal('show');
            </script>
        @endpush
    @endif
    @error('documento')
    @push("scripts")
        <script type="text/javascript">
            toastr["error"]("{{$message}}", "Atencion")
        </script>

    @endpush
    @enderror


@push('scripts')
    <script type="text/javascript">
        $('.eliminar-protocolo').submit(function (e) {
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

        $('.editar').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Si modificas la vigencia del proyecto corres el ' +
                    'riesgo de que se borren los productos y actividades asignadas',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Entendido'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });


        $('.eliminar-investigador').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Esta seguro de eliminar este documento?',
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

        $('.eliminar-investigador-externo').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Esta seguro de eliminar este documento?',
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

    //utilizado
    $('.enviar-a-evaluacion').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Seguro de enviar protocolo? Una vez enviado no se podrán hacer cambios',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Enviar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
    $('.reactivar').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de Reenviar su protocolo?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Reactivar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
        {{--
    document.getElementById('Enviar a Evaluacion').addEventListener('click',function (){
        var palomita=document.createElement('div');
        palomita.id='palomita';

        setTimeout(function () {
                palomita.remove();
            },1000);
        document.body.appendChild(palomita);
    });
--}}
        $(function () {

            const $modal_protocolo = $('#modal-protocolo');
            const $botonmodal_protocolo = $('#botonmodal_protocolo');

            $botonmodal_protocolo.on('click', function () {
                $modal_protocolo.modal('show');
            });

            $modal_protocolo.on('hidden.bs.modal', function (event) {
                const $formulario = $modal_protocolo.find('form');
                //console.log($formulario);
                $formulario[0].reset();
            });

        });


    </script>
@endpush
