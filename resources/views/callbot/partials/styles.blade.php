{{--
    Estilos del módulo de llamados. Son independientes del framework CSS del layout
    (todas las clases usan el prefijo "cb-") para no chocar con los estilos existentes.
    Para igualar los colores de la plataforma, ajusta SOLO las variables de :root.
--}}
@once
<style>
    :root {
        --cb-primary: #1f4e79;        /* Color principal de la plataforma */
        --cb-primary-600: #173c5e;
        --cb-primary-50: #eaf1f8;
        --cb-accent: #f59e0b;
        --cb-success: #15803d;  --cb-success-50: #e8f6ed;
        --cb-warning: #b45309;  --cb-warning-50: #fdf3e2;
        --cb-danger:  #b91c1c;  --cb-danger-50:  #fdecec;
        --cb-info:    #1d4ed8;  --cb-info-50:    #e8effd;
        --cb-text: #1f2937;
        --cb-muted: #6b7280;
        --cb-border: #e5e7eb;
        --cb-bg: #f5f7fa;
        --cb-card: #ffffff;
        --cb-radius: 10px;
    }

    [x-cloak] { display: none !important; }
    .cb-page { color: var(--cb-text); font-size: 14px; }
    .cb-page * { box-sizing: border-box; }
    .cb-header { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin-bottom: 18px; }
    .cb-title { font-size: 22px; font-weight: 700; margin: 0; color: var(--cb-text); }
    .cb-subtitle { color: var(--cb-muted); margin: 2px 0 0; }
    .cb-breadcrumb { font-size: 13px; color: var(--cb-muted); margin-bottom: 6px; }
    .cb-breadcrumb a { color: var(--cb-primary); text-decoration: none; }

    .cb-card { background: var(--cb-card); border: 1px solid var(--cb-border); border-radius: var(--cb-radius); box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .cb-card__header { padding: 14px 18px; border-bottom: 1px solid var(--cb-border); display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .cb-card__title { font-size: 15px; font-weight: 600; margin: 0; }
    .cb-card__body { padding: 18px; }

    .cb-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 18px; }
    .cb-stat { padding: 16px 18px; border-left: 4px solid var(--cb-primary); }
    .cb-stat__label { color: var(--cb-muted); font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
    .cb-stat__value { font-size: 26px; font-weight: 700; margin-top: 4px; }

    .cb-filters { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto; gap: 10px; align-items: end; }
    @media (max-width: 960px) { .cb-filters { grid-template-columns: 1fr 1fr; } }
    .cb-label { display: block; font-size: 12px; font-weight: 600; color: var(--cb-muted); margin-bottom: 4px; }
    .cb-input, .cb-select, .cb-textarea {
        width: 100%; padding: 8px 10px; border: 1px solid var(--cb-border); border-radius: 8px;
        background: #fff; color: var(--cb-text); font-size: 14px; font-family: inherit;
    }
    .cb-input:focus, .cb-select:focus, .cb-textarea:focus { outline: none; border-color: var(--cb-primary); box-shadow: 0 0 0 3px var(--cb-primary-50); }
    .cb-textarea { min-height: 110px; resize: vertical; line-height: 1.5; }
    .cb-error { color: var(--cb-danger); font-size: 12px; margin-top: 4px; }
    .cb-help { color: var(--cb-muted); font-size: 12px; margin-top: 4px; }

    .cb-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600;
        border: 1px solid transparent; cursor: pointer; text-decoration: none; transition: background .15s, border-color .15s; white-space: nowrap; }
    .cb-btn--primary { background: var(--cb-primary); color: #fff; }
    .cb-btn--primary:hover { background: var(--cb-primary-600); }
    .cb-btn--ghost { background: #fff; color: var(--cb-text); border-color: var(--cb-border); }
    .cb-btn--ghost:hover { border-color: var(--cb-primary); color: var(--cb-primary); }
    .cb-btn--danger { background: #fff; color: var(--cb-danger); border-color: #f3c7c7; }
    .cb-btn--sm { padding: 5px 10px; font-size: 12px; }
    .cb-btn[disabled] { opacity: .5; cursor: not-allowed; }

    .cb-table-wrap { overflow-x: auto; }
    .cb-table { width: 100%; border-collapse: collapse; }
    .cb-table th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .03em; color: var(--cb-muted);
        background: #fafbfc; padding: 10px 14px; border-bottom: 1px solid var(--cb-border); white-space: nowrap; }
    .cb-table td { padding: 12px 14px; border-bottom: 1px solid var(--cb-border); vertical-align: middle; }
    .cb-table tr:hover td { background: #fbfcfe; }
    .cb-table td { white-space: nowrap; }
    .cb-table td:first-child { white-space: normal; min-width: 220px; }
    /* Columna de acciones fija a la derecha para que "Ver detalle" siempre sea visible */
    .cb-table td:last-child, .cb-table th:last-child { position: sticky; right: 0; background: #fff; box-shadow: -8px 0 8px -8px rgba(0,0,0,.12); }
    .cb-table th:last-child { background: #fafbfc; }
    .cb-table .cb-num { text-align: right; font-variant-numeric: tabular-nums; }
    .cb-strong { font-weight: 600; }
    .cb-muted { color: var(--cb-muted); font-size: 12px; }
    .cb-empty { text-align: center; padding: 40px; color: var(--cb-muted); }

    .cb-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
    .cb-badge--success { background: var(--cb-success-50); color: var(--cb-success); }
    .cb-badge--warning { background: var(--cb-warning-50); color: var(--cb-warning); }
    .cb-badge--danger  { background: var(--cb-danger-50);  color: var(--cb-danger); }
    .cb-badge--info    { background: var(--cb-info-50);    color: var(--cb-info); }
    .cb-badge--muted   { background: #f1f2f4; color: var(--cb-muted); }

    .cb-alert { padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; display: flex; gap: 8px; align-items: center; }
    .cb-alert--warning { background: var(--cb-warning-50); color: var(--cb-warning); }
    .cb-alert--success { background: var(--cb-success-50); color: var(--cb-success); }
    .cb-alert--info { background: var(--cb-info-50); color: var(--cb-info); }

    .cb-grid-2 { display: grid; grid-template-columns: 340px 1fr; gap: 18px; }
    @media (max-width: 1100px) { .cb-grid-2 { grid-template-columns: 1fr; } }
    .cb-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 800px) { .cb-form-grid { grid-template-columns: 1fr; } }
    .cb-col-span { grid-column: 1 / -1; }

    .cb-dl { display: grid; grid-template-columns: 130px 1fr; gap: 8px 10px; margin: 0; }
    .cb-dl dt { color: var(--cb-muted); font-size: 12.5px; }
    .cb-dl dd { margin: 0; font-weight: 500; }

    .cb-attempts { list-style: none; margin: 0; padding: 0; }
    .cb-attempt { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 10px 12px; border-radius: 8px; cursor: pointer; border: 1px solid transparent; }
    .cb-attempt:hover { background: var(--cb-primary-50); }
    .cb-attempt.is-active { border-color: var(--cb-primary); background: var(--cb-primary-50); }

    .cb-chat { display: flex; flex-direction: column; gap: 10px; max-height: 560px; overflow-y: auto; padding: 4px; }
    .cb-msg { max-width: 78%; padding: 10px 14px; border-radius: 14px; line-height: 1.45; position: relative; }
    .cb-msg__meta { font-size: 11px; color: var(--cb-muted); margin-bottom: 3px; display: flex; gap: 6px; align-items: center; }
    .cb-msg--bot { align-self: flex-start; background: var(--cb-primary-50); border-bottom-left-radius: 4px; }
    .cb-msg--customer { align-self: flex-end; background: #fff; border: 1px solid var(--cb-border); border-bottom-right-radius: 4px; }
    .cb-msg--system { align-self: center; background: #f3f4f6; color: var(--cb-muted); font-size: 12px; font-style: italic; border-radius: 8px; }
    .cb-lowconf { color: var(--cb-warning); font-weight: 600; }

    .cb-conclusion { border-left: 4px solid var(--cb-primary); }
    .cb-points { margin: 8px 0 0; padding-left: 18px; }
    .cb-points li { margin-bottom: 4px; }
    .cb-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; margin: 12px 0; }
    .cb-kpi { background: #fafbfc; border: 1px solid var(--cb-border); border-radius: 8px; padding: 10px 12px; }
    .cb-kpi__label { font-size: 11px; color: var(--cb-muted); text-transform: uppercase; }
    .cb-kpi__value { font-weight: 700; margin-top: 2px; }

    .cb-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .cb-chip { font-size: 12px; padding: 4px 8px; border-radius: 6px; background: var(--cb-primary-50); color: var(--cb-primary); border: none; cursor: pointer; font-family: monospace; }
    .cb-preview { background: #fafbfc; border: 1px dashed var(--cb-border); border-radius: 8px; padding: 14px; line-height: 1.55; }
    .cb-live { display: inline-flex; align-items: center; gap: 6px; color: var(--cb-danger); font-weight: 600; font-size: 12px; }
    .cb-live::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--cb-danger); animation: cb-pulse 1.2s infinite; }
    @keyframes cb-pulse { 50% { opacity: .3; } }

    .cb-toast { position: fixed; right: 20px; bottom: 20px; z-index: 9999; padding: 12px 16px; border-radius: 8px; color: #fff; font-size: 13.5px; box-shadow: 0 8px 24px rgba(0,0,0,.15); max-width: 380px; }
    .cb-toast--success { background: var(--cb-success); }
    .cb-toast--warning { background: var(--cb-warning); }
    .cb-toast--error { background: var(--cb-danger); }
    .cb-pagination { padding: 12px 16px; }
</style>
@endonce

{{-- Notificaciones (evento "cb-toast" despachado desde los componentes) --}}
<div x-data="{ show: false, type: 'success', message: '' }"
     x-on:cb-toast.window="type = $event.detail.type; message = $event.detail.message; show = true; clearTimeout(window.__cbT); window.__cbT = setTimeout(() => show = false, 4500)"
     x-show="show" x-transition x-cloak
     :class="'cb-toast cb-toast--' + type" x-text="message" role="status"></div>
