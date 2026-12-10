<style>
    :root {
        --gtk-ink: #16233b;
        --gtk-muted: #64748b;
        --gtk-primary: #405189;
        --gtk-primary-soft: #eef1fb;
        --gtk-accent: #0ab39c;
        --gtk-accent-soft: #e7f7f4;
        --gtk-warning: #f7b84b;
    }

    body.gtk-public-body,
    body.gtk-portal-body {
        background: #f6f8fb;
        color: var(--gtk-ink);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    .gtk-header {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(22, 35, 59, .06);
    }

    .gtk-brand {
        display: inline-flex;
        align-items: center;
        gap: .65rem;
        color: var(--gtk-ink);
        text-decoration: none;
    }

    .gtk-brand img {
        width: auto;
        height: 38px;
        border-radius: .5rem;
    }

    .gtk-brand-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.1;
    }

    .gtk-brand-sub {
        color: var(--gtk-muted);
        font-size: .72rem;
    }

    .gtk-card {
        background: #fff;
        border: 0;
        border-radius: 1.1rem;
        box-shadow: 0 .5rem 1.5rem rgba(22, 35, 59, .05);
    }
</style>
