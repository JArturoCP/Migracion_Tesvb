{{-- Encabezado del sidebar (TailAdmin sidebar-header). Logos configurables en config/tesvb.php. --}}
<div class="tw:sidebar-header tw:flex tw:items-center tw:justify-center tw:gap-2 tw:pt-8 tw:pb-8">
    <a href="{{ !empty($vistaPreviaDashboard) ? '#main-content' : url(Auth::guest() ? '/login' : '/inicio') }}" class="tw:flex tw:items-center tw:justify-center" data-panel-propio>
        <span class="tw:sr-only">Inicio</span>
        {{-- Logo completo: el original en modo claro y su versión para modo oscuro (config tesvb.logo_oscuro), sin recuadro. --}}
        <span class="tw:logo" :class="sidebarToggle ? 'tw:xl:hidden' : ''">
            <span class="tw:inline-block tw:rounded-lg">
                <img class="tw:block tw:h-auto tw:w-44 tw:dark:hidden" src="{{ asset(config('tesvb.logo')) }}" alt="TESVB">
                <img class="tw:hidden tw:h-auto tw:w-44 tw:dark:block" src="{{ asset(config('tesvb.logo_oscuro')) }}" alt="TESVB">
            </span>
        </span>

        {{-- Ícono para el sidebar colapsado. --}}
        <span class="tw:logo-icon" :class="sidebarToggle ? 'tw:xl:block tw:hidden' : 'tw:hidden'">
            <img class="tw:block tw:h-8 tw:w-auto" src="{{ asset(config('tesvb.logo_icono')) }}" alt="TESVB">
        </span>
    </a>
</div>
