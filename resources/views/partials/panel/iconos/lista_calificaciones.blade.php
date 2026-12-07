<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="4" y="3" width="16" height="18" rx="2" />
    <path d="M7.5 10.5 10 6l2.5 4.5m-4.25-1.25h3.5M15.5 8.5h1M7.5 14h3m4 0h2m-9 3.5h3m4 0h2" />
</svg>
