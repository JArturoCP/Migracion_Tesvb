<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Zm4 2.1V16a9.2 9.2 0 0 0 11 0v-4.9M21.5 9v7" />
</svg>
