<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="15">
    <title>Antrian Saya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        /* ===== 1. PALET WARNA (sama dengan halaman pendaftaran) ===== */
        :root {
            --monitor: #062f3a;
            --monitor-2: #0a4152;
            --sinyal: #3ee6c3;
            --teal: #0f8f7e;
            --biru: #1d6fc4;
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

        .wrap {
            max-width: 540px;
            margin: 0 auto;
            padding: 40px 16px 32px;
        }

        /* ===== TOMBOL KEMBALI ===== */
        .kembali {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding: 9px 16px;
            font-family: var(--mono);
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--monitor);
            text-decoration: none;
            background: var(--putih);
            border: 1.5px solid var(--garis);
            border-radius: 10px;
            transition: border-color .15s, color .15s, transform .15s;
        }
        .kembali:hover {
            color: var(--teal);
            border-color: var(--teal);
            transform: translateX(-2px);
        }

        /* ===== 2. BINGKAI: MONITOR (ATAS) + DATA (BAWAH) ===== */
        .shell {
            background: var(--putih);
            border: 1px solid var(--garis);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 1px 0 #fff inset, 0 24px 60px -20px rgba(6, 47, 58, 0.35);
        }

        /* ===== 3. HERO + TIKET NOMOR ANTRIAN ===== */
        .hero {
            position: relative;
            overflow: hidden;
            text-align: center;
            color: #e6fbf6;
            padding: 30px 24px 34px;
            background:
                linear-gradient(rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 100% 28px,
                linear-gradient(90deg, rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 28px 100%,
                linear-gradient(160deg, var(--monitor-2), var(--monitor) 70%);
        }

        .bar-atas {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            font-family: var(--mono);
            font-size: 0.74rem;
            color: rgba(230,251,246,0.6);
            margin-bottom: 18px;
        }
        .lampu {
            width: 9px; height: 9px; border-radius: 50%;
            background: var(--sinyal);
            box-shadow: 0 0 0 4px rgba(62,230,195,0.18);
            animation: kedip-lampu 1.6s ease-in-out infinite;
        }
        @keyframes kedip-lampu { 50% { opacity: 0.35; } }

        .hero h2 { font-size: clamp(1.4rem, 5vw, 1.8rem); font-weight: 700; letter-spacing: -0.01em; }
        .hero p  { margin-top: 6px; color: rgba(230,251,246,0.8); font-size: 0.92rem; }

        .ekg { width: 100%; max-width: 280px; height: 48px; margin: 18px auto 0; display: block; overflow: visible; }
        .ekg path {
            fill: none; stroke: var(--sinyal); stroke-width: 2.4;
            stroke-linecap: round; stroke-linejoin: round;
            stroke-dasharray: 460; stroke-dashoffset: 460;
            filter: drop-shadow(0 0 6px rgba(62,230,195,0.7));
            animation: gambar 3.2s linear infinite;
        }
        @keyframes gambar { to { stroke-dashoffset: -460; } }

        /* Tiket: layar angka ala monitor */
        .tiket {
            margin-top: 22px;
            padding: 18px 16px 20px;
            border: 1.5px solid rgba(62,230,195,0.5);
            border-radius: 14px;
            background: rgba(2, 20, 26, 0.55);
            box-shadow: inset 0 0 40px rgba(62,230,195,0.08);
        }
        .tiket .label {
            font-family: var(--mono);
            font-size: 0.84rem;
            color: rgba(230,251,246,0.7);
        }
        .tiket h1 {
            margin-top: 4px;
            font-family: var(--mono);
            font-size: clamp(3rem, 15vw, 4.6rem);
            font-weight: 800;
            line-height: 1.1;
            color: var(--sinyal);
            text-shadow: 0 0 22px rgba(62,230,195,0.55);
            animation: denyut 2.4s ease-in-out infinite;
        }
        @keyframes denyut {
            0%, 100% { opacity: 1; }
            50%      { opacity: 0.8; }
        }

        /* ===== 4. DATA PASIEN ===== */
        .card { padding: 6px 26px 10px; }

        .baris {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 0;
            border-bottom: 1px dashed var(--garis);
        }
        .baris:last-child { border-bottom: none; }

        .ikon {
            flex: none;
            width: 42px; height: 42px;
            display: grid; place-items: center;
            font-size: 1.1rem;
            border-radius: 11px;
            border: 1.5px solid var(--teal);
            background: color-mix(in srgb, var(--teal) 9%, #fff);
        }
        .baris:nth-child(even) .ikon {
            border-color: var(--biru);
            background: color-mix(in srgb, var(--biru) 9%, #fff);
        }

        .baris .nama { font-size: 0.78rem; color: var(--redup); }
        .baris .isi  { font-size: 1rem; font-weight: 600; line-height: 1.5; }

        /* ===== 5. LENCANA STATUS (warna otomatis sesuai status) ===== */
        .status {
            display: inline-block;
            margin-top: 3px;
            padding: 4px 14px;
            font-family: var(--mono);
            font-size: 0.86rem;
            font-weight: 700;
            border-radius: 8px;
            color: #0b4f8a;
            background: #e4f0fb;
            border: 1.5px solid #9cc7ee;
        }
        .status.menunggu  { color: #8a4a06; background: #fdf1d8; border-color: #eec269; }
        .status.dipanggil { color: #0a665a; background: #d9f6f0; border-color: #4fd0bb; animation: kedip 1.2s infinite; }
        .status.selesai   { color: #17602f; background: #e0f5e6; border-color: #7fcf97; }
        @keyframes kedip {
            0%, 100% { box-shadow: 0 0 0 0 rgba(15, 143, 126, 0.5); }
            50%      { box-shadow: 0 0 0 10px rgba(15, 143, 126, 0); }
        }

        /* ===== 6. INFO AUTO-REFRESH ===== */
        .info {
            margin-top: 20px;
            text-align: center;
            font-family: var(--mono);
            font-size: 0.78rem;
            color: var(--redup);
        }
        .info .titik {
            display: inline-block;
            width: 9px; height: 9px;
            margin-right: 8px;
            border-radius: 50%;
            background: var(--teal);
            animation: kedip-lampu 1.6s infinite;
        }

        @media (max-width: 420px) {
            .card { padding: 4px 18px 8px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
            .ekg path { stroke-dashoffset: 0; }
        }
    </style>
</head>
<body>

    <div class="wrap">

        <!-- Tombol kembali ke halaman login -->
        <a href="<?= base_url('login') ?>" class="kembali">← Kembali</a>

        <div class="shell">

            <section class="hero">
                <div class="bar-atas"><span class="lampu"></span>sistem aktif</div>
                <h2>🏥 Antrian Saya</h2>
                <p>Pantau nomor dan status antrianmu di sini</p>
                <svg class="ekg" viewBox="0 0 260 44">
                    <path d="M0 22 H80 L90 22 L98 4 L108 40 L118 14 L124 22 H260"/>
                </svg>

                <!-- Tiket nomor antrian -->
                <div class="tiket">
                    <div class="label">Nomor Antrian</div>
                    <h1><?= esc($pelanggan['no_antrian']) ?></h1>
                </div>
            </section>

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
        </div>

        <p class="info"><span class="titik"></span>Halaman ini diperbarui otomatis setiap 15 detik.</p>
    </div>

</body>
</html>