@props(['etiqueta', 'titulo', 'tituloId', 'meta', 'mascota', 'logo'])
<section class="td-hero{{ $logo ? ' td-hero--logo' : '' }}" aria-labelledby="{{ $tituloId }}" data-panel-hero data-panel-bienvenida>
    <svg class="td-hero-waves" aria-hidden="true" focusable="false" viewBox="0 0 1100 300" preserveAspectRatio="none">
        <path fill="currentColor" opacity=".08" d="M0 270C210 305 315 170 510 171c220 1 318 111 590-104v233H0Z"/>
        <path fill="currentColor" opacity=".07" d="M326 300c157-118 308-52 458-110C919 137 967 82 1100 29v271Z"/>
        <path fill="none" stroke="currentColor" stroke-opacity=".18" d="M0 267C210 302 315 165 510 166c220 1 318 111 590-104"/>
    </svg>
    @if($mascota)
        <img src="{{ $mascota }}" class="td-mascot" alt="" width="320" height="320" decoding="async">
    @endif
    <div class="td-hero-copy">
        <p class="td-label">{{ $etiqueta }}</p>
        <h1 id="{{ $tituloId }}">{{ $titulo }}</h1>
        {{ $identidad ?? '' }}
        <dl class="td-meta">
            @foreach($meta as $dt => $dd)
                @if($dd !== null)
                    <div><dt>{{ $dt }}</dt><dd>{{ $dd }}</dd></div>
                @endif
            @endforeach
        </dl>
    </div>
    @if($logo)
        <img src="{{ $logo }}" class="td-logo" alt="" width="132" height="132" decoding="async">
    @endif
</section>
