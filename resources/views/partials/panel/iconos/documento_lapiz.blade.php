<svg @isset($clave) :class="selected === '{{ $clave }}' ? 'tw:menu-item-icon-active' : 'tw:menu-item-icon-inactive'" @else class="tw:menu-item-icon-inactive" @endisset width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M13 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-2m-6-14 5 5h-4a1 1 0 0 1-1-1V3m-6 8h3m-3 4h2" />
    <path d="m12 18 .6-3 5.7-5.7a1.7 1.7 0 0 1 2.4 2.4L15 17.4l-3 .6Z" />
</svg>
