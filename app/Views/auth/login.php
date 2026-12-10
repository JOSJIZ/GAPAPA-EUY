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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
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

        /* ===== HERO ===== */
        .hero {
            position: relative;
            overflow: hidden;
            text-align: center;
            color: #fff;
            padding: 56px 20px 150px;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,0.18), transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(255,255,255,0.12), transparent 45%),
                linear-gradient(135deg, var(--teal-tua) 0%, var(--teal) 40%, var(--biru) 100%);
        }

        .plus {
            position: absolute;
            bottom: -40px;
            width: 28px; height: 28px;
            opacity: 0;
            animation: naik 12s linear infinite;
        }
        .plus::before, .plus::after {
            content: "";
            position: absolute;
            background: rgba(255, 255, 255, 0.55);
            border-radius: 3px;
        }
        .plus::before { left: 11px; top: 0; width: 6px; height: 28px; }
        .plus::after  { top: 11px; left: 0; height: 6px; width: 28px; }
        .plus:nth-child(1) { left: 8%;  animation-delay: 0s;  transform: scale(1.2); }
        .plus:nth-child(2) { left: 25%; animation-delay: -4s; transform: scale(0.7); }
        .plus:nth-child(3) { left: 48%; animation-delay: -8s; transform: scale(1); }
        .plus:nth-child(4) { left: 68%; animation-delay: -2s; transform: scale(0.8); }
        .plus:nth-child(5) { left: 90%; animation-delay: -6s; transform: scale(1.3); }

        @keyframes naik {
            0%   { opacity: 0;   bottom: -40px; }
            15%  { opacity: 0.8; }
            85%  { opacity: 0.8; }
            100% { opacity: 0;   bottom: 110%; }
        }

        .hero > * { position: relative; z-index: 1; }

        .logo {
            width: 84px; height: 84px;
            margin: 0 auto 18px;
            display: grid; place-items: center;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 0 10px rgba(255,255,255,0.2), 0 12px 30px rgba(7, 89, 133, 0.35);
            animation: berdenyut 2.4s ease-in-out infinite;
        }
        .logo svg { width: 46px; height: 46px; }
        @keyframes berdenyut {
            0%, 100% { box-shadow: 0 0 0 8px rgba(255,255,255,0.2), 0 12px 30px rgba(7,89,133,0.35); }
            50%      { box-shadow: 0 0 0 18px rgba(255,255,255,0.08), 0 12px 30px rgba(7,89,133,0.35); }
        }

        .hero h1 { font-size: clamp(2rem, 6vw, 3.2rem); font-weight: 800; letter-spacing: 0.5px; }
        .hero p  { margin-top: 8px; opacity: 0.92; font-size: 1.02rem; }

        .ekg { width: 260px; height: 44px; margin: 16px auto 0; display: block; }
        .ekg path {
            fill: none; stroke: #fff; stroke-width: 2.5;
            stroke-linecap: round; stroke-linejoin: round;
            stroke-dasharray: 320; stroke-dashoffset: 320;
            animation: gambar 2.6s linear infinite;
        }
        @keyframes gambar { to { stroke-dashoffset: -320; } }

        .chips { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 22px; }
        .chip {
            padding: 7px 16px;
            font-size: 0.82rem;
            font-weight: 500;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 999px;
            backdrop-filter: blur(6px);
        }

        .wave { position: absolute; bottom: -1px; left: 0; width: 100%; height: 90px; z-index: 1; }

        /* ===== KARTU TUNGGAL ===== */
        .container {
            position: relative;
            z-index: 2;
            max-width: 460px;
            margin: -90px auto 0;
            padding: 0 16px 40px;
        }

        .card {
            background: #fff;
            border-radius: 24px;
            padding: 28px 28px 30px;
            border: 1px solid var(--garis);
            box-shadow: 0 20px 50px rgba(2, 132, 199, 0.15);
            position: relative;
            overflow: hidden;
            animation: muncul 0.8s ease both;
        }
        @keyframes muncul {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Garis warna di atas kartu: ikut berubah sesuai tab */
        .card::before {
            content: "";
            position: absolute; top: 0; left: 0; right: 0; height: 6px;
            background: linear-gradient(90deg, var(--teal), #2dd4bf);
            transition: background 0.4s;
        }
        .card.is-petugas::before { background: linear-gradient(90deg, var(--biru), #38bdf8); }

        /* ===== PILIHAN PASIEN / PETUGAS (geser) ===== */
        .switch {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 5px;
            margin: 8px 0 24px;
            background: #f1f5f9;
            border-radius: 14px;
        }
        .switch .pil {
            position: absolute;
            top: 5px; bottom: 5px; left: 5px;
            width: calc(50% - 5px);
            border-radius: 10px;
            background: linear-gradient(135deg, var(--teal), #14b8a6);
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.35);
            transition: transform 0.4s cubic-bezier(.4, 0, .2, 1), background 0.4s, box-shadow 0.4s;
        }
        .card.is-petugas .pil {
            transform: translateX(100%);
            background: linear-gradient(135deg, var(--biru), #0ea5e9);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }
        .switch button {
            position: relative;
            z-index: 1;
            padding: 11px 8px;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--redup);
            background: transparent;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: color 0.3s;
        }
        .switch button[aria-selected="true"] { color: #fff; }
        .switch button:focus-visible { outline: 3px solid rgba(2, 132, 199, 0.45); outline-offset: 2px; }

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

        .card-head { display: flex; align-items: center; gap: 14px; margin-bottom: 22px; }
        .badge {
            width: 48px; height: 48px;
            display: grid; place-items: center;
            font-size: 1.4rem;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--mint), #99f6e4);
        }
        .panel.petugas .badge { background: linear-gradient(135deg, var(--langit), #bae6fd); }
        .card h2 { font-size: 1.25rem; font-weight: 700; }
        .card .sub { color: var(--redup); font-size: 0.82rem; }

        /* ===== INPUT ===== */
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap .icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            pointer-events: none;
        }
        input, select {
            width: 100%;
            padding: 13px 14px 13px 42px;
            font-family: inherit;
            font-size: 0.95rem;
            color: var(--teks);
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            transition: 0.25s;
        }
        input::placeholder { color: #94a3b8; }
        input:focus, select:focus {
            outline: none;
            background: #fff;
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.15);
        }
        .panel.petugas input:focus {
            border-color: var(--biru);
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
        }

        .toggle-pw {
            position: absolute; right: 8px; top: 50%;
            transform: translateY(-50%);
            padding: 6px 10px;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }
        .toggle-pw:hover { background: #f1f5f9; }
        #password { padding-right: 52px; }

        /* ===== TOMBOL KIRIM ===== */
        button[type="submit"] {
            position: relative;
            overflow: hidden;
            width: 100%;
            margin-top: 8px;
            padding: 14px;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--teal), #14b8a6);
            box-shadow: 0 10px 24px rgba(13, 148, 136, 0.35);
            transition: 0.3s;
        }
        .panel.petugas button[type="submit"] {
            background: linear-gradient(135deg, var(--biru), #0ea5e9);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.35);
        }
        button[type="submit"]:hover { transform: translateY(-3px); filter: brightness(1.08); }
        button[type="submit"]::after {
            content: "";
            position: absolute; top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.5), transparent);
            transform: skewX(-20deg);
        }
        button[type="submit"]:hover::after { left: 140%; transition: left 0.7s; }

        /* ===== PESAN ERROR ===== */
        .alert {
            position: relative; z-index: 2;
            max-width: 428px;
            margin: -60px auto 24px;
            padding: 14px 20px;
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 6px solid #ef4444;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.15);
        }
        .alert ul { margin-left: 20px; }
        .alert + .container,
        .alert + .alert + .container { margin-top: 0; }

        footer { text-align: center; padding: 0 16px 36px; font-size: 0.8rem; color: var(--redup); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>

    <section class="hero">
        <span class="plus"></span><span class="plus"></span><span class="plus"></span>
        <span class="plus"></span><span class="plus"></span>

        <div class="logo">
            <svg viewBox="0 0 48 48"><path fill="#0d9488" d="M19 4h10a2 2 0 0 1 2 2v13h13a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H31v13a2 2 0 0 1-2 2H19a2 2 0 0 1-2-2V31H4a2 2 0 0 1-2-2V19a2 2 0 0 1 2-2h13V6a2 2 0 0 1 2-2z"/></svg>
        </div>
        <h1>Rumah Sakit</h1>
        <p>Melayani dengan sepenuh hati, sehat bersama kita</p>

        <svg class="ekg" viewBox="0 0 260 44">
            <path d="M0 22 H80 L90 22 L98 4 L108 40 L118 14 L124 22 H260"/>
        </svg>

        <div class="chips">
            <span class="chip">⚡ Pelayanan Cepat</span>
            <span class="chip">🔒 Data Aman</span>
            <span class="chip">🩺 Petugas Profesional</span>
        </div>

        <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none">
            <path fill="#f0f9ff" d="M0 40 C240 90 480 0 720 40 C960 80 1200 10 1440 50 V90 H0 Z"/>
        </svg>
    </section>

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