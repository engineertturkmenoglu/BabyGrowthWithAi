@once
<style>
    /* ---- Admin Design System (ax-*) ---- */
    .ax {
        --ax-bg: #f8fafc;
        --ax-surface: #ffffff;
        --ax-surface-soft: #f1f5f9;
        --ax-border: #cbd5e1;
        --ax-border-strong: #94a3b8;
        --ax-text: #0f172a;
        --ax-muted: #475569;
        --ax-subtle: #64748b;
        --ax-primary: #7c3aed;
        --ax-primary-soft: #f5f3ff;
        --ax-primary-strong: #6d28d9;
        --ax-shadow-sm: 0 1px 2px rgba(15,23,42,.04), 0 1px 3px rgba(15,23,42,.06);
        --ax-shadow-md: 0 4px 12px rgba(15,23,42,.06), 0 2px 4px rgba(15,23,42,.04);
        --ax-shadow-lg: 0 18px 45px rgba(15,23,42,.10);
        --ax-shadow-xl: 0 30px 80px rgba(15,23,42,.18);
        color: var(--ax-text);
    }
    .dark .ax {
        --ax-bg: #0a0f1c;
        --ax-surface: #131a2b;
        --ax-surface-soft: #0f172a;
        --ax-border: #1e293b;
        --ax-border-strong: #334155;
        --ax-text: #f1f5f9;
        --ax-muted: #94a3b8;
        --ax-subtle: #64748b;
        --ax-primary: #a78bfa;
        --ax-primary-soft: rgba(124, 58, 237, 0.12);
        --ax-primary-strong: #c4b5fd;
        --ax-shadow-sm: 0 1px 2px rgba(0,0,0,.30);
        --ax-shadow-md: 0 4px 12px rgba(0,0,0,.30);
        --ax-shadow-lg: 0 18px 45px rgba(0,0,0,.40);
        --ax-shadow-xl: 0 30px 80px rgba(0,0,0,.50);
    }

    .ax-card {
        background: var(--ax-surface);
        border: 1px solid var(--ax-border-strong);
        border-radius: 20px;
        box-shadow: var(--ax-shadow-md);
    }
    .ax-card-soft {
        background: var(--ax-surface-soft);
        border: 1px solid var(--ax-border);
        border-radius: 16px;
    }
    .ax-divider { border-top: 1px solid var(--ax-border); }

    .ax-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 24px;
        color: #fff;
        background:
            radial-gradient(circle at 0% 0%, rgba(255,255,255,.20), transparent 35%),
            radial-gradient(circle at 100% 0%, rgba(34,211,238,.18), transparent 30%),
            linear-gradient(135deg, #4c1d95 0%, #6d28d9 50%, #1e1b4b 100%);
        box-shadow: var(--ax-shadow-lg);
    }
    @media (min-width: 640px) { .ax-hero { padding: 32px; border-radius: 28px; } }

    .ax-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 16px; border-radius: 12px;
        font-size: 13px; font-weight: 700; line-height: 1;
        white-space: nowrap; cursor: pointer; user-select: none;
        transition: all .15s ease;
        border: 1px solid transparent;
        min-height: 40px;
    }
    .ax-btn:focus-visible { outline: 2px solid var(--ax-primary); outline-offset: 2px; }
    .ax-btn[disabled] { opacity: .5; cursor: not-allowed; }
    .ax-btn-sm { padding: 6px 12px; font-size: 12px; min-height: 32px; border-radius: 10px; }
    .ax-btn-icon { padding: 8px; min-height: 36px; min-width: 36px; }

    .ax-btn-primary {
        background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
        color: #fff;
        box-shadow: 0 4px 12px rgba(124,58,237,.30);
    }
    .ax-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(124,58,237,.40); }

    .ax-btn-secondary {
        background: var(--ax-surface);
        color: var(--ax-text);
        border-color: var(--ax-border);
        box-shadow: var(--ax-shadow-sm);
    }
    .ax-btn-secondary:hover { background: var(--ax-surface-soft); border-color: var(--ax-border-strong); }

    .ax-btn-ghost { background: transparent; color: var(--ax-muted); }
    .ax-btn-ghost:hover { background: var(--ax-surface-soft); color: var(--ax-text); }

    .ax-btn-danger {
        background: #fee2e2; color: #b91c1c; border-color: #fecaca;
    }
    .ax-btn-danger:hover { background: #fecaca; }
    .dark .ax-btn-danger { background: rgba(220,38,38,.15); color: #fca5a5; border-color: rgba(220,38,38,.30); }

    .ax-btn-success {
        background: #d1fae5; color: #047857; border-color: #a7f3d0;
    }
    .ax-btn-success:hover { background: #a7f3d0; }
    .dark .ax-btn-success { background: rgba(5,150,105,.15); color: #6ee7b7; border-color: rgba(5,150,105,.30); }

    .ax-input, .ax-select, .ax-textarea {
        width: 100%;
        background: var(--ax-surface);
        color: var(--ax-text);
        border: 1px solid var(--ax-border-strong);
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 14px;
        line-height: 1.4;
        transition: border-color .15s ease, box-shadow .15s ease;
        min-height: 42px;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .ax-textarea { resize: vertical; min-height: 96px; padding-top: 12px; }
    .ax-input:focus, .ax-select:focus, .ax-textarea:focus {
        outline: none;
        border-color: var(--ax-primary);
        box-shadow: 0 0 0 3px rgba(124,58,237,.18);
    }
    .ax-input::placeholder, .ax-textarea::placeholder { color: var(--ax-subtle); }
    .ax-label {
        display: block;
        font-size: 12px; font-weight: 700;
        color: var(--ax-text);
        margin-bottom: 6px;
    }
    .ax-help { color: var(--ax-muted); font-size: 11px; margin-top: 4px; }
    .ax-error { color: #dc2626; font-size: 11px; margin-top: 4px; font-weight: 600; }
    .dark .ax-error { color: #fca5a5; }

    .ax-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 10px; border-radius: 999px;
        font-size: 11px; font-weight: 700; line-height: 1;
        white-space: nowrap;
    }
    .ax-badge-dot {
        width: 6px; height: 6px; border-radius: 999px;
        flex-shrink: 0;
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.85);
    }
    /* Tailwind JIT dinamik sınıfları kullanılmıyor; durum rozeti için sabit renkler */
    .ax-dot-sky { background-color: rgb(14, 165, 233); }
    .ax-dot-amber { background-color: rgb(245, 158, 11); }
    .ax-dot-emerald { background-color: rgb(16, 185, 129); }
    .ax-dot-slate { background-color: rgb(100, 116, 139); }
    .ax-dot-blue { background-color: rgb(59, 130, 246); }
    .ax-dot-red { background-color: rgb(239, 68, 68); }

    .ax-badge-violet { background: rgba(124,58,237,.10); color: #6d28d9; }
    .ax-badge-sky { background: rgba(14,165,233,.10); color: #0369a1; }
    .ax-badge-amber { background: rgba(245,158,11,.12); color: #b45309; }
    .ax-badge-emerald { background: rgba(16,185,129,.12); color: #047857; }
    .ax-badge-red { background: rgba(239,68,68,.12); color: #b91c1c; }
    .ax-badge-slate { background: rgba(100,116,139,.10); color: #475569; }
    .ax-badge-blue { background: rgba(59,130,246,.12); color: #1d4ed8; }

    .dark .ax-badge-violet { color: #c4b5fd; background: rgba(124,58,237,.18); }
    .dark .ax-badge-sky { color: #7dd3fc; background: rgba(14,165,233,.18); }
    .dark .ax-badge-amber { color: #fcd34d; background: rgba(245,158,11,.16); }
    .dark .ax-badge-emerald { color: #6ee7b7; background: rgba(16,185,129,.16); }
    .dark .ax-badge-red { color: #fca5a5; background: rgba(239,68,68,.18); }
    .dark .ax-badge-slate { color: #cbd5e1; background: rgba(100,116,139,.18); }
    .dark .ax-badge-blue { color: #93c5fd; background: rgba(59,130,246,.18); }

    .ax-avatar {
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 800; color: #fff;
        background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
        box-shadow: 0 4px 12px rgba(124,58,237,.25);
        border-radius: 12px;
        flex-shrink: 0;
    }
    .ax-avatar-sm { width: 32px; height: 32px; font-size: 12px; border-radius: 10px; }
    .ax-avatar-md { width: 40px; height: 40px; font-size: 14px; border-radius: 12px; }
    .ax-avatar-lg { width: 56px; height: 56px; font-size: 20px; border-radius: 16px; }
    .ax-avatar-xl { width: 72px; height: 72px; font-size: 24px; border-radius: 20px; }

    .ax-stat {
        background: var(--ax-surface);
        border: 1px solid var(--ax-border);
        border-radius: 16px;
        padding: 16px;
        box-shadow: var(--ax-shadow-sm);
    }
    .ax-stat-label {
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .06em; color: var(--ax-subtle);
    }
    .ax-stat-value {
        font-size: 26px; font-weight: 800; line-height: 1.1;
        margin-top: 6px; font-variant-numeric: tabular-nums; color: var(--ax-text);
    }
    @media (min-width: 640px) { .ax-stat-value { font-size: 30px; } }

    .ax-list-item {
        display: flex; align-items: center; gap: 12px;
        padding: 14px 16px;
        border: 1px solid var(--ax-border-strong);
        background: var(--ax-surface);
        border-radius: 16px;
        transition: all .15s ease;
        cursor: pointer;
        text-align: left;
        width: 100%;
    }
    .ax-list-item:hover {
        border-color: var(--ax-primary);
        box-shadow: 0 0 0 3px rgba(124,58,237,.10), var(--ax-shadow-md);
        transform: translateY(-1px);
    }

    /* Modal */
    .ax-modal-backdrop {
        position: fixed; inset: 0;
        background: rgba(15,23,42,.55);
        backdrop-filter: blur(4px);
        z-index: 90;
    }
    .ax-modal-wrap {
        position: fixed; inset: 0; z-index: 100;
        display: flex; align-items: flex-end; justify-content: center;
        padding: 0;
        overflow-y: auto;
    }
    @media (min-width: 640px) {
        .ax-modal-wrap { align-items: center; padding: 24px; }
    }
    .ax-modal {
        position: relative;
        width: 100%;
        background: var(--ax-surface);
        border-radius: 24px 24px 0 0;
        box-shadow: var(--ax-shadow-xl);
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    @media (min-width: 640px) {
        .ax-modal { border-radius: 24px; max-height: 88vh; }
    }
    .ax-modal-sm { max-width: 420px; }
    .ax-modal-md { max-width: 560px; }
    .ax-modal-lg { max-width: 720px; }
    .ax-modal-xl { max-width: 960px; }
    .ax-modal-head {
        padding: 18px 22px;
        border-bottom: 1px solid var(--ax-border);
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        background: var(--ax-surface);
        flex-shrink: 0;
    }
    .ax-modal-body {
        padding: 22px;
        overflow-y: auto;
        flex: 1;
        min-height: 0;
    }
    .ax-modal-foot {
        padding: 16px 22px;
        border-top: 1px solid var(--ax-border);
        background: var(--ax-surface-soft);
        display: flex; align-items: center; justify-content: flex-end; gap: 8px;
        flex-shrink: 0;
    }
    .ax-modal-grab {
        width: 36px; height: 4px; border-radius: 999px;
        background: var(--ax-border-strong);
        margin: 8px auto 0;
    }
    @media (min-width: 640px) { .ax-modal-grab { display: none; } }

    .ax-flash {
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 13px; font-weight: 600;
        display: flex; align-items: center; gap: 10px;
        border: 1px solid;
    }
    .ax-flash-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
    .ax-flash-error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
    .dark .ax-flash-success { background: rgba(5,150,105,.15); color: #6ee7b7; border-color: rgba(5,150,105,.30); }
    .dark .ax-flash-error { background: rgba(220,38,38,.15); color: #fca5a5; border-color: rgba(220,38,38,.30); }

    .ax-empty {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 56px 20px; text-align: center;
    }
    .ax-empty-icon {
        width: 56px; height: 56px;
        border-radius: 18px;
        background: var(--ax-primary-soft);
        color: var(--ax-primary);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 14px;
    }

    .ax-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
    .ax-scroll::-webkit-scrollbar-track { background: transparent; }
    .ax-scroll::-webkit-scrollbar-thumb { background: var(--ax-border-strong); border-radius: 999px; }
    .ax-scroll::-webkit-scrollbar-thumb:hover { background: var(--ax-muted); }

    /* Destek akışı: bölüm başlıkları (açık arka planlarda kenar görünür) */
    .ax-support-section-head {
        border-bottom: 2px solid var(--ax-border-strong);
        background: linear-gradient(90deg, rgba(245, 243, 255, 0.95) 0%, rgba(241, 245, 249, 0.9) 45%, rgba(248, 250, 252, 0.98) 100%);
    }
    .dark .ax-support-section-head {
        border-bottom-color: #475569;
        background: linear-gradient(90deg, rgba(76, 29, 149, 0.18) 0%, rgba(15, 23, 42, 0.72) 50%, rgba(15, 23, 42, 0.92) 100%);
    }

    .ax-support-reply-box {
        border: 2px solid var(--ax-border-strong);
        border-radius: 14px;
        background: var(--ax-surface);
        overflow: hidden;
        box-shadow: var(--ax-shadow-sm);
    }
    .dark .ax-support-reply-box {
        border-color: #475569;
    }

    [x-cloak] { display: none !important; }
</style>
@endonce
