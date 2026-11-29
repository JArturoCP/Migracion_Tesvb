@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
<div class="tw:w-full">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4 tw:justify-center">
        <div class="tw:w-full tw:md:w-8/12 tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
                <div class="tw:border-b tw:border-gray-100 tw:dark:border-gray-800 tw:px-5 tw:py-4"></div>

                <div class="tw:p-5 tw:sm:p-6">
                    @if (session('status'))
                        <div class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-green-200 tw:bg-green-50 tw:dark:bg-green-500/15 tw:text-green-800 tw:dark:text-green-300" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div align="center">BIENVENIDO</div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
