<style>
    [data-panel-estudiante] {
        --td-accent: var(--tema-visual-color, #153653);
        --td-surface: #fff;
        --td-alarm: #9a2d25;
        --td-base: #f7f9fc;
        --td-ink: #172438;
        --td-muted: #475569;
        --td-border: #dce4ee;
        --td-accent-ink: color-mix(in srgb, var(--td-accent), #152035 74%);
        --td-tint: color-mix(in srgb, var(--td-accent) 9%, var(--td-surface));
        --td-focus: var(--tema-visual-focus, #2854a1);
        position: relative;
        isolation: isolate;
        container-type: inline-size;
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
        min-width: 0;
        color: var(--td-ink);
    }
    .dark [data-panel-estudiante] {
        --td-surface: #1f2937;
        --td-alarm: #ffaaa2;
        --td-base: #111827;
        --td-ink: #f1f5f9;
        --td-muted: #cbd5e1;
        --td-border: #3b485d;
        --td-accent-ink: color-mix(in srgb, var(--td-accent), #f4f7fd 72%);
        --td-focus: var(--tema-visual-focus, #a9c8ff);
    }
    [data-panel-estudiante] .td-backdrop {
        position: absolute;
        z-index: -1;
        inset: 0;
        overflow: hidden;
        border-radius: 1.25rem;
        background: var(--td-base);
        pointer-events: none;
        mask-image: linear-gradient(black 65%, transparent);
    }
    [data-panel-estudiante] .td-backdrop svg { width: 100%; height: 100%; color: var(--td-accent); }
    [data-panel-estudiante] .td-hero {
        position: relative;
        isolation: isolate;
        display: grid;
        align-items: center;
        align-content: center;
        gap: 1rem;
        overflow: hidden;
        min-height: 11.75rem;
        padding: clamp(1rem, 3.1cqi, 2.25rem);
        border: 1px solid var(--td-border);
        border-inline-start: 4px solid var(--td-accent);
        border-radius: 1.25rem;
        background: linear-gradient(113deg, var(--td-surface) 25%, color-mix(in srgb, var(--td-accent) 17%, var(--td-surface)));
    }
    [data-panel-estudiante] .td-hero-waves,
    [data-panel-estudiante] .td-mascot {
        position: absolute;
        pointer-events: none;
        z-index: -1;
    }
    [data-panel-estudiante] .td-hero-waves {
        inset: 0;
        width: 100%;
        height: 100%;
        color: var(--td-accent);
    }
    [data-panel-estudiante] .td-mascot {
        width: clamp(10rem, 24cqi, 16rem);
        height: auto;
        inset-inline-end: 0;
        bottom: -25%;
        opacity: .16;
    }
    [data-panel-estudiante] .td-hero-copy { min-width: 0; max-width: 76rem; overflow-wrap: anywhere; }
    [data-panel-estudiante] .td-label { color: var(--td-accent-ink); font-size: .875rem; font-weight: 700; }
    [data-panel-estudiante] .td-hero h1 {
        margin: .3rem 0 .4rem;
        font-size: clamp(1.55rem, 3.6cqi, 2.65rem);
        line-height: 1.09;
        letter-spacing: -.025em;
        font-weight: 700;
    }
    [data-panel-estudiante] .td-career { font-size: clamp(1rem, 2cqi, 1.2rem); font-weight: 600; }
    [data-panel-estudiante] .td-meta { display: flex; flex-wrap: wrap; gap: .5rem; margin: .75rem 0 0; }
    [data-panel-estudiante] .td-meta > div { padding: .45rem .7rem; border-radius: .5rem; background: var(--td-surface); }
    [data-panel-estudiante] .td-meta dt { font-size: .75rem; color: var(--td-muted); }
    [data-panel-estudiante] .td-meta dd { margin: 0; font-size: .875rem; font-weight: 650; }
    [data-panel-estudiante] .td-logo { width: 5.75rem; height: 5.75rem; object-fit: contain; object-position: center; justify-self: end; }
    .dark [data-panel-estudiante] .td-logo {
        padding: .35rem;
        border-radius: .85rem;
        background: #f1f5f9;
    }
    [data-panel-estudiante] .td-heading { margin: 0 0 .85rem; font-size: 1.16rem; line-height: 1.25; font-weight: 720; }
    [data-panel-estudiante] .td-access-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
    [data-panel-estudiante] .td-access {
        display: flex;
        align-items: center;
        gap: .75rem;
        height: 100%;
        min-height: 4.5rem;
        padding: .8rem;
        border: 1px solid var(--td-border);
        border-radius: .8rem;
        color: var(--td-ink);
        background: var(--td-surface);
        overflow-wrap: anywhere;
        transition: background-color .16s, border-color .16s, transform .16s, box-shadow .16s;
    }
    [data-panel-estudiante] a.td-access:hover { background: var(--td-tint); border-color: var(--td-accent-ink); transform: translateY(-2px); box-shadow: 0 6px 16px -8px rgb(0 0 0 / .18); }
    [data-panel-estudiante] .td-access-icon {
        display: grid;
        place-items: center;
        width: 2.5rem;
        height: 2.5rem;
        flex: none;
        border-radius: .65rem;
        background: var(--td-tint);
        color: var(--td-accent-ink);
    }
    [data-panel-estudiante] .td-access-icon svg { color: inherit !important; }
    [data-panel-estudiante] .td-access-title { display: block; font-weight: 700; }
    [data-panel-estudiante] .td-muted { color: var(--td-muted); font-size: .875rem; }
    [data-panel-estudiante] a:focus-visible { outline: 2px solid var(--td-focus); outline-offset: 3px; }
    [data-panel-estudiante] .td-access--unavailable .td-access-icon {
        background: var(--td-base);
        color: var(--td-muted);
    }
    [data-panel-estudiante] :is(.td-academico, .td-academic-column) {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: .85rem;
        align-items: start;
    }
    [data-panel-estudiante] .td-card {
        min-width: 0;
        padding: clamp(.9rem, 2cqi, 1.25rem);
        border: 1px solid var(--td-border);
        border-radius: 1rem;
        background: var(--td-surface);
        overflow-wrap: anywhere;
    }
    [data-panel-estudiante] .td-card h3 { color: var(--td-ink); font-size: 1.125rem; font-weight: 700; }
    [data-panel-estudiante] .td-card-state { margin-top: .45rem; color: var(--td-muted); font-size: .925rem; }
    [data-panel-estudiante] .td-link {
        display: inline-flex;
        align-items: center;
        min-height: 2.75rem;
        color: var(--td-accent-ink);
        font-size: .9rem;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: .18em;
    }
    [data-panel-estudiante] .td-link:hover { text-decoration-thickness: 2px; }
    [data-panel-estudiante] .td-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(7rem, 100%), 1fr));
        gap: .4rem;
        margin-block: .8rem;
    }
    [data-panel-estudiante] .td-summary > div {
        padding: .55rem .65rem;
        background: var(--td-base);
        border-radius: .55rem;
    }
    [data-panel-estudiante] .td-summary dt { color: var(--td-muted); font-size: .875rem; }
    [data-panel-estudiante] .td-summary dd { margin: .15rem 0 0; font-weight: 700; font-size: 1.2rem; }
    [data-panel-estudiante] .td-units {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: .25rem 1rem;
        margin-block: .65rem;
        font-size: .9rem;
    }
    [data-panel-estudiante] :is(.td-units, .td-credit-entry) progress {
        appearance: none;
        flex-basis: 100%;
        height: .5rem;
        overflow: hidden;
        border-radius: 1rem;
        background: var(--td-border);
        color: var(--td-accent-ink);
        accent-color: var(--td-accent-ink);
    }
    [data-panel-estudiante] :is(.td-units, .td-credit-entry) progress::-webkit-progress-bar { background: var(--td-border); }
    [data-panel-estudiante] :is(.td-units, .td-credit-entry) progress::-webkit-progress-value {
        background: color-mix(in srgb, var(--td-accent) 65%, var(--td-accent-ink));
    }
    [data-panel-estudiante] :is(.td-units, .td-credit-entry) progress::-moz-progress-bar {
        background: color-mix(in srgb, var(--td-accent) 65%, var(--td-accent-ink));
    }
    [data-panel-estudiante] .td-novedad-breve { padding-block: .7rem; }
    [data-panel-estudiante] .td-novedad-breve [data-panel-novedad] { padding-block: .15rem; }
    [data-panel-estudiante] .td-trajectory > section { margin-top: .65rem; }
    [data-panel-estudiante] .td-trajectory h4 { margin-bottom: .15rem; font-weight: 700; }
    [data-panel-estudiante] .td-trajectory-value {
        color: var(--td-accent-ink);
        font-size: 1.35rem;
        font-variant-numeric: tabular-nums;
    }
    [data-panel-estudiante] .td-credit-entry {
        margin-top: .6rem;
        padding-top: .55rem;
        border-top: 1px solid var(--td-border);
    }
    [data-panel-estudiante] .td-credit-entry progress { display: block; width: 100%; margin: .35rem 0; }
    [data-panel-estudiante] .td-credit-segments { display: flex; gap: .25rem; margin: .35rem 0; }
    [data-panel-estudiante] .td-credit-segments span {
        flex: 1;
        height: .5rem;
        border-radius: 1rem;
        background: var(--td-border);
    }
    [data-panel-estudiante] .td-credit-segments .td-credit-earned {
        background: color-mix(in srgb, var(--td-accent) 65%, var(--td-accent-ink));
    }
    [data-panel-estudiante] .td-progress-note { margin-top: .65rem; }
    [data-panel-estudiante] .td-warning {
        padding: .5rem .7rem;
        border-inline-start: .2rem solid var(--td-alarm);
        border-radius: .35rem;
        color: var(--td-alarm);
        background: var(--td-base);
    }
    [data-panel-estudiante] .td-agenda-header { display: flex; flex-wrap: wrap; align-items: start; justify-content: space-between; gap: 0 .65rem; }
    [data-panel-estudiante] .td-agenda-date { margin: .75rem 0 .35rem; font-size: .925rem; font-weight: 700; }
    [data-panel-estudiante] .td-agenda-list { display: grid; gap: .35rem; }
    [data-panel-estudiante] .td-agenda-block {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        gap: .3rem .75rem;
        align-items: start;
        padding: .45rem .65rem;
        background: var(--td-base);
        border: 1px solid var(--td-border);
        border-radius: .6rem;
    }
    [data-panel-estudiante] .td-agenda-block[data-en-curso] { border-inline-start: .2rem solid var(--td-accent-ink); background: var(--td-tint); }
    [data-panel-estudiante] .td-agenda-time { min-width: 6rem; font-size: .875rem; font-variant-numeric: tabular-nums; }
    [data-panel-estudiante] .td-agenda-time span { display: block; }
    [data-panel-estudiante] .td-agenda-subject { line-height: 1.25; font-weight: 700; }
    [data-panel-estudiante] .td-agenda-status { display: block; color: var(--td-accent-ink); font-size: .875rem; }
    [data-panel-estudiante] .td-agenda-more { margin-top: .35rem; }
    [data-panel-estudiante] .td-agenda-more summary {
        align-content: center;
        min-height: 2.75rem;
        cursor: pointer;
        color: var(--td-accent-ink);
        font-size: .9rem;
        font-weight: 700;
    }
    [data-panel-estudiante] .td-agenda-note { margin-top: .65rem; }
    [data-panel-estudiante] summary:focus-visible { outline: 2px solid var(--td-focus); outline-offset: 3px; }
    @container (min-width: 34rem) {
        [data-panel-estudiante] .td-hero--logo { grid-template-columns: minmax(0, 1fr) auto; }
        [data-panel-estudiante] .td-logo { width: 6.25rem; height: 6.25rem; }
    }
    @container (min-width: 48rem) {
        [data-panel-estudiante] .td-academico {
            grid-template-columns: minmax(0, .9fr) minmax(0, 1fr);
        }
        [data-panel-estudiante] .td-access-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    @container (width < 34rem) {
        [data-panel-estudiante] .td-mascot {
            width: clamp(5rem, 31cqi, 9rem);
            bottom: -.85rem;
            opacity: .18;
        }
        [data-panel-estudiante] .td-logo { justify-self: start; width: 3.75rem; height: 3.75rem; }
        [data-panel-estudiante] .td-access { flex-direction: column; align-items: flex-start; gap: .45rem; }
    }
    @container (width < 19rem) {
        [data-panel-estudiante] .td-agenda-block { grid-template-columns: minmax(0, 1fr); }
        [data-panel-estudiante] .td-access-grid { grid-template-columns: minmax(0, 1fr); }
        [data-panel-estudiante] .td-access { flex-direction: row; align-items: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        [data-panel-estudiante] .td-access { transition: none; } [data-panel-estudiante] a.td-access:hover { transform: none; }
    }
</style>
