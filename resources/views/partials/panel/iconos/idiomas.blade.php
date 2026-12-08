<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M3 6h12M9 3v3m3 0c-.8 4.5-3.4 7.2-8 9m2-6c.9 2.1 2.9 4.1 5 5.5M12.5 21l4.25-10L21 21m-7.2-3h5.9" />
</svg>
