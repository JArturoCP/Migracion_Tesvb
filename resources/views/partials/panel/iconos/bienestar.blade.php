<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M3.8 12a4.8 4.8 0 1 1 8.2-4 4.8 4.8 0 1 1 8.2 4L12 20.5 3.8 12Z" />
    <path d="M6.5 12h2.75l1.3-2.5 2.15 4.5 1.25-2H17.5" />
</svg>
