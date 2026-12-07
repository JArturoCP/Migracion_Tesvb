<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="m3.5 6.5 1.75 1.75L8 5.5m3 1.5h9.5m-17 5.5 1.75 1.75L8 11.5m3 1.5h9.5M11 19h9.5" />
    <circle cx="5.75" cy="19" r="1.35" />
</svg>
