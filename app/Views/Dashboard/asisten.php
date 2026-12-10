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
    <div>
        <div><b>Dashboard Asisten Dokter</b><br><small><?= esc(session()->get('username')) ?></small></div>
        <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
    </div>
</header>

<div class="wrap">
    <?php if (session()->getFlashdata('success')): ?><div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>

    <div class="toolbar">
        <div><h2>Pasien Ditugaskan</h2><p>Lakukan pemeriksaan awal untuk diteruskan ke dokter</p></div>
    </div>

    <div class="grid">
        <?php $ada = false; foreach ($pelanggan as $p): if ((int)($p['id_asisten_dokter'] ?? 0) !== (int)session()->get('id_petugas') || $p['status'] === 'selesai') continue; $ada = true; ?>
        <div class="card">
            <h3><?= esc($p['no_antrian']) ?> — <?= esc($p['nama']) ?></h3>
            <p style="color:var(--muted);margin:4px 0 12px">Usia <?= esc($p['usia']) ?> tahun · Status <span class="badge <?= esc($p['status']) ?>"><?= esc(ucfirst($p['status'])) ?></span></p>
            <div class="aksi" style="flex-direction:row">
                <button type="button" data-modal="dlg-periksa"
                    data-isi='<?= esc(json_encode([
                        '_judul'  => 'Pemeriksaan Awal — '.$p['nama'],
                        '_action' => base_url('dashboard/exam/'.$p['id_pelanggan']),
                        'keluhan' => $p['keluhan'] ?? '',
                        'hasil_pemeriksaan' => $p['hasil_pemeriksaan'] ?? '',
                    ]), 'attr') ?>'>Periksa</button>
                <a class="btn btn-garis" href="<?= base_url('dashboard/complete/'.$p['id_pelanggan']) ?>"
                   data-konfirmasi="Selesaikan pemeriksaan pasien <?= esc($p['nama']) ?>?">Selesai</a>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$ada): ?><div class="card kosong">Belum ada pasien yang ditugaskan kepada Anda.</div><?php endif ?>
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

</body>
</html>