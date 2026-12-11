<?php
// Pasien milik asisten yang sedang login dan belum selesai (aturan sama seperti sebelumnya)
$daftar = array_filter($pelanggan, function ($p) {
    return (int) ($p['id_asisten_dokter'] ?? 0) === (int) session()->get('id_petugas') && $p['status'] !== 'selesai';
});
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Asisten Dokter</title>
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
            <div><b>Dashboard Asisten Dokter</b><small><?= esc(session()->get('username')) ?></small></div>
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
        <div><h2>Pasien Ditugaskan</h2><p>Lakukan pemeriksaan awal untuk diteruskan ke dokter</p></div>
        <div class="total">pasien aktif: <b><?= count($daftar) ?></b></div>
    </div>

    <div class="grid">
        <?php $ada = false; foreach ($daftar as $p): $ada = true; ?>
        <div class="card <?= esc($p['status']) ?>">
            <h3><span class="no"><?= esc($p['no_antrian']) ?></span><span><?= esc($p['nama']) ?></span></h3>
            <p class="meta">
                <span><i class="bi bi-person"></i>Usia <?= esc($p['usia']) ?> tahun</span>
                <span>Status <span class="badge <?= esc($p['status']) ?>"><?= esc(ucfirst($p['status'])) ?></span></span>
            </p>
            <div class="aksi">
                <button type="button" data-modal="dlg-periksa"
                    data-isi='<?= esc(json_encode([
                        '_judul'  => 'Pemeriksaan Awal — '.$p['nama'],
                        '_action' => base_url('dashboard/exam/'.$p['id_pelanggan']),
                        'keluhan' => $p['keluhan'] ?? '',
                        'hasil_pemeriksaan' => $p['hasil_pemeriksaan'] ?? '',
                    ]), 'attr') ?>'><i class="bi bi-clipboard2-pulse"></i>Periksa</button>
                <a class="btn btn-garis" href="<?= base_url('dashboard/complete/'.$p['id_pelanggan']) ?>"
                   data-konfirmasi="Selesaikan pemeriksaan pasien <?= esc($p['nama']) ?>?"><i class="bi bi-check2-circle"></i>Selesai</a>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$ada): ?><div class="card kosong"><i class="bi bi-inbox"></i>Belum ada pasien yang ditugaskan kepada Anda.</div><?php endif ?>
    </div>
</div>

<dialog class="modal" id="dlg-periksa">
    <div class="modal-head">
        <h3>Pemeriksaan Awal</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <form class="modal-form" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body">
            <label>Keluhan Pasien</label>
            <textarea name="keluhan" rows="3"></textarea>
            <label>Hasil Pemeriksaan Awal</label>
            <textarea name="hasil_pemeriksaan" rows="4"></textarea>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Simpan untuk Dokter</button>
        </div>
    </form>
</dialog>

<!-- Konfirmasi tombol "Selesai" (menggantikan confirm() bawaan browser) -->
<dialog class="modal modal-kecil" id="dlg-konfirmasi">
    <div class="modal-head">
        <h3>Konfirmasi</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <div class="modal-body"><p id="teks-konfirmasi"></p></div>
    <div class="modal-foot">
        <button type="button" class="btn-garis" data-tutup>Batal</button>
        <a class="btn" id="ya-konfirmasi" href="#">Ya, selesaikan</a>
    </div>
</dialog>

<script>
    // Buka modal: isi judul, action form, dan isian textarea dari atribut data-isi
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

    // Konfirmasi sebelum membuka link "Selesai"
    var dlgYa = document.getElementById('dlg-konfirmasi');
    document.querySelectorAll('[data-konfirmasi]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('teks-konfirmasi').textContent = link.dataset.konfirmasi;
            document.getElementById('ya-konfirmasi').href = link.href;
            dlgYa.showModal();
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