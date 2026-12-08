<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M15.5 11.5 11.6 8a2.25 2.25 0 1 1 3.9-2 2.25 2.25 0 1 1 3.9 2l-3.9 3.5ZM3 14h3l2-1.5h3.5a1.5 1.5 0 0 1 0 3H10m3.5-.5 4.9-2a1.5 1.5 0 0 1 1.45 2.6l-6.15 4a2 2 0 0 1-1.5.3L6 18.5H3" />
</svg>
