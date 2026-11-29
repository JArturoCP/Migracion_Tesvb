@extends('layouts.panel')
@section('title', 'Inicio')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">

    <main>
        <div>
            <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
                <div class="tw:w-full tw:lg:w-6/12 tw:lg:ml-[25%] tw:px-2">
                    <x-panel.encabezado titulo="VER CARGA ACADEMICA" :migas="['Servicios escolares' => null]" />
                </div>
            </div>
            @if($color==1)
                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[41.6667%] tw:px-2">
                    <label class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700"  data-toggle="tab" >{{$mensage_carga}}</label>
                </div>
            @else
                <div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[41.6667%] tw:px-2">
                    <label class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-800 tw:dark:text-green-300"  data-toggle="tab" >{{$mensage_carga}}</label>
                </div>
            @endif
        </div>
    </main>
    <?php
    $direccion=Session::get('ip');
    ?>
    {{--
    <script>

            @if(isset($mensage_carga))
            var direccion="{{$direccion}}";
            //TNotify.alert(direccion);
            setTimeout(myFunction, 1000);

            function myFunction(){
            window.location.href="/home/";
            }
            @endif

    </script>
    --}}
</div>
@endsection