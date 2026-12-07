<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="8.5" y="3" width="7" height="4" rx="1" />
    <path d="M8.5 5H6a1.5 1.5 0 0 0-1.5 1.5v13A1.5 1.5 0 0 0 6 21h12a1.5 1.5 0 0 0 1.5-1.5v-13A1.5 1.5 0 0 0 18 5h-2.5m-7 9.5 2.5 2.5 4.5-5" />
</svg>
