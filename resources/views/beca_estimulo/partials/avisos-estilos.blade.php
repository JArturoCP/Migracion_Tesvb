<style>
    [data-aviso-beca] {
        --beca-acento: #0369a1;
        --beca-acento-oscuro: #7dd3fc;
        --beca-icono: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cpath d='M12 11v5m0-8h.01'/%3E%3C/svg%3E");
        border-inline-start-width: 3px !important;
    }

    [data-aviso-beca="exito"] {
        --beca-acento: #15803d;
        --beca-acento-oscuro: #86efac;
        --beca-icono: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cpath d='m8 12 3 3 5-6'/%3E%3C/svg%3E");
    }

    [data-aviso-beca="advertencia"] {
        --beca-acento: #92400e;
        --beca-acento-oscuro: #fcd34d;
        --beca-icono: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 3 2 20h20L12 3Zm0 6v4m0 3h.01'/%3E%3C/svg%3E");
    }

    [data-aviso-beca="error"] {
        --beca-acento: #b91c1c;
        --beca-acento-oscuro: #fca5a5;
        --beca-icono: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cpath d='m9 9 6 6m0-6-6 6'/%3E%3C/svg%3E");
    }

    [data-aviso-beca] > div > [aria-hidden="true"] {
        flex: none;
    }

    [data-aviso-beca] > div > [aria-hidden="true"] > svg {
        display: none;
    }

    [data-aviso-beca] > div > [aria-hidden="true"]::before {
        content: "";
        display: block;
        width: 24px;
        height: 24px;
        background: var(--beca-acento);
        mask: var(--beca-icono) center / contain no-repeat;
    }

    .dark [data-aviso-beca] > div > [aria-hidden="true"]::before {
        background: var(--beca-acento-oscuro);
    }

    [data-aviso-beca]:focus-visible {
        outline: 2px solid var(--beca-acento);
        outline-offset: 2px;
    }

    .dark [data-aviso-beca]:focus-visible {
        outline-color: var(--beca-acento-oscuro);
    }

    [data-aviso-beca] h4 {
        overflow-wrap: anywhere;
    }

    [data-aviso-beca] p + p {
        margin-top: 4px;
    }

    .beca-aviso-accion {
        margin-top: 12px;
        min-height: 44px;
        white-space: normal;
    }

    .beca-felicitacion {
        font-family: inherit;
        border-radius: 16px;
        width: min(100%, 25rem);
        padding-bottom: 1.25rem;
    }

    .beca-felicitacion .swal2-confirm {
        background: var(--tema-visual-action, #3448db);
        color: #fff;
        min-height: 44px;
    }

    .beca-felicitacion .swal2-confirm:focus-visible {
        outline: 2px solid currentColor;
        outline-offset: -5px;
    }
</style>