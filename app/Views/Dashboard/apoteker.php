<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Apoteker</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <?= view('Dashboard/style') ?>
</head>
<body>
<header>
    <div>
        <div><b>Dashboard Apoteker</b><br><small><?= esc(session()->get('username')) ?></small></div>
        <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
    </div>
</header>

<div class="wrap">
    <div class="toolbar">
        <div><h2>Daftar Resep Pasien</h2><p>Proses resep pasien yang sudah diperiksa</p></div>
    </div>

    <div class="stats">
        <div class="card"><div class="number"><?= $diperiksa ?></div>Siap Diproses</div>
        <div class="card"><div class="number"><?= $selesai ?></div>Resep Selesai</div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>

    <div class="panel">
        <h2>Daftar Pasien dan Resep</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Antrian</th><th>Pasien</th><th>Kesimpulan</th><th>Resep</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($pelanggan as $p): ?>
                    <tr>
                        <td><?= esc($p['no_antrian']) ?></td>
                        <td><?= esc($p['nama']) ?></td>
                        <td><?= esc($p['kesimpulan'] ?? '-') ?></td>
                        <td><?= esc($p['resep'] ?? '-') ?></td>
                        <td>
                            <button type="button" data-modal="dlg-resep"
                                data-isi='<?= esc(json_encode([
                                    '_judul'  => 'Resep untuk '.$p['nama'],
                                    '_action' => base_url('dashboard/complete/'.$p['id_pelanggan']),
                                    'resep'   => $p['resep'] ?? '',
                                ]), 'attr') ?>'>Tulis Resep</button>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<dialog class="modal" id="dlg-resep">
    <div class="modal-head">
        <h3>Tulis Resep</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <form class="modal-form" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body">
            <label>Resep Obat</label>
            <textarea name="resep" rows="5" placeholder="Contoh: Paracetamol 3x500mg, Amoxicillin 3x500mg..."></textarea>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Simpan &amp; Selesai</button>
        </div>
    </form>
</dialog>

</body>
</html>