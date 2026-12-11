<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Apoteker</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <?= view('Dashboard/style') ?>
</head>
<body>

<!-- ===== HEADER ===== -->
<header>
    <div>
        <div>
            <b>Dashboard Apoteker</b><br>
            <small><?= esc(session()->get('username')) ?></small>
        </div>
        <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
    </div>
</header>

<div class="wrap">

    <!-- ===== JUDUL HALAMAN ===== -->
    <div class="toolbar">
        <div>
            <h2>Daftar Resep Pasien</h2>
            <p>Proses resep pasien yang sudah diperiksa</p>
        </div>
    </div>

    <!-- ===== STATISTIK ===== -->
    <div class="stats">
        <div class="card">
            <div class="number"><?= esc($diperiksa ?? 0) ?></div>
            Siap Diproses
        </div>
        <div class="card">
            <div class="number"><?= esc($selesai ?? 0) ?></div>
            Resep Selesai
        </div>
    </div>

    <!-- ===== NOTIFIKASI ===== -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>

    <!-- ===== TABEL PASIEN & RESEP ===== -->
    <div class="panel">
        <h2>Daftar Pasien dan Resep</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Antrian</th>
                        <th>Pasien</th>
                        <th>Kesimpulan</th>
                        <th>Resep</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($pelanggan)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">Belum ada pasien yang perlu diproses.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pelanggan as $p): ?>
                        <?php
                            // Data yang dikirim ke modal (judul, alamat form, isi resep lama)
                            $dataModal = json_encode([
                                '_judul'  => 'Resep untuk ' . $p['nama'],
                                '_action' => base_url('dashboard/complete/' . $p['id_pelanggan']),
                                'resep'   => $p['resep'] ?? '',
                            ]);
                        ?>
                        <tr>
                            <td><?= esc($p['no_antrian']) ?></td>
                            <td><?= esc($p['nama']) ?></td>
                            <td><?= nl2br(esc($p['kesimpulan'] ?? '-')) ?></td>
                            <td><?= nl2br(esc($p['resep'] ?? '-')) ?></td>
                            <td>
                                <button type="button"
                                        data-modal="dlg-resep"
                                        data-isi="<?= esc($dataModal, 'attr') ?>">
                                    Tulis Resep
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===== MODAL TULIS RESEP ===== -->
<dialog class="modal" id="dlg-resep">
    <div class="modal-head">
        <h3>Tulis Resep</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>

    <form class="modal-form" method="post" action="">
        <?= csrf_field() ?>

        <div class="modal-body">
            <label for="resep">Resep Obat</label>
            <textarea id="resep" name="resep" rows="5" required
                      placeholder="Contoh: Paracetamol 3x500mg, Amoxicillin 3x500mg..."></textarea>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Simpan &amp; Selesai</button>
        </div>
    </form>
</dialog>

<!-- ===== SCRIPT MODAL ===== -->
<script>
(function () {
    // Buka modal: isi judul, alamat form, dan kolom sesuai data-isi
    document.querySelectorAll('[data-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var dlg = document.getElementById(btn.dataset.modal);
            if (!dlg) return;

            var isi = {};
            try { isi = JSON.parse(btn.dataset.isi || '{}'); } catch (e) {}

            if (isi._judul)  { dlg.querySelector('.modal-head h3').textContent = isi._judul; }
            if (isi._action) { dlg.querySelector('form').action = isi._action; }

            Object.keys(isi).forEach(function (nama) {
                if (nama.charAt(0) === '_') return;
                var el = dlg.querySelector('[name="' + nama + '"]');
                if (el) el.value = isi[nama];
            });

            dlg.showModal();
        });
    });

    // Tutup modal: tombol X, tombol Batal
    document.querySelectorAll('[data-tutup]').forEach(function (b) {
        b.addEventListener('click', function () {
            b.closest('dialog').close();
        });
    });

    // Tutup modal: klik area gelap di luar kotak
    document.querySelectorAll('dialog.modal').forEach(function (dlg) {
        dlg.addEventListener('click', function (e) {
            if (e.target === dlg) dlg.close();
        });
    });
})();
</script>

</body>
</html>