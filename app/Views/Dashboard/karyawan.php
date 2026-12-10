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
    <div>
        <div><b>Rumah Sakit GAPAPA-EUY</b><br><small>Dashboard Karyawan</small></div>
        <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
    </div>
</header>

<div class="wrap">
    <?php if (session()->getFlashdata('success')): ?><div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>

    <div class="toolbar">
        <div><h2>Penugasan Pemeriksaan</h2><p>Tentukan dokter dan asisten untuk setiap pasien</p></div>
    </div>

    <div class="stats">
        <div class="card"><div class="number"><?= $menunggu ?></div>Menunggu</div>
        <div class="card"><div class="number"><?= $diperiksa ?></div>Diperiksa</div>
        <div class="card"><div class="number"><?= $selesai ?></div>Selesai</div>
    </div>

    <div class="panel">
        <h2>Daftar Pasien</h2>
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

</body>
</html>