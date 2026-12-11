<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --monitor: #062f3a;
        --monitor-2: #0a4152;
        --sinyal: #3ee6c3;
        --teal: #0f8f7e;
        --biru: #1d6fc4;
        --kuning: #b9770e;
        --hijau: #1f8a4c;
        --merah: #c8372d;
        --kertas: #f3f7f6;
        --putih: #ffffff;
        --teks: #12262d;
        --redup: #5d7580;
        --garis: #cddcd9;
        --mono: "JetBrains Mono", ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace;
        --sans: "IBM Plex Sans", "Segoe UI", Arial, sans-serif;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: var(--sans);
        color: var(--teks);
        background:
            linear-gradient(var(--garis) 1px, transparent 1px) 0 0 / 100% 32px,
            linear-gradient(90deg, var(--garis) 1px, transparent 1px) 0 0 / 32px 100%,
            var(--kertas);
        background-blend-mode: soft-light, soft-light, normal;
        min-height: 100vh;
    }

    /* ===== HEADER = BAR MONITOR ===== */
    header {
        position: relative;
        overflow: hidden;
        color: #e6fbf6;
        background:
            linear-gradient(rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 100% 28px,
            linear-gradient(90deg, rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 28px 100%,
            linear-gradient(160deg, var(--monitor-2), var(--monitor) 70%);
        border-bottom: 3px solid var(--sinyal);
    }
    .head-in {
        position: relative; z-index: 1;
        max-width: 1100px;
        margin: 0 auto;
        padding: 20px 20px;
        display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
    }
    .brand { display: flex; align-items: center; gap: 14px; }
    .logo {
        width: 48px; height: 48px;
        display: grid; place-items: center;
        border: 1.5px solid rgba(62,230,195,0.55);
        border-radius: 13px;
        background: rgba(62,230,195,0.08);
    }
    .logo svg { width: 26px; height: 26px; }
    .brand b { font-size: 1.1rem; font-weight: 700; letter-spacing: -0.01em; }
    .brand small { display: block; margin-top: 2px; font-family: var(--mono); font-size: 0.74rem; color: rgba(230,251,246,0.65); }

    .ekg-head { flex: 1; min-width: 120px; height: 36px; opacity: 0.9; overflow: visible; }
    .ekg-head path {
        fill: none; stroke: var(--sinyal); stroke-width: 2.2;
        stroke-linecap: round; stroke-linejoin: round;
        stroke-dasharray: 460; stroke-dashoffset: 460;
        filter: drop-shadow(0 0 5px rgba(62,230,195,0.7));
        animation: gambar 3.2s linear infinite;
    }
    @keyframes gambar { to { stroke-dashoffset: -460; } }

    .jam {
        font-family: var(--mono);
        font-size: 0.88rem;
        padding: 8px 12px;
        border: 1px solid rgba(62,230,195,0.3);
        border-radius: 8px;
        background: rgba(2,20,26,0.45);
        color: var(--sinyal);
        display: flex; align-items: center; gap: 8px;
    }
    .lampu {
        width: 8px; height: 8px; border-radius: 50%;
        background: var(--sinyal);
        box-shadow: 0 0 0 4px rgba(62,230,195,0.18);
        animation: kedip 1.6s ease-in-out infinite;
    }
    @keyframes kedip { 50% { opacity: 0.35; } }

    .logout {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 9px 16px;
        font-family: var(--mono); font-size: 0.86rem; font-weight: 700;
        color: #e6fbf6; text-decoration: none;
        border: 1.5px solid rgba(230,251,246,0.4);
        border-radius: 10px;
        transition: 0.2s;
    }
    .logout:hover { background: var(--merah); border-color: var(--merah); color: #fff; }
    .logout:focus-visible { outline: 3px solid rgba(62,230,195,0.6); outline-offset: 2px; }

    /* ===== ISI ===== */
    .wrap { max-width: 1100px; margin: 0 auto; padding: 28px 20px 48px; }

    .alert {
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 20px; padding: 14px 18px;
        font-family: var(--mono); font-size: 0.86rem;
        border-radius: 10px; border: 1px solid;
        border-left-width: 5px;
    }
    .alert.success { color: #14532d; background: #ecf8f0; border-color: #b6e2c4; border-left-color: var(--hijau); }
    .alert.error   { color: #7f1d17; background: #fdf0ee; border-color: #f1c3be; border-left-color: var(--merah); }

    .toolbar { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
    .toolbar h2 { font-size: 1.5rem; font-weight: 700; letter-spacing: -0.02em; }
    .toolbar p  { margin-top: 4px; color: var(--redup); font-size: 0.92rem; }
    .toolbar .total {
        font-family: var(--mono); font-size: 0.8rem; color: var(--redup);
        padding: 7px 12px; background: var(--putih);
        border: 1px solid var(--garis); border-radius: 8px;
    }
    .toolbar .total b { color: var(--teks); }

    /* ===== KARTU STATISTIK (monitor tanda vital) ===== */
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
    .stats .card {
        position: relative;
        display: grid; grid-template-columns: 1fr auto; align-items: center; column-gap: 12px;
        padding: 20px 20px 22px;
        color: #e6fbf6;
        border-radius: 14px;
        border: 1px solid rgba(255,255,255,0.08);
        background:
            linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px) 0 0 / 100% 24px,
            linear-gradient(160deg, var(--monitor-2), var(--monitor));
        box-shadow: 0 18px 40px -22px rgba(6,47,58,0.7);
        overflow: hidden;
        --w: var(--sinyal);
    }
    .stats .card.menunggu  { --w: #f5b84a; }
    .stats .card.diperiksa { --w: #5db4ff; }
    .stats .card.selesai   { --w: #4ee08a; }
    .stats .card .ikon-stat {
        grid-row: 1 / span 2; grid-column: 2;
        width: 46px; height: 46px; display: grid; place-items: center;
        font-size: 1.3rem; color: var(--w);
        border: 1.5px solid var(--w); border-radius: 12px;
        background: color-mix(in srgb, var(--w) 12%, transparent);
    }
    .stats .number {
        font-family: var(--mono); font-size: 2.6rem; font-weight: 800; line-height: 1;
        color: var(--w);
        text-shadow: 0 0 18px color-mix(in srgb, var(--w) 55%, transparent);
    }
    .stats .nama-stat { margin-top: 6px; font-size: 0.9rem; color: rgba(230,251,246,0.8); }
    .stats .bar {
        grid-column: 1 / -1;
        margin-top: 16px; height: 5px; border-radius: 5px;
        background: rgba(255,255,255,0.12); overflow: hidden;
    }
    .stats .bar i { display: block; height: 100%; background: var(--w); border-radius: 5px; box-shadow: 0 0 10px var(--w); }

    /* ===== PANEL + TABEL ===== */
    .panel {
        background: var(--putih);
        border: 1px solid var(--garis);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 0 #fff inset, 0 24px 60px -30px rgba(6,47,58,0.35);
    }
    .panel > h2 {
        display: flex; align-items: center; gap: 10px;
        padding: 18px 22px;
        font-size: 1.05rem; font-weight: 700;
        border-bottom: 1px solid var(--garis);
        background: linear-gradient(180deg, #fbfdfc, #f1f6f5);
    }
    .panel > h2 i { color: var(--teal); }

    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 640px; }
    th {
        padding: 12px 22px; text-align: left;
        font-size: 0.8rem; font-weight: 600; color: var(--redup);
        background: var(--kertas);
        border-bottom: 1px solid var(--garis);
    }
    td { padding: 14px 22px; border-bottom: 1px dashed var(--garis); font-size: 0.95rem; vertical-align: middle; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr { transition: background 0.15s; }
    tbody tr:hover { background: #eef6f4; }

    td b {
        display: inline-block; min-width: 52px; text-align: center;
        font-family: var(--mono); font-weight: 800; font-size: 0.95rem;
        padding: 5px 10px; color: var(--monitor);
        background: #dff5f0; border: 1.5px solid var(--teal); border-radius: 8px;
    }
    td:nth-child(3) { font-family: var(--mono); color: var(--redup); }
    td:nth-child(2) { font-weight: 600; }

    /* ===== LENCANA STATUS ===== */
    .badge {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 4px 12px;
        font-family: var(--mono); font-size: 0.8rem; font-weight: 700;
        border-radius: 8px; border: 1.5px solid #9cc7ee;
        color: #0b4f8a; background: #e4f0fb;
    }
    .badge::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .badge.menunggu  { color: #8a4a06; background: #fdf1d8; border-color: #eec269; }
    .badge.diperiksa { color: #0b4f8a; background: #e4f0fb; border-color: #9cc7ee; }
    .badge.dipanggil { color: #0a665a; background: #d9f6f0; border-color: #4fd0bb; }
    .badge.selesai   { color: #17602f; background: #e0f5e6; border-color: #7fcf97; }

    /* ===== TOMBOL ===== */
    button {
        font-family: var(--mono); font-size: 0.86rem; font-weight: 700;
        padding: 9px 14px; color: #fff; background: var(--teal);
        border: none; border-radius: 9px; cursor: pointer;
        box-shadow: 0 3px 0 #0a5f53;
        transition: transform 0.12s, box-shadow 0.12s, filter 0.2s;
    }
    button:hover { filter: brightness(1.08); }
    button:active { transform: translateY(2px); box-shadow: 0 1px 0 #0a5f53; }
    button:focus-visible, select:focus-visible { outline: 3px solid rgba(29,111,196,0.45); outline-offset: 2px; }
    td button::before { font-family: "bootstrap-icons"; content: "\f4d7"; margin-right: 7px; font-weight: 400; }

    /* ===== MODAL ===== */
    dialog.modal {
        width: min(460px, calc(100% - 32px));
        margin: auto; padding: 0;
        border: 1px solid var(--garis); border-radius: 16px;
        overflow: hidden; color: var(--teks);
        box-shadow: 0 40px 90px -20px rgba(6,47,58,0.6);
    }
    dialog.modal[open] { animation: buka 0.25s cubic-bezier(.2,.8,.2,1); }
    dialog.modal::backdrop { background: rgba(4,28,36,0.6); backdrop-filter: blur(4px); }
    @keyframes buka { from { opacity: 0; transform: translateY(16px) scale(0.97); } to { opacity: 1; transform: none; } }

    .modal-head {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 18px 22px; color: #e6fbf6;
        border-bottom: 3px solid var(--sinyal);
        background:
            linear-gradient(rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 100% 24px,
            linear-gradient(160deg, var(--monitor-2), var(--monitor));
    }
    .modal-head h3 { font-size: 1.05rem; font-weight: 700; }
    .modal-x {
        width: 34px; height: 34px; padding: 0; font-size: 1.4rem; line-height: 1;
        color: #e6fbf6; background: transparent;
        border: 1.5px solid rgba(230,251,246,0.35); box-shadow: none;
    }
    .modal-x:hover { background: var(--merah); border-color: var(--merah); }

    .modal-body { padding: 22px 22px 8px; }
    .modal-body label { display: block; margin: 0 0 6px; font-size: 0.84rem; font-weight: 600; }
    .modal-body select {
        width: 100%; margin-bottom: 16px; padding: 12px 14px;
        font-family: var(--mono); font-size: 0.9rem; color: var(--teks);
        background: var(--kertas); border: 1.5px solid var(--garis); border-radius: 10px;
        transition: 0.2s;
    }
    .modal-body select:focus { outline: none; background: #fff; border-color: var(--teal); box-shadow: 0 0 0 4px rgba(15,143,126,0.18); }

    .modal-foot {
        display: flex; justify-content: flex-end; gap: 10px;
        padding: 16px 22px 20px; background: var(--kertas);
        border-top: 1px solid var(--garis);
    }
    .btn-garis { color: var(--teks); background: #fff; border: 1.5px solid var(--garis); box-shadow: none; }
    .btn-garis:hover { background: #eef3f2; }

    @media (max-width: 760px) {
        .stats { grid-template-columns: 1fr; }
        .ekg-head { display: none; }
        .head-in { justify-content: space-between; }
        .toolbar { flex-direction: column; align-items: flex-start; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
        .ekg-head path { stroke-dashoffset: 0; }
    }
</style>