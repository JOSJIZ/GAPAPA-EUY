<?php
// Tab yang terbuka saat halaman dimuat: kalau login gagal, buka tab Petugas
$tabAwal = session()->getFlashdata('error') ? 'petugas' : 'pasien';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rumah Sakit</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --monitor: #062f3a;       /* layar monitor pasien */
            --monitor-2: #0a4152;
            --sinyal: #3ee6c3;        /* garis detak jantung */
            --teal: #0f8f7e;
            --biru: #1d6fc4;
            --kertas: #f3f7f6;
            --putih: #ffffff;
            --teks: #12262d;
            --redup: #5d7580;
            --garis: #cddcd9;
            --merah: #c8372d;
            --mono: "JetBrains Mono", ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace;
            --sans: "IBM Plex Sans", "Segoe UI", Arial, sans-serif;
            --aksen: var(--teal);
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
            display: flex;
            flex-direction: column;
        }

        .wrap {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 40px 16px 24px;
            flex: 1;
        }

        /* ===== BINGKAI UTAMA: MONITOR + FORM ===== */
        .shell {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: var(--putih);
            border: 1px solid var(--garis);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 1px 0 #fff inset, 0 24px 60px -20px rgba(6, 47, 58, 0.35);
        }

        /* ===== HERO = PANEL MONITOR ===== */
        .hero {
            position: relative;
            overflow: hidden;
            color: #e6fbf6;
            padding: 44px 40px 40px;
            display: flex;
            flex-direction: column;
            background:
                linear-gradient(rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 100% 28px,
                linear-gradient(90deg, rgba(62,230,195,0.07) 1px, transparent 1px) 0 0 / 28px 100%,
                linear-gradient(160deg, var(--monitor-2), var(--monitor) 70%);
        }

        .bar-atas {
            display: flex; align-items: center; gap: 8px;
            font-family: var(--mono);
            font-size: 0.74rem;
            color: rgba(230,251,246,0.6);
            margin-bottom: 40px;
        }
        .lampu {
            width: 9px; height: 9px; border-radius: 50%;
            background: var(--sinyal);
            box-shadow: 0 0 0 4px rgba(62,230,195,0.18);
            animation: kedip 1.6s ease-in-out infinite;
        }
        @keyframes kedip { 50% { opacity: 0.35; } }

        .logo {
            width: 64px; height: 64px;
            display: grid; place-items: center;
            border: 1.5px solid rgba(62,230,195,0.55);
            border-radius: 16px;
            background: rgba(62,230,195,0.08);
            margin-bottom: 22px;
        }
        .logo svg { width: 34px; height: 34px; }

        .hero h1 {
            font-size: clamp(2rem, 4.6vw, 2.9rem);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -0.02em;
        }
        .hero p { margin-top: 12px; max-width: 34ch; color: rgba(230,251,246,0.8); line-height: 1.6; }

        /* Garis detak jantung: satu-satunya animasi utama */
        .ekg { width: 100%; max-width: 360px; height: 64px; margin: 28px 0 8px; display: block; overflow: visible; }
        .ekg path {
            fill: none; stroke: var(--sinyal); stroke-width: 2.4;
            stroke-linecap: round; stroke-linejoin: round;
            stroke-dasharray: 460; stroke-dashoffset: 460;
            filter: drop-shadow(0 0 6px rgba(62,230,195,0.7));
            animation: gambar 3.2s linear infinite;
        }
        @keyframes gambar { to { stroke-dashoffset: -460; } }

        /* Daftar status ala log terminal */
        .chips { margin-top: auto; padding-top: 28px; display: grid; gap: 8px; font-family: var(--mono); font-size: 0.82rem; }
        .chip {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px;
            color: #e6fbf6;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(62,230,195,0.22);
            border-radius: 8px;
        }
        .chip b { color: var(--sinyal); font-weight: 700; }

        /* ===== SISI FORM ===== */
        .container { padding: 36px 36px 34px; display: flex; flex-direction: column; justify-content: center; }

        .card { position: relative; --aksen: var(--teal); transition: --aksen 0.3s; }
        .card.is-petugas { --aksen: var(--biru); }

        /* ===== PILIHAN PASIEN / PETUGAS: tab ala editor kode ===== */
        .switch {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            margin: 0 0 26px;
            border-bottom: 1px solid var(--garis);
        }
        .switch .pil {
            position: absolute;
            left: 0; bottom: -1px;
            width: 50%; height: 3px;
            border-radius: 3px 3px 0 0;
            background: var(--teal);
            transition: transform 0.4s cubic-bezier(.4, 0, .2, 1), background 0.4s;
        }
        .card.is-petugas .pil { transform: translateX(100%); background: var(--biru); }
        .switch button {
            position: relative; z-index: 1;
            padding: 12px 8px 14px;
            font-family: var(--mono);
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--redup);
            background: transparent;
            border: none;
            cursor: pointer;
            transition: color 0.3s, background 0.3s;
        }
        .switch button:hover { background: rgba(15,143,126,0.05); }
        .switch button[aria-selected="true"] { color: var(--teks); font-weight: 700; }
        .switch button:focus-visible { outline: 3px solid rgba(29,111,196,0.45); outline-offset: -3px; }

        /* ===== PANEL YANG BERGESER ===== */
        .viewport { overflow: hidden; transition: height 0.4s cubic-bezier(.4, 0, .2, 1); }
        .track {
            display: flex;
            align-items: flex-start;
            width: 200%;
            transition: transform 0.4s cubic-bezier(.4, 0, .2, 1);
        }
        .card.is-petugas .track { transform: translateX(-50%); }
        .panel { width: 50%; padding: 4px 4px 0; }
        .panel.petugas { --aksen: var(--biru); }
        .panel:not(.petugas) { --aksen: var(--teal); }

        .card-head { display: flex; align-items: center; gap: 14px; margin-bottom: 22px; }
        .badge {
            width: 46px; height: 46px;
            display: grid; place-items: center;
            font-size: 1.3rem;
            border-radius: 12px;
            border: 1.5px solid var(--aksen);
            background: color-mix(in srgb, var(--aksen) 9%, #fff);
        }
        .card h2 { font-size: 1.2rem; font-weight: 700; letter-spacing: -0.01em; }
        .card .sub { color: var(--redup); font-size: 0.85rem; margin-top: 2px; }

        /* ===== INPUT ===== */
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 0.84rem; font-weight: 600; color: var(--teks); margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap .icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 0.95rem;
            pointer-events: none;
        }
        input, select {
            width: 100%;
            padding: 12px 14px 12px 42px;
            font-family: var(--mono);
            font-size: 0.9rem;
            color: var(--teks);
            background: var(--kertas);
            border: 1.5px solid var(--garis);
            border-radius: 10px;
            transition: 0.2s;
        }
        input::placeholder { color: #8ea1a9; }
        input:focus, select:focus {
            outline: none;
            background: #fff;
            border-color: var(--aksen);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--aksen) 18%, transparent);
        }

        .toggle-pw {
            position: absolute; right: 8px; top: 50%;
            transform: translateY(-50%);
            padding: 6px 10px;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .toggle-pw:hover { background: #e7efed; }
        .toggle-pw:focus-visible { outline: 3px solid rgba(29,111,196,0.45); }
        #password { padding-right: 52px; }

        /* ===== TOMBOL KIRIM ===== */
        button[type="submit"] {
            width: 100%;
            margin-top: 8px;
            padding: 14px;
            font-family: var(--mono);
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            background: var(--aksen);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 0 color-mix(in srgb, var(--aksen) 60%, #000);
            transition: transform 0.12s, box-shadow 0.12s, filter 0.2s;
        }
        button[type="submit"]:hover { filter: brightness(1.08); }
        button[type="submit"]:active { transform: translateY(3px); box-shadow: 0 1px 0 color-mix(in srgb, var(--aksen) 60%, #000); }
        button[type="submit"]:focus-visible { outline: 3px solid rgba(29,111,196,0.45); outline-offset: 3px; }

        /* ===== PESAN ERROR ===== */
        .alert {
            margin: 0 0 20px;
            padding: 14px 18px;
            font-family: var(--mono);
            font-size: 0.86rem;
            color: #7f1d17;
            background: #fdf0ee;
            border: 1px solid #f1c3be;
            border-left: 5px solid var(--merah);
            border-radius: 10px;
        }
        .alert ul { margin-left: 20px; }

        footer { text-align: center; padding: 0 16px 28px; font-family: var(--mono); font-size: 0.76rem; color: var(--redup); }

        @media (max-width: 820px) {
            .shell { grid-template-columns: 1fr; }
            .hero { padding: 30px 24px 28px; }
            .bar-atas { margin-bottom: 24px; }
            .container { padding: 28px 20px 26px; }
            .chips { padding-top: 20px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .ekg path { stroke-dashoffset: 0; }
        }
    </style>
</head>
<body>

    <div class="wrap">

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="shell">

            <!-- PANEL MONITOR -->
            <section class="hero">
                <div class="bar-atas"><span class="lampu"></span>sistem aktif</div>

                <div class="logo">
                    <svg viewBox="0 0 48 48"><path fill="#3ee6c3" d="M19 4h10a2 2 0 0 1 2 2v13h13a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H31v13a2 2 0 0 1-2 2H19a2 2 0 0 1-2-2V31H4a2 2 0 0 1-2-2V19a2 2 0 0 1 2-2h13V6a2 2 0 0 1 2-2z"/></svg>
                </div>
                <h1>Rumah Sakit</h1>
                <p>Melayani dengan sepenuh hati, sehat bersama kita</p>

                <svg class="ekg" viewBox="0 0 260 44">
                    <path d="M0 22 H80 L90 22 L98 4 L108 40 L118 14 L124 22 H260"/>
                </svg>

                <div class="chips">
                    <span class="chip"><b>✓</b> ⚡ Pelayanan Cepat</span>
                    <span class="chip"><b>✓</b> 🔒 Data Aman</span>
                    <span class="chip"><b>✓</b> 🩺 Petugas Profesional</span>
                </div>
            </section>

            <!-- SISI FORM -->
            <div class="container">
                <div class="card <?= $tabAwal === 'petugas' ? 'is-petugas' : '' ?>" id="kartu">

                    <!-- PILIHAN: PASIEN / PETUGAS -->
                    <div class="switch" role="tablist" aria-label="Pilih jenis akses">
                        <span class="pil"></span>
                        <button type="button" role="tab" id="tab-pasien" data-tab="pasien"
                                aria-controls="panel-pasien" aria-selected="<?= $tabAwal === 'pasien' ? 'true' : 'false' ?>">
                            Pasien
                        </button>
                        <button type="button" role="tab" id="tab-petugas" data-tab="petugas"
                                aria-controls="panel-petugas" aria-selected="<?= $tabAwal === 'petugas' ? 'true' : 'false' ?>">
                            Petugas
                        </button>
                    </div>

                    <div class="viewport" id="viewport">
                        <div class="track">

                            <!-- PANEL 1: PASIEN -->
                            <div class="panel" id="panel-pasien" role="tabpanel" aria-labelledby="tab-pasien">
                                <div class="card-head">
                                    <div class="badge">📝</div>
                                    <div>
                                        <h2>Pendaftaran Pasien</h2>
                                        <p class="sub">Isi data dengan lengkap dan benar</p>
                                    </div>
                                </div>
                                <form action="<?= base_url('daftar/store') ?>" method="post">
                                    <?= csrf_field() ?>

                                    <div class="field">
                                        <label for="nama">Nama</label>
                                        <div class="input-wrap">
                                            <span class="icon">👤</span>
                                            <input type="text" id="nama" name="nama" placeholder="Nama lengkap" value="<?= esc(old('nama')) ?>" required>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label for="no_telp">No. Telepon</label>
                                        <div class="input-wrap">
                                            <span class="icon">📞</span>
                                            <input type="text" id="no_telp" name="no_telp" placeholder="08xxxxxxxxxx" value="<?= esc(old('no_telp')) ?>" required>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label for="usia">Usia</label>
                                        <div class="input-wrap">
                                            <span class="icon">🎂</span>
                                            <input type="number" id="usia" name="usia" min="0" max="150" placeholder="Usia (tahun)" value="<?= esc(old('usia')) ?>" required>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label for="rujukan">Rujukan</label>
                                        <div class="input-wrap">
                                            <span class="icon">📄</span>
                                            <select id="rujukan" name="rujukan" required>
                                                <option value="tidak" <?= old('rujukan') === 'tidak' ? 'selected' : '' ?>>Tidak</option>
                                                <option value="ya" <?= old('rujukan') === 'ya' ? 'selected' : '' ?>>Ya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <button type="submit">Daftar Sekarang</button>
                                </form>
                            </div>

                            <!-- PANEL 2: PETUGAS -->
                            <div class="panel petugas" id="panel-petugas" role="tabpanel" aria-labelledby="tab-petugas">
                                <div class="card-head">
                                    <div class="badge">🔐</div>
                                    <div>
                                        <h2>Login Petugas</h2>
                                        <p class="sub">Khusus petugas rumah sakit</p>
                                    </div>
                                </div>
                                <form action="<?= base_url('login') ?>" method="post">
                                    <?= csrf_field() ?>

                                    <div class="field">
                                        <label for="username">Username</label>
                                        <div class="input-wrap">
                                            <span class="icon">🧑‍⚕️</span>
                                            <input type="text" id="username" name="username" placeholder="Username" required>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label for="password">Password</label>
                                        <div class="input-wrap">
                                            <span class="icon">🔑</span>
                                            <input type="password" id="password" name="password" placeholder="Password" required>
                                            <button type="button" class="toggle-pw" onclick="lihatPassword()" aria-label="Tampilkan password">👁️</button>
                                        </div>
                                    </div>
                                    <button type="submit">Login</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer>© <?= date('Y') ?> Rumah Sakit. Semua hak dilindungi.</footer>

    <script>
        var kartu    = document.getElementById('kartu');
        var viewport = document.getElementById('viewport');
        var tabs     = document.querySelectorAll('.switch button');
        var panels   = {
            pasien:  document.getElementById('panel-pasien'),
            petugas: document.getElementById('panel-petugas')
        };

        // Pindah tab: geser panel, ganti warna, sesuaikan tinggi kartu
        function pilihTab(nama) {
            kartu.classList.toggle('is-petugas', nama === 'petugas');

            tabs.forEach(function (t) {
                t.setAttribute('aria-selected', t.dataset.tab === nama ? 'true' : 'false');
            });

            // Panel yang tidak aktif tidak bisa difokus (Tab keyboard) dan disembunyikan dari pembaca layar
            Object.keys(panels).forEach(function (k) {
                if (k === nama) { panels[k].removeAttribute('inert'); }
                else            { panels[k].setAttribute('inert', ''); }
            });

            viewport.style.height = panels[nama].offsetHeight + 'px';
        }

        tabs.forEach(function (t) {
            t.addEventListener('click', function () { pilihTab(t.dataset.tab); });
        });

        // Tinggi awal sesuai tab yang terbuka, dan ikut berubah saat layar diubah ukurannya
        function aktif() { return kartu.classList.contains('is-petugas') ? 'petugas' : 'pasien'; }
        pilihTab(aktif());
        window.addEventListener('resize', function () { pilihTab(aktif()); });
        window.addEventListener('load',   function () { pilihTab(aktif()); });

        // Klik ikon mata: ganti tipe input antara "password" dan "text"
        function lihatPassword() {
            var kolom = document.getElementById('password');
            kolom.type = (kolom.type === 'password') ? 'text' : 'password';
        }
    </script>
</body>
</html>