<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <circle cx="12" cy="9" r="5.5" />
    <path d="m8 13-2.5 7.5 3.5-1 2 2 1-4m4-4.5 2.5 7.5-3.5-1-2 2-1-4" />
</svg>
