<?php
// Total untuk menghitung lebar bar statistik (dijaga agar tidak dibagi nol)
$jumlahPasien = (int) $menunggu + (int) $diperiksa + (int) $selesai;
$totalPasien  = max(1, $jumlahPasien);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Karyawan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <?= view('Dashboard/style') ?>
</head>
<body>
<header>
    <div class="head-in">
        <div class="brand">
            <div class="logo">
                <svg viewBox="0 0 48 48"><path fill="#3ee6c3" d="M19 4h10a2 2 0 0 1 2 2v13h13a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H31v13a2 2 0 0 1-2 2H19a2 2 0 0 1-2-2V31H4a2 2 0 0 1-2-2V19a2 2 0 0 1 2-2h13V6a2 2 0 0 1 2-2z"/></svg>
            </div>
            <div><b>Rumah Sakit GAPAPA-EUY</b><small>Dashboard Karyawan</small></div>
        </div>

        <svg class="ekg-head" viewBox="0 0 260 44" preserveAspectRatio="none">
            <path d="M0 22 H80 L90 22 L98 4 L108 40 L118 14 L124 22 H260"/>
        </svg>

        <div class="jam"><span class="lampu"></span><span id="jam">--:--:--</span></div>
        <a class="logout" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </div>
</header>

<div class="wrap">
    <?php if (session()->getFlashdata('success')): ?><div class="alert success"><i class="bi bi-check-circle-fill"></i><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert error"><i class="bi bi-exclamation-triangle-fill"></i><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>

    <div class="toolbar">
        <div><h2>Penugasan Pemeriksaan</h2><p>Tentukan dokter dan asisten untuk setiap pasien</p></div>
        <div class="total">total pasien: <b><?= $jumlahPasien ?></b></div>
    </div>

    <div class="stats">
        <div class="card menunggu">
            <div class="number"><?= $menunggu ?></div>
            <div class="ikon-stat"><i class="bi bi-hourglass-split"></i></div>
            <div class="nama-stat">Menunggu</div>
            <div class="bar"><i style="width: <?= round(($menunggu / $totalPasien) * 100) ?>%"></i></div>
        </div>
        <div class="card diperiksa">
            <div class="number"><?= $diperiksa ?></div>
            <div class="ikon-stat"><i class="bi bi-activity"></i></div>
            <div class="nama-stat">Diperiksa</div>
            <div class="bar"><i style="width: <?= round(($diperiksa / $totalPasien) * 100) ?>%"></i></div>
        </div>
        <div class="card selesai">
            <div class="number"><?= $selesai ?></div>
            <div class="ikon-stat"><i class="bi bi-check2-circle"></i></div>
            <div class="nama-stat">Selesai</div>
            <div class="bar"><i style="width: <?= round(($selesai / $totalPasien) * 100) ?>%"></i></div>
        </div>
    </div>

    <div class="panel">
        <h2><i class="bi bi-clipboard2-pulse"></i>Daftar Pasien</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Antrian</th><th>Nama</th><th>Usia</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($pelanggan as $p): ?>
                    <tr>
                        <td><b><?= esc($p['no_antrian']) ?></b></td>
                        <td><?= esc($p['nama']) ?></td>
                        <td><?= esc($p['usia']) ?></td>
                        <td><span class="badge <?= esc($p['status']) ?>"><?= esc(ucfirst($p['status'])) ?></span></td>
                        <td>
                            <button type="button" data-modal="dlg-assign"
                                data-isi='<?= esc(json_encode([
                                    '_judul'  => 'Tugaskan — '.$p['nama'],
                                    '_action' => base_url('dashboard/assign/'.$p['id_pelanggan']),
                                    'id_dokter' => $p['id_dokter'] ?? '',
                                    'id_asisten_dokter' => $p['id_asisten_dokter'] ?? '',
                                ]), 'attr') ?>'>Tentukan Pemeriksa</button>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<dialog class="modal" id="dlg-assign">
    <div class="modal-head">
        <h3>Tentukan Pemeriksa</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <form class="modal-form" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body">
            <label>Dokter</label>
            <select name="id_dokter">
                <option value="">-- Pilih Dokter --</option>
                <?php foreach ($dokter as $d): ?><option value="<?= $d['id_petugas'] ?>"><?= esc($d['username']) ?></option><?php endforeach ?>
            </select>
            <label>Asisten Dokter</label>
            <select name="id_asisten_dokter">
                <option value="">-- Pilih Asisten --</option>
                <?php foreach ($asisten as $a): ?><option value="<?= $a['id_petugas'] ?>"><?= esc($a['username']) ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Simpan Penugasan</button>
        </div>
    </form>
</dialog>

<script>
    // Buka modal: isi judul, action form, dan pilihan dokter/asisten dari atribut data-isi
    document.querySelectorAll('[data-modal]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var dlg  = document.getElementById(tombol.dataset.modal);
            var form = dlg.querySelector('form');
            var isi  = {};
            try { isi = JSON.parse(tombol.dataset.isi || '{}'); } catch (e) {}

            if (isi._judul)  { dlg.querySelector('.modal-head h3').textContent = isi._judul; }
            if (isi._action) { form.action = isi._action; }
            Object.keys(isi).forEach(function (k) {
                if (k.charAt(0) === '_') { return; }
                if (form.elements[k]) { form.elements[k].value = isi[k]; }
            });

            dlg.showModal();
        });
    });

    // Tutup modal: tombol X, tombol Batal, atau klik area gelap di luar kotak
    document.querySelectorAll('[data-tutup]').forEach(function (b) {
        b.addEventListener('click', function () { b.closest('dialog').close(); });
    });
    document.querySelectorAll('dialog.modal').forEach(function (dlg) {
        dlg.addEventListener('click', function (e) { if (e.target === dlg) { dlg.close(); } });
    });

    // Jam digital di header
    function jam() {
        document.getElementById('jam').textContent = new Date().toLocaleTimeString('id-ID', { hour12: false });
    }
    jam();
    setInterval(jam, 1000);
</script>

</body>
</html>