<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="15">
    <title>Antrian Saya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ===== 1. PALET WARNA (sama dengan halaman pendaftaran) ===== */
        :root {
            --teal: #0d9488;
            --teal-tua: #0f766e;
            --biru: #0284c7;
            --mint: #ccfbf1;
            --langit: #e0f2fe;
            --teks: #0f172a;
            --redup: #64748b;
            --garis: #dbeafe;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: "Poppins", "Segoe UI", Arial, sans-serif;
            color: var(--teks);
            background: #f0f9ff;
            min-height: 100vh;
        }

        /* ===== 2. HERO ===== */
        .hero {
            position: relative;
            overflow: hidden;
            text-align: center;
            color: #fff;
            padding: 44px 20px 130px;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,0.18), transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(255,255,255,0.12), transparent 45%),
                linear-gradient(135deg, var(--teal-tua) 0%, var(--teal) 40%, var(--biru) 100%);
        }
        .hero > * { position: relative; z-index: 1; }

        /* Tanda plus melayang */
        .plus {
            position: absolute; bottom: -40px;
            width: 28px; height: 28px;
            opacity: 0;
            animation: naik 12s linear infinite;
        }
        .plus::before, .plus::after {
            content: ""; position: absolute;
            background: rgba(255,255,255,0.55);
            border-radius: 3px;
        }
        .plus::before { left: 11px; top: 0; width: 6px; height: 28px; }
        .plus::after  { top: 11px; left: 0; height: 6px; width: 28px; }
        .plus:nth-child(1) { left: 8%;  animation-delay: 0s;  transform: scale(1.2); }
        .plus:nth-child(2) { left: 30%; animation-delay: -4s; transform: scale(0.7); }
        .plus:nth-child(3) { left: 55%; animation-delay: -8s; transform: scale(1); }
        .plus:nth-child(4) { left: 90%; animation-delay: -6s; transform: scale(1.3); }
        @keyframes naik {
            0%   { opacity: 0;   bottom: -40px; }
            15%  { opacity: 0.8; }
            85%  { opacity: 0.8; }
            100% { opacity: 0;   bottom: 110%; }
        }

        .hero h2 { font-size: clamp(1.5rem, 5vw, 2rem); font-weight: 700; }
        .hero p  { margin-top: 6px; opacity: 0.92; font-size: 0.95rem; }

        .ekg { width: 220px; height: 38px; margin: 12px auto 0; display: block; }
        .ekg path {
            fill: none; stroke: #fff; stroke-width: 2.5;
            stroke-linecap: round; stroke-linejoin: round;
            stroke-dasharray: 320; stroke-dashoffset: 320;
            animation: gambar 2.6s linear infinite;
        }
        @keyframes gambar { to { stroke-dashoffset: -320; } }

        .wave { position: absolute; bottom: -1px; left: 0; width: 100%; height: 80px; z-index: 1; }

        /* ===== 3. KARTU UTAMA ===== */
        .container {
            position: relative; z-index: 2;
            max-width: 480px;
            margin: -80px auto 0;
            padding: 0 16px 30px;
        }

        /* ===== 4. TIKET NOMOR ANTRIAN ===== */
        .tiket {
            position: relative;
            text-align: center;
            padding: 30px 20px 26px;
            border-radius: 24px;
            color: #fff;
            background: linear-gradient(135deg, var(--teal) 0%, var(--biru) 100%);
            box-shadow: 0 20px 50px rgba(2, 132, 199, 0.35);
            animation: muncul 0.8s ease both;
            overflow: hidden;
        }
        /* Dua lubang di sisi tiket */
        .tiket::before, .tiket::after {
            content: "";
            position: absolute; bottom: -14px;
            width: 28px; height: 28px;
            background: #fff;
            border-radius: 50%;
        }
        .tiket::before { left: -14px; }
        .tiket::after  { right: -14px; }

        .tiket .label {
            font-size: 0.85rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            opacity: 0.9;
        }
        /* Nomor antrian besar and berdenyut */
        .tiket h1 {
            margin-top: 6px;
            font-size: clamp(3.2rem, 16vw, 5rem);
            font-weight: 800;
            line-height: 1.1;
            text-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            animation: denyut 2.4s ease-in-out infinite;
        }
        @keyframes denyut {
            0%, 100% { transform: scale(1); }
            50%      { transform: scale(1.06); }
        }

        /* ===== 5. KARTU DATA PASIEN ===== */
        .card {
            margin-top: 22px;
            background: #fff;
            border-radius: 24px;
            padding: 8px 24px;
            border: 1px solid var(--garis);
            box-shadow: 0 20px 50px rgba(2, 132, 199, 0.12);
            animation: muncul 0.8s 0.15s ease both;
        }
        @keyframes muncul {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .baris {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px dashed #cbd5e1;
        }
        .baris:last-child { border-bottom: none; }

        .ikon {
            flex: none;
            width: 42px; height: 42px;
            display: grid; place-items: center;
            font-size: 1.2rem;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--mint), #99f6e4);
        }
        .baris:nth-child(even) .ikon { background: linear-gradient(135deg, var(--langit), #bae6fd); }

        .baris .nama  { font-size: 0.78rem; color: var(--redup); }
        .baris .isi   { font-size: 1.02rem; font-weight: 600; }

        /* ===== 6. LENCANA STATUS (warna otomatis sesuai status) ===== */
        .status {
            display: inline-block;
            margin-top: 2px;
            padding: 4px 14px;
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 999px;
            color: #0369a1;
            background: #e0f2fe;
            border: 1px solid #7dd3fc;
        }
        .status.menunggu  { color: #b45309; background: #fef3c7; border-color: #fcd34d; }
        .status.dipanggil { color: #0f766e; background: #ccfbf1; border-color: #5eead4; animation: kedip 1.2s infinite; }
        .status.selesai   { color: #166534; background: #dcfce7; border-color: #86efac; }
        @keyframes kedip {
            0%, 100% { box-shadow: 0 0 0 0 rgba(13, 148, 136, 0.5); }
            50%      { box-shadow: 0 0 0 10px rgba(13, 148, 136, 0); }
        }

        /* ===== 7. INFO AUTO-REFRESH ===== */
        .info {
            margin-top: 20px;
            text-align: center;
            font-size: 0.8rem;
            color: var(--redup);
        }
        .info .titik {
            display: inline-block;
            width: 9px; height: 9px;
            margin-right: 6px;
            border-radius: 50%;
            background: var(--teal);
            animation: kedip 1.6s infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
        }
    </style>
</head>
<body>

    <section class="hero">
        <span class="plus"></span><span class="plus"></span><span class="plus"></span><span class="plus"></span>
        <h2>🏥 Antrian Saya</h2>
        <p>Pantau nomor dan status antrianmu di sini</p>
        <svg class="ekg" viewBox="0 0 260 44">
            <path d="M0 22 H80 L90 22 L98 4 L108 40 L118 14 L124 22 H260"/>
        </svg>
        <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none">
            <path fill="#f0f9ff" d="M0 40 C240 90 480 0 720 40 C960 80 1200 10 1440 50 V90 H0 Z"/>
        </svg>
    </section>

    <div class="container">

        <!-- Tiket nomor antrian -->
        <div class="tiket">
            <div class="label">Nomor Antrian</div>
            <h1><?= esc($pelanggan['no_antrian']) ?></h1>
        </div>

        <!-- Data pasien -->
        <div class="card">
            <div class="baris">
                <div class="ikon">👤</div>
                <div>
                    <div class="nama">Nama</div>
                    <div class="isi"><?= esc($pelanggan['nama']) ?></div>
                </div>
            </div>
            <div class="baris">
                <div class="ikon">📞</div>
                <div>
                    <div class="nama">No. Telepon</div>
                    <div class="isi"><?= esc($pelanggan['no_telp']) ?></div>
                </div>
            </div>
            <div class="baris">
                <div class="ikon">🎂</div>
                <div>
                    <div class="nama">Usia</div>
                    <div class="isi"><?= esc($pelanggan['usia']) ?> tahun</div>
                </div>
            </div>
            <div class="baris">
                <div class="ikon">📄</div>
                <div>
                    <div class="nama">Rujukan</div>
                    <div class="isi"><?= esc(ucfirst($pelanggan['rujukan'])) ?></div>
                </div>
            </div>
            <div class="baris">
                <div class="ikon">📋</div>
                <div>
                    <div class="nama">Status</div>
                    <!-- class status ikut berubah sesuai isi status (menunggu / dipanggil / selesai) -->
                    <span class="status <?= esc(strtolower($pelanggan['status'])) ?>"><?= esc(ucfirst($pelanggan['status'])) ?></span>
                </div>
            </div>

            <?php if (!empty($pelanggan['hasil_pemeriksaan']) || !empty($pelanggan['kesimpulan']) || !empty($pelanggan['resep'])): ?>
            <div class="baris">
                <div class="ikon">🩺</div>
                <div>
                    <div class="nama">Hasil Pemeriksaan</div>
                    <div class="isi">
                        <?= !empty($pelanggan['hasil_pemeriksaan']) ? nl2br(esc($pelanggan['hasil_pemeriksaan'])) : 'Belum tersedia' ?>
                    </div>
                </div>
            </div>
            <div class="baris">
                <div class="ikon">📝</div>
                <div>
                    <div class="nama">Kesimpulan Dokter</div>
                    <div class="isi">
                        <?= !empty($pelanggan['kesimpulan']) ? nl2br(esc($pelanggan['kesimpulan'])) : 'Belum tersedia' ?>
                    </div>
                </div>
            </div>
            <div class="baris">
                <div class="ikon">💊</div>
                <div>
                    <div class="nama">Resep</div>
                    <div class="isi">
                        <?= !empty($pelanggan['resep']) ? nl2br(esc($pelanggan['resep'])) : 'Belum tersedia' ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <p class="info"><span class="titik"></span>Halaman ini diperbarui otomatis setiap 15 detik.</p>
    </div>

</body>
</html>