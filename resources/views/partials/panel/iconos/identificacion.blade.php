<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="2.75" y="5" width="18.5" height="14" rx="2" />
    <circle cx="8.25" cy="10.25" r="1.75" />
    <path d="M5.5 15.5a2.75 2.75 0 0 1 5.5 0m3-5.25h4.5M14 14h4.5" />
</svg>
