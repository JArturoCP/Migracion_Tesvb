<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M13 7h5.5a2 2 0 0 1 2 2v5.5a2 2 0 0 1-2 2H18V20l-4-3.5h-2a2 2 0 0 1-2-2V13" />
    <path d="M5.5 4h7a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H9l-3.5 3v-3a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2ZM7 8.5h4" />
</svg>
