<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Monitoring Petugas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ===== 1. PALET WARNA (sama dengan halaman lain) ===== */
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
            color: #fff;
            padding: 36px 20px 120px;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,0.18), transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(255,255,255,0.12), transparent 45%),
                linear-gradient(135deg, var(--teal-tua) 0%, var(--teal) 40%, var(--biru) 100%);
        }
        .hero-isi {
            position: relative; z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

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
        .plus:nth-child(1) { left: 6%;  animation-delay: 0s;  transform: scale(1.2); }
        .plus:nth-child(2) { left: 30%; animation-delay: -4s; transform: scale(0.7); }
        .plus:nth-child(3) { left: 60%; animation-delay: -8s; transform: scale(1); }
        .plus:nth-child(4) { left: 92%; animation-delay: -6s; transform: scale(1.3); }
        @keyframes naik {
            0%   { opacity: 0;   bottom: -40px; }
            15%  { opacity: 0.8; }
            85%  { opacity: 0.8; }
            100% { opacity: 0;   bottom: 110%; }
        }

        .judul { display: flex; align-items: center; gap: 16px; }
        .logo {
            flex: none;
            width: 62px; height: 62px;
            display: grid; place-items: center;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 0 8px rgba(255,255,255,0.2), 0 10px 25px rgba(7,89,133,0.35);
        }
        .logo svg { width: 34px; height: 34px; }
        .judul h2 { font-size: clamp(1.3rem, 4vw, 1.9rem); font-weight: 800; }
        .judul p  { font-size: 0.85rem; opacity: 0.9; margin-top: 2px; }

        /* Kotak info petugas + tombol logout */
        .petugas {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 12px 10px 14px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 999px;
            backdrop-filter: blur(8px);
        }
        .avatar {
            width: 40px; height: 40px;
            display: grid; place-items: center;
            font-size: 1.2rem;
            background: #fff;
            border-radius: 50%;
        }
        .petugas .info b { display: block; font-size: 0.92rem; }
        .petugas .info span {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }
        .logout {
            padding: 9px 18px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--teal-tua);
            background: #fff;
            border-radius: 999px;
            transition: 0.25s;
        }
        .logout:hover { background: #fee2e2; color: #b91c1c; transform: translateY(-2px); }

        .wave { position: absolute; bottom: -1px; left: 0; width: 100%; height: 80px; z-index: 1; }

        /* ===== 3. AREA ISI ===== */
        .container {
            position: relative; z-index: 2;
            max-width: 1100px;
            margin: -75px auto 0;
            padding: 0 16px 40px;
        }

        /* Pesan sukses / error */
        .alert {
            margin-bottom: 18px;
            padding: 14px 20px;
            border-radius: 14px;
            font-weight: 500;
            animation: muncul 0.5s ease both;
        }
        .alert.sukses { color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 6px solid #22c55e; }
        .alert.gagal  { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; border-left: 6px solid #ef4444; }

        @keyframes muncul {
            from { opacity: 0; transform: translateY(26px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===== 4. KARTU STATISTIK ===== */
        .statistik {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }
        .stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px 20px;
            background: #fff;
            border: 1px solid var(--garis);
            border-radius: 20px;
            box-shadow: 0 14px 36px rgba(2, 132, 199, 0.14);
            animation: muncul 0.7s ease both;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat:nth-child(2) { animation-delay: 0.08s; }
        .stat:nth-child(3) { animation-delay: 0.16s; }
        .stat:nth-child(4) { animation-delay: 0.24s; }
        .stat:hover { transform: translateY(-5px); box-shadow: 0 22px 46px rgba(13, 148, 136, 0.22); }

        /* Garis warna di sisi kiri kartu */
        .stat::before {
            content: "";
            position: absolute; left: 0; top: 0; bottom: 0;
            width: 6px;
            background: var(--warna);
        }
        .stat .ikon {
            flex: none;
            width: 54px; height: 54px;
            display: grid; place-items: center;
            font-size: 1.6rem;
            border-radius: 16px;
            background: var(--latar);
        }
        .stat .angka { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat .teks  { font-size: 0.82rem; color: var(--redup); margin-top: 4px; font-weight: 500; }

        .stat.total     { --warna: #0d9488; --latar: #ccfbf1; }
        .stat.menunggu  { --warna: #f59e0b; --latar: #fef3c7; }
        .stat.diperiksa { --warna: #0284c7; --latar: #e0f2fe; }
        .stat.selesai   { --warna: #22c55e; --latar: #dcfce7; }

        /* ===== 5. KARTU TABEL ===== */
        .panel {
            background: #fff;
            border: 1px solid var(--garis);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(2, 132, 199, 0.12);
            overflow: hidden;
            animation: muncul 0.8s 0.2s ease both;
        }
        .panel-atas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 22px 24px;
            border-bottom: 1px solid var(--garis);
        }
        .panel-atas h3 { font-size: 1.15rem; font-weight: 700; }
        .panel-atas small { display: block; color: var(--redup); font-weight: 400; font-size: 0.8rem; }

        /* Kolom pencarian */
        .cari { position: relative; }
        .cari span { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); }
        .cari input {
            width: 260px; max-width: 100%;
            padding: 11px 14px 11px 40px;
            font-family: inherit;
            font-size: 0.9rem;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 999px;
            transition: 0.25s;
        }
        .cari input:focus {
            outline: none;
            background: #fff;
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.15);
        }

        /* Pembungkus agar tabel bisa digeser di HP */
        .tabel-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 860px; }

        thead th {
            padding: 14px 16px;
            text-align: left;
            font-size: 0.76rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fff;
            background: linear-gradient(135deg, var(--teal), var(--biru));
        }
        tbody td {
            padding: 14px 16px;
            font-size: 0.92rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }
        tbody tr { transition: background 0.2s; }
        tbody tr:nth-child(even) { background: #f8fcff; }
        tbody tr:hover { background: #ecfeff; }

        /* Nomor antrian berbentuk lencana */
        .no-antrian {
            display: inline-block;
            padding: 5px 14px;
            font-weight: 700;
            color: var(--teal-tua);
            background: var(--mint);
            border-radius: 10px;
        }

        /* Form ubah status: dropdown + tombol */
        .form-status { display: flex; align-items: center; gap: 8px; }
        .form-status select {
            padding: 8px 12px;
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 999px;
            border: 1.5px solid;
            cursor: pointer;
        }
        .form-status select:focus { outline: none; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.2); }
        /* Warna dropdown ikut status saat ini */
        select.menunggu  { color: #b45309; background: #fef3c7; border-color: #fcd34d; }
        select.diperiksa { color: #0369a1; background: #e0f2fe; border-color: #7dd3fc; }
        select.selesai   { color: #166534; background: #dcfce7; border-color: #86efac; }

        .btn-ubah {
            padding: 8px 16px;
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            color: #fff;
            border: none;
            border-radius: 999px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--teal), #14b8a6);
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.3);
            transition: 0.25s;
        }
        .btn-ubah:hover { transform: translateY(-2px); filter: brightness(1.08); }

        /* Tombol Edit dan Hapus */
        .aksi { display: flex; gap: 8px; }
        .aksi a {
            padding: 8px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.25s;
        }
        .aksi .edit  { color: var(--biru); background: var(--langit); }
        .aksi .edit:hover  { background: var(--biru); color: #fff; transform: translateY(-2px); }
        .aksi .hapus { color: #dc2626; background: #fee2e2; }
        .aksi .hapus:hover { background: #dc2626; color: #fff; transform: translateY(-2px); }

        .kosong td { text-align: center; padding: 50px 16px; color: var(--redup); }
        .kosong .besar { font-size: 2.6rem; display: block; margin-bottom: 8px; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>

    <!-- HERO -->
    <section class="hero">
        <span class="plus"></span><span class="plus"></span><span class="plus"></span><span class="plus"></span>

        <div class="hero-isi">
            <div class="judul">
                <div class="logo">
                    <svg viewBox="0 0 48 48"><path fill="#0d9488" d="M19 4h10a2 2 0 0 1 2 2v13h13a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H31v13a2 2 0 0 1-2 2H19a2 2 0 0 1-2-2V31H4a2 2 0 0 1-2-2V19a2 2 0 0 1 2-2h13V6a2 2 0 0 1 2-2z"/></svg>
                </div>
                <div>
                    <h2>Dashboard Monitoring Petugas</h2>
                    <p>Pantau dan kelola antrian pasien secara langsung</p>
                </div>
            </div>

            <div class="petugas">
                <div class="avatar">🧑‍⚕️</div>
                <div class="info">
                    <b><?= esc(session()->get('username')) ?></b>
                    <span><?= esc(session()->get('role')) ?></span>
                </div>
                <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
            </div>
        </div>

        <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none">
            <path fill="#f0f9ff" d="M0 40 C240 90 480 0 720 40 C960 80 1200 10 1440 50 V90 H0 Z"/>
        </svg>
    </section>

    <div class="container">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert sukses">✅ <?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert gagal">⚠️ <?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <!-- KARTU STATISTIK -->
        <div class="statistik">
            <div class="stat total">
                <div class="ikon">👥</div>
                <div>
                    <div class="angka"><?= count($pelanggan) ?></div>
                    <div class="teks">Total Pasien</div>
                </div>
            </div>
            <div class="stat menunggu">
                <div class="ikon">⏳</div>
                <div>
                    <div class="angka"><?= $menunggu ?></div>
                    <div class="teks">Menunggu</div>
                </div>
            </div>
            <div class="stat diperiksa">
                <div class="ikon">🩺</div>
                <div>
                    <div class="angka"><?= $diperiksa ?></div>
                    <div class="teks">Diperiksa</div>
                </div>
            </div>
            <div class="stat selesai">
                <div class="ikon">✅</div>
                <div>
                    <div class="angka"><?= $selesai ?></div>
                    <div class="teks">Selesai</div>
                </div>
            </div>
        </div>

        <!-- TABEL PASIEN -->
        <div class="panel">
            <div class="panel-atas">
                <h3>Daftar Antrian Pasien <small>Ubah status langsung dari tabel</small></h3>
                <div class="cari">
                    <span>🔍</span>
                    <input type="text" id="cari" placeholder="Cari nama atau nomor antrian..." onkeyup="cariPasien()">
                </div>
            </div>

            <div class="tabel-wrap">
                <table id="tabel">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Antrian</th>
                            <th>Nama</th>
                            <th>No. Telp</th>
                            <th>Usia</th>
                            <th>Rujukan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pelanggan)): ?>
                            <tr class="kosong">
                                <td colspan="8">
                                    <span class="besar">📭</span>
                                    Belum ada data pelanggan
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pelanggan as $i => $p): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><span class="no-antrian"><?= esc($p['no_antrian']) ?></span></td>
                                    <td><b><?= esc($p['nama']) ?></b></td>
                                    <td><?= esc($p['no_telp']) ?></td>
                                    <td><?= esc($p['usia']) ?></td>
                                    <td><?= esc(ucfirst($p['rujukan'])) ?></td>
                                    <td>
                                        <form class="form-status" action="<?= base_url('pelanggan/status/' . $p['id_pelanggan']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <!-- class select ikut status saat ini supaya warnanya berubah -->
                                            <select name="status" class="<?= esc($p['status']) ?>">
                                                <?php foreach (['menunggu', 'diperiksa', 'selesai'] as $s): ?>
                                                    <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>>
                                                        <?= ucfirst($s) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn-ubah">Ubah</button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="aksi">
                                            <a class="edit" href="<?= base_url('pelanggan/edit/' . $p['id_pelanggan']) ?>">✏️ Edit</a>
                                            <a class="hapus" href="<?= base_url('pelanggan/delete/' . $p['id_pelanggan']) ?>"
                                               onclick="return confirm('Hapus data <?= esc($p['nama'], 'js') ?>?')">🗑️ Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Pencarian langsung: sembunyikan baris yang tidak cocok dengan kata yang diketik
        function cariPasien() {
            var kata = document.getElementById('cari').value.toLowerCase();
            var baris = document.querySelectorAll('#tabel tbody tr');

            baris.forEach(function (tr) {
                if (tr.classList.contains('kosong')) return; // lewati baris "belum ada data"
                var teks = tr.textContent.toLowerCase();
                tr.style.display = teks.includes(kata) ? '' : 'none';
            });
        }
    </script>
</body>
</html>