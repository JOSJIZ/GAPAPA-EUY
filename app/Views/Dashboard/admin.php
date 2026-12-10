<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Administrator</title>
    <?= view('Dashboard/style') ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
<header>
    <div>
        <div><b>Dashboard Administrator</b><br><small><?= esc(session()->get('username')) ?> · Akses Semua Modul</small></div>
        <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
    </div>
</header>

<nav class="wrap">
    <div class="card" style="display:flex;flex-wrap:wrap;gap:8px;padding:12px">
        <a class="btn" href="<?= base_url('admin/ringkasan') ?>">Ringkasan</a>
        <a class="btn" href="<?= base_url('admin/petugas') ?>">Semua Petugas</a>
        <a class="btn" href="<?= base_url('admin/pasien') ?>">Pasien</a>
        <a class="btn" href="<?= base_url('admin/penugasan') ?>">Penugasan</a>
        <a class="btn" href="<?= base_url('admin/pemeriksaan') ?>">Pemeriksaan</a>
        <a class="btn" href="<?= base_url('admin/hasil') ?>">Hasil</a>
        <a class="btn" href="<?= base_url('admin/resep') ?>">Resep</a>
        <a class="btn" href="<?= base_url('admin/dokter') ?>">Dokter</a>
        <a class="btn" href="<?= base_url('admin/asisten-dokter') ?>">Asisten</a>
        <a class="btn" href="<?= base_url('admin/karyawan-rumah-sakit') ?>">Karyawan</a>
        <a class="btn" href="<?= base_url('admin/apoteker') ?>">Apoteker</a>
        <a class="btn" href="<?= base_url('admin/administrator') ?>">Administrator</a>
    </div>
</nav>

<div class="wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>

    <div class="toolbar">
        <div>
            <h2>Dashboard Administrator</h2>
            <p>Ringkasan seluruh aktivitas rumah sakit</p>
        </div>
    </div>

    <div class="stats">
        <div class="card"><div class="number"><?= count($pelanggan) ?></div>Total Pasien</div>
        <div class="card"><div class="number"><?= count($petugas) ?></div>Total Petugas</div>
        <div class="card"><div class="number"><?= $selesai ?></div>Pemeriksaan Selesai</div>
    </div>

    <div class="grid">
        <div class="panel"><h2>Daftar Petugas</h2><div class="table-wrap"><table><thead><tr><th>Nama Akun</th><th>Role</th></tr></thead><tbody>
        <?php foreach ($petugas as $p): ?><tr><td><?= esc($p['username']) ?></td><td><span class="role role-<?= esc(strtolower(str_replace(' ', '-', $p['role']))) ?>"><?= esc(ucfirst($p['role'])) ?></span></td></tr><?php endforeach ?>
        </tbody></table></div></div>

        <div class="panel"><h2>Monitoring Pasien</h2><div class="table-wrap"><table><thead><tr><th>Antrian</th><th>Nama</th><th>Status</th><th>Pemeriksa</th><th>Kesimpulan</th></tr></thead><tbody>
        <?php foreach ($pelanggan as $p): ?><tr><td><?= esc($p['no_antrian']) ?></td><td><?= esc($p['nama']) ?></td><td><span class="badge <?= esc($p['status']) ?>"><?= esc(ucfirst($p['status'])) ?></span></td><td><?php if (!empty($p['id_dokter'])): ?>Dokter ID <?= esc($p['id_dokter']) ?><?php elseif (!empty($p['id_asisten_dokter'])): ?>Asisten ID <?= esc($p['id_asisten_dokter']) ?><?php else: ?>Belum ditentukan<?php endif ?></td><td><?= esc($p['kesimpulan'] ?? '-') ?></td></tr><?php endforeach ?>
        </tbody></table></div></div>
    </div>
</div>
</body>
</html>