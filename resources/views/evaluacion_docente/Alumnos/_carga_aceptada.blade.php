<div class="carga-aviso estado-success">
    <div class="carga-aviso-titulo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="m8 12 2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <strong>Carga académica aceptada</strong>
    </div>

    <div class="carga-impresion">
        <a href="{{ $enlaceImpresion }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 8V3h12v5M6 17H3V8h18v9h-3M6 13h12v8H6zM17 11h1" />
            </svg>
            Imprimir
        </a>
        <a href="{{ $enlaceImpresion }}" target="_blank" rel="noopener" aria-label="Imprimir en una pestaña nueva" title="Imprimir en una pestaña nueva">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 4h6v6m0-6-9 9m8 0v7H4V5h7" />
            </svg>
        </a>
    </div>
</div>
