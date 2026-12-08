<style>
    .panel-avisos {
        --avisos-fondo: #fff;
        --avisos-texto: #111827;
        --avisos-secundario: #4b5563;
        --avisos-borde: #d1d5db;
        --avisos-acento: var(--tema-visual-link, #254b80);
        --avisos-foco: var(--tema-visual-focus, #315d99);
        --avisos-suave: var(--tema-visual-soft, #eef4fc);
        flex: none;
    }

    .dark .panel-avisos {
        --avisos-fondo: #1f2937;
        --avisos-texto: #f9fafb;
        --avisos-secundario: #d1d5db;
        --avisos-borde: #4b5563;
        --avisos-acento: var(--tema-visual-link, #b9d5ff);
        --avisos-foco: var(--tema-visual-focus, #a7c8ff);
        --avisos-suave: var(--tema-visual-soft, #29374a);
    }

    .panel-avisos :is(button, a, [tabindex]):focus-visible {
        outline: 2px solid var(--avisos-foco) !important;
        outline-offset: 2px;
    }

    .panel-avisos [hidden] { display: none !important; }
    .panel-avisos__boton { position: relative; }
    .panel-avisos__contador {
        position: absolute;
        inset-block-start: -0.35rem;
        inset-inline-end: -0.35rem;
        min-inline-size: 1.25rem;
        padding-inline: 0.2rem !important;
        border-radius: 1rem;
        background: var(--tema-visual-action, #254b80);
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.25rem;
        font-variant-numeric: tabular-nums;
    }

    .panel-avisos__panel {
        position: absolute;
        inset-inline: 0.75rem;
        inset-block-start: calc(100% + 0.5rem);
        z-index: 50;
        border: 1px solid var(--avisos-borde) !important;
        border-radius: 0.75rem;
        background: var(--avisos-fondo);
        color: var(--avisos-texto);
        box-shadow: 0 12px 28px rgb(15 23 42 / 18%);
        text-align: start;
    }

    @media (min-width: 1280px) {
        .panel-avisos { position: relative; }
        .panel-avisos__panel { inset-inline: 0 auto; inline-size: 23rem; }
    }

    .panel-avisos__cabecera {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.85rem 0.5rem 1rem !important;
        border-block-end: 1px solid var(--avisos-borde) !important;
    }

    .panel-avisos__cabecera h2 { font-size: 1rem !important; font-weight: 700 !important; margin: 0; }
    .panel-avisos__total { color: var(--avisos-secundario); font-size: 0.8125rem; }
    .panel-avisos__cerrar {
        display: grid;
        place-items: center;
        flex: none;
        inline-size: 44px;
        block-size: 44px;
        border-radius: 0.5rem;
    }

    .panel-avisos__cerrar:hover { background: var(--avisos-suave); }
    .panel-avisos__contenido {
        overflow: auto;
        overscroll-behavior: contain;
        max-block-size: min(24rem, calc(100vh - 9rem));
        max-block-size: min(24rem, calc(100dvh - 9rem));
        padding: 0.15rem 1rem !important;
    }

    .panel-avisos__estado { margin: 0; padding: 0.8rem 0 !important; color: var(--avisos-secundario); }
    .panel-avisos__lista { margin: 0; padding: 0; list-style: none; }
    .panel-avisos__aviso {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        column-gap: 0.65rem;
        padding: 0.75rem 0 !important;
        overflow-wrap: anywhere;
    }
    .panel-avisos__aviso + .panel-avisos__aviso { border-block-start: 1px solid var(--avisos-borde) !important; }
    .panel-avisos__icono {
        display: grid;
        place-items: center;
        inline-size: 2rem;
        block-size: 2rem;
        border-radius: 0.5rem;
        background: var(--avisos-suave);
        color: var(--avisos-acento);
    }
    .panel-avisos__icono svg { inline-size: 1.125rem; block-size: 1.125rem; color: inherit !important; }
    .panel-avisos__aviso h3 { font-size: 0.9375rem !important; font-weight: 700 !important; margin: 0; }
    .panel-avisos__mensaje { font-size: 0.875rem; margin: 0.15rem 0 0 !important; color: var(--avisos-secundario); }
    .panel-avisos__detalle { font-size: 0.8125rem; margin: 0.2rem 0 0 !important; color: var(--avisos-secundario); }
    .panel-avisos__accion {
        display: inline-flex;
        align-items: center;
        min-block-size: 44px;
        color: var(--avisos-acento) !important;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: underline !important;
        text-underline-offset: 0.2em;
    }
</style>
