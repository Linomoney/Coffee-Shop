<x-filament-panels::page>

<style>
/* =========================================================
   DENAH CAFE — Premium Admin Seating Map Stylesheet
   ========================================================= */
:root {
    --dc-amber: #f59e0b;
    --dc-amber-light: #fbbf24;
    --dc-amber-dim: rgba(245,158,11,0.12);
    --dc-green: #10b981;
    --dc-green-dim: rgba(16,185,129,0.12);
    --dc-red: #ef4444;
    --dc-red-dim: rgba(239,68,68,0.12);
    --dc-blue: #3b82f6;
    --dc-blue-dim: rgba(59,130,246,0.12);
    --dc-border: rgba(255,255,255,0.08);
    --dc-card: rgba(24,24,27,0.6);
    --dc-surface: rgba(39,39,42,0.9);
}

.dc-page {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    padding: 0.5rem 0;
    font-family: ui-sans-serif, system-ui, -apple-system, sans-serif;
}

/* ---- Header ---- */
.dc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
    background: var(--dc-card);
    border: 1px solid var(--dc-border);
    border-radius: 1rem;
    padding: 1rem 1.25rem;
    backdrop-filter: blur(12px);
}
.dc-header-title {
    font-size: 1.125rem;
    font-weight: 800;
    color: #f4f4f5;
    margin: 0 0 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.dc-header-subtitle {
    font-size: 0.75rem;
    color: #71717a;
    margin: 0;
}
.dc-live-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--dc-green-dim);
    border: 1px solid rgba(16,185,129,0.2);
    border-radius: 9999px;
    padding: 0.375rem 0.75rem;
    font-size: 0.7rem;
    font-weight: 700;
    color: var(--dc-green);
    white-space: nowrap;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.dc-live-dot {
    position: relative;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: var(--dc-green);
    flex-shrink: 0;
}
.dc-live-dot::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    border-radius: 9999px;
    background: var(--dc-green);
    animation: ping 1.2s cubic-bezier(0,0,.2,1) infinite;
}
@keyframes ping { 75%,100% { transform: scale(2); opacity: 0; } }
@keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.5; } }

/* ---- Stats ---- */
.dc-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
}
@media(min-width: 900px) {
    .dc-stats-grid { grid-template-columns: repeat(4, 1fr); }
}
.dc-stat-card {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem;
    background: var(--dc-card);
    border: 1px solid var(--dc-border);
    border-radius: 1rem;
    backdrop-filter: blur(8px);
    transition: transform 0.2s, box-shadow 0.2s;
}
.dc-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
}
.dc-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.35rem;
}
.dc-stat-icon.amber { background: var(--dc-amber-dim); border: 1px solid rgba(245,158,11,0.15); }
.dc-stat-icon.green { background: var(--dc-green-dim); border: 1px solid rgba(16,185,129,0.15); }
.dc-stat-icon.red   { background: var(--dc-red-dim);   border: 1px solid rgba(239,68,68,0.15); }
.dc-stat-icon.blue  { background: var(--dc-blue-dim);  border: 1px solid rgba(59,130,246,0.15); }
.dc-stat-label {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #71717a;
    display: block;
}
.dc-stat-value {
    font-size: 2rem;
    font-weight: 900;
    display: block;
    line-height: 1;
    margin-top: 4px;
    letter-spacing: -0.04em;
}
.dc-stat-value.amber { color: var(--dc-amber); }
.dc-stat-value.green { color: var(--dc-green); }
.dc-stat-value.red   { color: var(--dc-red); }
.dc-stat-value.blue  { color: var(--dc-blue); }

/* ---- Map Panel ---- */
.dc-map-panel {
    background: var(--dc-card);
    border: 1px solid var(--dc-border);
    border-radius: 1.25rem;
    padding: 1.5rem;
    backdrop-filter: blur(8px);
}
.dc-map-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid rgba(255,255,255,0.07);
    margin-bottom: 1.5rem;
}
.dc-map-title {
    font-size: 1rem;
    font-weight: 800;
    color: #f4f4f5;
    margin: 0 0 0.25rem;
}
.dc-map-subtitle { font-size: 0.72rem; color: #71717a; margin: 0; }
.dc-legend {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.dc-legend-item {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.7rem;
    font-weight: 700;
    color: #a1a1aa;
    letter-spacing: 0.04em;
}
.dc-legend-dot {
    width: 10px; height: 10px;
    border-radius: 9999px;
    flex-shrink: 0;
}
.dc-legend-dot.green { background: var(--dc-green); }
.dc-legend-dot.amber { background: var(--dc-amber); }
.dc-legend-dot.blue  { background: var(--dc-blue); }

/* Counter/Barista bar */
.dc-counter-bar {
    background: linear-gradient(90deg, rgba(120,53,15,0.2), rgba(245,158,11,0.15), rgba(120,53,15,0.2));
    border: 1px solid rgba(245,158,11,0.2);
    border-radius: 0.875rem;
    padding: 0.75rem 1.5rem;
    text-align: center;
    margin: 0 auto 2rem;
    max-width: 520px;
    font-size: 0.65rem;
    font-weight: 900;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #b45309;
}

/* ---- Denah Grid ---- */
.dc-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2.5rem 2rem;
    position: relative;
    max-width: 720px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem;
    background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 24px,
        rgba(255,255,255,0.025) 24px,
        rgba(255,255,255,0.025) 25px
    ),
    repeating-linear-gradient(
        90deg,
        transparent,
        transparent 24px,
        rgba(255,255,255,0.025) 24px,
        rgba(255,255,255,0.025) 25px
    );
    border-radius: 1.25rem;
    border: 1px solid rgba(255,255,255,0.04);
}

/* ---- Meja Card ---- */
.dc-meja-card {
    position: relative;
    border-radius: 1.25rem;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 160px;
    border: 2px solid;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}
.dc-meja-card.kosong {
    background: rgba(16,185,129,0.04);
    border-color: rgba(16,185,129,0.18);
    cursor: default;
}
.dc-meja-card.pending {
    background: rgba(245,158,11,0.05);
    border-color: rgba(245,158,11,0.3);
    cursor: pointer;
    box-shadow: 0 0 0 4px rgba(245,158,11,0.05);
}
.dc-meja-card.pending:hover {
    transform: translateY(-4px) scale(1.03);
    border-color: rgba(245,158,11,0.7);
    box-shadow: 0 12px 40px rgba(245,158,11,0.15), 0 0 0 4px rgba(245,158,11,0.1);
}
.dc-meja-card.diproses {
    background: rgba(59,130,246,0.05);
    border-color: rgba(59,130,246,0.3);
    cursor: pointer;
    box-shadow: 0 0 0 4px rgba(59,130,246,0.05);
}
.dc-meja-card.diproses:hover {
    transform: translateY(-4px) scale(1.03);
    border-color: rgba(59,130,246,0.7);
    box-shadow: 0 12px 40px rgba(59,130,246,0.15), 0 0 0 4px rgba(59,130,246,0.1);
}

/* Seat dots */
.dc-seats-top, .dc-seats-bottom {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
}
.dc-seats-top { top: -10px; }
.dc-seats-bottom { bottom: -10px; }
.dc-seats-left, .dc-seats-right {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.dc-seats-left { left: -10px; }
.dc-seats-right { right: -10px; }
.dc-seat-dot {
    width: 11px; height: 11px;
    border-radius: 9999px;
    border: 2px solid;
    transition: background 0.3s, border-color 0.3s;
}
.dc-seat-dot.kosong { background: #3f3f46; border-color: #52525b; }
.dc-seat-dot.pending { background: var(--dc-amber); border-color: var(--dc-amber-light); animation: pulse 1.5s infinite; }
.dc-seat-dot.diproses { background: var(--dc-blue); border-color: #60a5fa; animation: pulse 1.5s infinite; }

/* Card internals */
.dc-meja-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.dc-meja-label {
    font-size: 0.6rem;
    font-weight: 800;
    letter-spacing: 0.15em;
    color: #52525b;
    text-transform: uppercase;
}
.dc-status-badge {
    font-size: 0.58rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 2px 8px;
    border-radius: 9999px;
    border: 1px solid;
}
.dc-status-badge.kosong { color: var(--dc-green); background: var(--dc-green-dim); border-color: rgba(16,185,129,0.2); }
.dc-status-badge.pending { color: var(--dc-amber); background: var(--dc-amber-dim); border-color: rgba(245,158,11,0.25); }
.dc-status-badge.diproses { color: var(--dc-blue); background: var(--dc-blue-dim); border-color: rgba(59,130,246,0.25); }

.dc-meja-center { text-align: center; margin: auto 0; }
.dc-meja-number {
    font-size: 2.5rem;
    font-weight: 900;
    color: #f4f4f5;
    letter-spacing: -0.06em;
    line-height: 1;
    display: block;
}
.dc-meja-capacity {
    font-size: 0.6rem;
    color: #52525b;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.1em;
    margin-top: 2px;
}

.dc-meja-footer { width: 100%; }
.dc-meja-antrian {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 10px;
    border-radius: 0.625rem;
    border: 1px solid;
    font-size: 0.7rem;
}
.dc-meja-antrian.pending { background: rgba(245,158,11,0.07); border-color: rgba(245,158,11,0.15); color: #b45309; }
.dc-meja-antrian.diproses { background: rgba(59,130,246,0.07); border-color: rgba(59,130,246,0.15); color: #2563eb; }
.dc-meja-antrian-num { font-weight: 800; display: flex; align-items: center; gap: 4px; }
.dc-meja-antrian-dot {
    width: 6px; height: 6px;
    border-radius: 9999px;
    display: inline-block;
}
.dc-meja-antrian-dot.pending { background: var(--dc-amber); animation: pulse 1.2s infinite; }
.dc-meja-antrian-dot.diproses { background: var(--dc-blue); animation: pulse 1.2s infinite; }
.dc-meja-antrian-name { font-size: 0.62rem; color: #71717a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80px; }
.dc-meja-ready {
    display: block;
    width: 100%;
    text-align: center;
    font-size: 0.6rem;
    font-weight: 800;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--dc-green);
    padding: 6px 10px;
    border-radius: 0.625rem;
    background: var(--dc-green-dim);
    border: 1px solid rgba(16,185,129,0.15);
}

/* ---- Modal ---- */
.dc-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    background: rgba(0,0,0,0.75);
    backdrop-filter: blur(8px);
}
.dc-modal-card {
    background: #18181b;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 1.5rem;
    width: 100%;
    max-width: 440px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04);
    animation: modalIn 0.28s ease-out;
}
@keyframes modalIn {
    from { opacity:0; transform: scale(0.95) translateY(16px); }
    to   { opacity:1; transform: scale(1)    translateY(0px);  }
}
.dc-modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    background: linear-gradient(135deg, rgba(245,158,11,0.06), transparent);
}
.dc-modal-eyebrow {
    font-size: 0.6rem;
    font-weight: 800;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #52525b;
    margin: 0 0 4px;
}
.dc-modal-title {
    font-size: 1.25rem;
    font-weight: 900;
    color: #f4f4f5;
    margin: 0;
    letter-spacing: -0.03em;
}
.dc-modal-close {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    color: #71717a;
    border-radius: 0.625rem;
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
    flex-shrink: 0;
}
.dc-modal-close:hover { background: rgba(255,255,255,0.12); color: #f4f4f5; }
.dc-modal-body { padding: 1.25rem 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
.dc-receipt-box {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 1rem;
    padding: 1rem;
}
.dc-receipt-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.5rem;
}
.dc-receipt-eyebrow {
    font-size: 0.58rem;
    font-weight: 800;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #52525b;
    display: block;
    margin-bottom: 2px;
}
.dc-receipt-antrian {
    font-size: 2.25rem;
    font-weight: 900;
    color: var(--dc-amber);
    letter-spacing: -0.05em;
    line-height: 1;
}
.dc-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 9999px;
    font-size: 0.6rem;
    font-weight: 900;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    border: 1px solid;
    margin-top: 4px;
}
.dc-status-pill.pending { background: var(--dc-amber-dim); color: var(--dc-amber); border-color: rgba(245,158,11,0.25); }
.dc-status-pill.diproses { background: var(--dc-blue-dim); color: var(--dc-blue); border-color: rgba(59,130,246,0.25); }
.dc-receipt-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.72rem;
    padding-top: 0.75rem;
    margin-top: 0.75rem;
    border-top: 1px dashed rgba(255,255,255,0.08);
    color: #71717a;
}
.dc-receipt-meta strong { color: #a1a1aa; font-weight: 600; }
.dc-items-box {
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 0.875rem;
    overflow: hidden;
}
.dc-items-header {
    background: rgba(255,255,255,0.03);
    border-bottom: 1px dashed rgba(255,255,255,0.07);
    padding: 0.5rem 1rem;
    font-size: 0.6rem;
    font-weight: 900;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #52525b;
}
.dc-items-list { padding: 0.5rem 1rem; max-height: 180px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.625rem; }
.dc-item-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 0.375rem 0;
    border-bottom: 1px dashed rgba(255,255,255,0.05);
}
.dc-item-row:last-child { border-bottom: none; }
.dc-item-name { font-size: 0.78rem; font-weight: 600; color: #d4d4d8; display: flex; align-items: center; gap: 6px; }
.dc-item-name::before { content:''; display:inline-block; width:5px; height:5px; border-radius:50%; background:var(--dc-amber); flex-shrink:0; }
.dc-item-note { font-size: 0.62rem; color: #71717a; font-style: italic; margin-top: 2px; padding-left: 11px; }
.dc-item-qty { font-size: 0.72rem; font-weight: 800; color: #71717a; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 0.375rem; padding: 2px 8px; flex-shrink: 0; }
.dc-modal-footer { padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.08); display: flex; flex-direction: column; gap: 0.75rem; }
.dc-total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 0.875rem;
    padding: 0.75rem 1rem;
}
.dc-total-label { font-size: 0.6rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; color: #52525b; }
.dc-total-amount { font-size: 1.25rem; font-weight: 900; color: #f4f4f5; letter-spacing: -0.03em; }
.dc-action-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.625rem; }
.dc-btn {
    padding: 0.75rem;
    border-radius: 0.875rem;
    font-size: 0.65rem;
    font-weight: 900;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    border: none;
    cursor: pointer;
    transition: transform 0.15s, opacity 0.15s, box-shadow 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
}
.dc-btn:hover { transform: translateY(-1px); opacity: 0.92; }
.dc-btn:active { transform: translateY(0); }
.dc-btn-process { background: linear-gradient(135deg, #3b82f6, #6366f1); color: #fff; box-shadow: 0 4px 16px rgba(59,130,246,0.3); }
.dc-btn-done   { background: linear-gradient(135deg, #10b981, #059669); color: #fff; box-shadow: 0 4px 16px rgba(16,185,129,0.3); }
.dc-btn-cancel { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
.dc-btn-cancel:hover { background: rgba(239,68,68,0.2); }
</style>

<div class="dc-page"
     x-data="{
         activeMeja: null,
         mejas: @entangle('mejaData'),
         statistik: @entangle('statistik'),
         getStatusClass(meja) {
             if (meja.status_meja === 'kosong') return 'kosong';
             return meja.status_transaksi || 'pending';
         },
         closeModal() { this.activeMeja = null; }
     }"
     wire:poll.5s>

    {{-- ========== HEADER ========== --}}
    <div class="dc-header">
        <div>
            <h2 class="dc-header-title">
                ☕ Pemantauan Real-Time Denah Cafe
            </h2>
            <p class="dc-header-subtitle">Status ketersediaan meja, antrian pesanan berjalan, dan kontrol kasir.</p>
        </div>
        <span class="dc-live-badge">
            <span class="dc-live-dot"></span>
            Live Sync Aktif (5s)
        </span>
    </div>

    {{-- ========== STAT CARDS ========== --}}
    <div class="dc-stats-grid">
        <div class="dc-stat-card">
            <div class="dc-stat-icon amber">🪑</div>
            <div>
                <span class="dc-stat-label">Total Meja</span>
                <span class="dc-stat-value amber" x-text="statistik.total_meja ?? 0">0</span>
            </div>
        </div>
        <div class="dc-stat-card">
            <div class="dc-stat-icon green">✅</div>
            <div>
                <span class="dc-stat-label">Meja Kosong</span>
                <span class="dc-stat-value green" x-text="statistik.meja_kosong ?? 0">0</span>
            </div>
        </div>
        <div class="dc-stat-card">
            <div class="dc-stat-icon red">🔴</div>
            <div>
                <span class="dc-stat-label">Meja Terisi</span>
                <span class="dc-stat-value red" x-text="statistik.meja_terisi ?? 0">0</span>
            </div>
        </div>
        <div class="dc-stat-card">
            <div class="dc-stat-icon blue">📋</div>
            <div>
                <span class="dc-stat-label">Antrian Aktif</span>
                <span class="dc-stat-value blue" x-text="statistik.antrian_aktif ?? 0">0</span>
            </div>
        </div>
    </div>

    {{-- ========== MAP PANEL ========== --}}
    <div class="dc-map-panel">
        <div class="dc-map-header">
            <div>
                <h3 class="dc-map-title">🗺️ Peta Tata Letak Meja Cafe</h3>
                <p class="dc-map-subtitle">Klik meja yang <strong style="color:#f59e0b">berwarna</strong> (terisi) untuk mengelola pesanan aktifnya.</p>
            </div>
            <div class="dc-legend">
                <span class="dc-legend-item"><span class="dc-legend-dot green"></span> Kosong</span>
                <span class="dc-legend-item"><span class="dc-legend-dot amber" style="animation:pulse 1.5s infinite"></span> Pending</span>
                <span class="dc-legend-item"><span class="dc-legend-dot blue" style="animation:pulse 1.5s infinite"></span> Diproses</span>
            </div>
        </div>

        {{-- Barista Counter --}}
        <div class="dc-counter-bar">☕ Meja Barista &amp; Dapur Utama</div>

        {{-- Denah Grid --}}
        <div class="dc-grid">
            <template x-for="meja in mejas" :key="meja.id">
                <div
                    class="dc-meja-card"
                    :class="getStatusClass(meja)"
                    :style="'grid-column-start:' + meja.posisi_x + ';grid-row-start:' + meja.posisi_y + ';'"
                    @click="if (meja.status_meja === 'terisi') activeMeja = meja"
                >
                    {{-- Seat dots: Left / Right / Top / Bottom --}}
                    <div class="dc-seats-left">
                        <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        <template x-if="meja.kapasitas >= 6">
                            <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        </template>
                    </div>
                    <div class="dc-seats-right">
                        <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        <template x-if="meja.kapasitas >= 6">
                            <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        </template>
                    </div>
                    <div class="dc-seats-top">
                        <template x-if="meja.kapasitas >= 4">
                            <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        </template>
                        <template x-if="meja.kapasitas >= 6">
                            <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        </template>
                    </div>
                    <div class="dc-seats-bottom">
                        <template x-if="meja.kapasitas >= 4">
                            <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        </template>
                        <template x-if="meja.kapasitas >= 6">
                            <span class="dc-seat-dot" :class="getStatusClass(meja)"></span>
                        </template>
                    </div>

                    {{-- Card top row --}}
                    <div class="dc-meja-top">
                        <span class="dc-meja-label">MEJA</span>
                        <span class="dc-status-badge" :class="getStatusClass(meja)" x-text="meja.status_meja"></span>
                    </div>

                    {{-- Card center: Table number --}}
                    <div class="dc-meja-center">
                        <span class="dc-meja-number" x-text="meja.nomor_meja">00</span>
                        <span class="dc-meja-capacity">Kapasitas: <span x-text="meja.kapasitas"></span> Pax</span>
                    </div>

                    {{-- Card footer: queue or ready --}}
                    <div class="dc-meja-footer">
                        <template x-if="meja.status_meja === 'terisi'">
                            <div class="dc-meja-antrian" :class="meja.status_transaksi">
                                <span class="dc-meja-antrian-num">
                                    <span class="dc-meja-antrian-dot" :class="meja.status_transaksi"></span>
                                    <span x-text="'#' + meja.nomor_antrian"></span>
                                </span>
                                <span class="dc-meja-antrian-name" x-text="meja.pelanggan"></span>
                            </div>
                        </template>
                        <template x-if="meja.status_meja === 'kosong'">
                            <span class="dc-meja-ready">Ready</span>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- ========== MODAL ========== --}}
    <div x-show="activeMeja" class="dc-modal-overlay" style="display:none;" @keydown.escape.window="closeModal">
        {{-- Backdrop --}}
        <div style="position:absolute;inset:0;" @click="closeModal"></div>

        {{-- Modal Card --}}
        <div class="dc-modal-card" @click.stop style="position:relative;">

            {{-- Modal Head --}}
            <div class="dc-modal-head">
                <div>
                    <p class="dc-modal-eyebrow">Manajemen Transaksi</p>
                    <h3 class="dc-modal-title" x-text="'Meja ' + (activeMeja?.nomor_meja ?? '')"></h3>
                </div>
                <button class="dc-modal-close" @click="closeModal">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="dc-modal-body">

                {{-- Receipt info box --}}
                <div class="dc-receipt-box">
                    <div class="dc-receipt-row">
                        <div>
                            <span class="dc-receipt-eyebrow">Nomor Antrian</span>
                            <span class="dc-receipt-antrian" x-text="'#' + (activeMeja?.nomor_antrian ?? '')"></span>
                        </div>
                        <div style="text-align:right;">
                            <span class="dc-receipt-eyebrow">Status</span>
                            <template x-if="activeMeja?.status_transaksi === 'pending'">
                                <span class="dc-status-pill pending">⏳ Pending</span>
                            </template>
                            <template x-if="activeMeja?.status_transaksi === 'diproses'">
                                <span class="dc-status-pill diproses">🔄 Diproses</span>
                            </template>
                        </div>
                    </div>
                    <div class="dc-receipt-meta">
                        <span>Pelanggan</span>
                        <strong x-text="activeMeja?.pelanggan ?? '-'"></strong>
                    </div>
                </div>

                {{-- Items list --}}
                <div class="dc-items-box">
                    <div class="dc-items-header">Rincian Menu Yang Dipesan</div>
                    <div class="dc-items-list">
                        <template x-for="item in activeMeja?.items ?? []" :key="item.nama_produk">
                            <div class="dc-item-row">
                                <div>
                                    <div class="dc-item-name" x-text="item.nama_produk"></div>
                                    <template x-if="item.catatan_item">
                                        <div class="dc-item-note" x-text="'Catatan: ' + item.catatan_item"></div>
                                    </template>
                                </div>
                                <span class="dc-item-qty" x-text="'x' + item.jumlah"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="dc-modal-footer">
                <div class="dc-total-row">
                    <span class="dc-total-label">Total Pembayaran</span>
                    <span class="dc-total-amount" x-text="'Rp ' + parseInt(activeMeja?.total_harga ?? 0).toLocaleString('id-ID')"></span>
                </div>
                <div class="dc-action-row" :style="!activeMeja?.transaksi_id ? 'grid-template-columns: 1fr;' : ''">
                    <template x-if="activeMeja?.transaksi_id">
                        <div style="display: contents;">
                            <template x-if="activeMeja?.status_transaksi === 'pending'">
                                <button class="dc-btn dc-btn-process"
                                    @click="$wire.prosesTransaksi(activeMeja.transaksi_id); closeModal();">
                                    🔄 Mulai Proses
                                </button>
                            </template>
                            <template x-if="activeMeja?.status_transaksi === 'diproses'">
                                <button class="dc-btn dc-btn-done"
                                    @click="$wire.selesaiTransaksi(activeMeja.transaksi_id); closeModal();">
                                    ✅ Selesaikan
                                </button>
                            </template>
                            <button class="dc-btn dc-btn-cancel"
                                @click="if (confirm('Batalkan pesanan antrian #' + activeMeja.nomor_antrian + '?')) { $wire.batalkanTransaksi(activeMeja.transaksi_id); closeModal(); }">
                                ❌ Batalkan
                            </button>
                        </div>
                    </template>
                    <template x-if="!activeMeja?.transaksi_id">
                        <button class="dc-btn dc-btn-done"
                            @click="if (confirm('Kosongkan status meja ' + activeMeja.nomor_meja + '?')) { $wire.kosongkanMeja(activeMeja.id); closeModal(); }">
                            🪑 Kosongkan Meja
                        </button>
                    </template>
                </div>
            </div>

        </div>
    </div>

</div>
</x-filament-panels::page>
