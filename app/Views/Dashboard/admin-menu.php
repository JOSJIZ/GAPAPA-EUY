<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Menu Administrator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <?= view('Dashboard/style') ?>
</head>
<body>
<header>
    <div>
        <div><b>Menu Administrator</b><br><small><?= esc(ucfirst(str_replace('-', ' ', $menu))) ?></small></div>
        <a class="logout" href="<?= base_url('logout') ?>">Logout</a>
    </div>
</header>

<nav class="wrap">
    <div class="card" style="display:flex;flex-wrap:wrap;gap:8px;padding:12px">
        <a class="btn" href="<?= base_url('dashboard') ?>">Dashboard</a>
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
    </div>
</nav>

<div class="wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>

    <!-- Toolbar: Judul & Tombol Tambah -->
    <div class="toolbar">
        <div>
            <h2><?= esc(ucfirst(str_replace('-', ' ', $menu))) ?></h2>
            <p>Kelola data <?= esc(str_replace('-', ' ', $menu)) ?> rumah sakit</p>
        </div>
        <?php if (in_array($menu, ['petugas', 'dokter', 'asisten-dokter', 'karyawan-rumah-sakit', 'apoteker', 'administrator'], true)): ?>
            <button type="button" data-modal="dlg-tambah-petugas" data-isi='{"_judul":"Tambah Petugas Baru"}'>+ Tambah Petugas</button>
        <?php endif ?>
    </div>

    <!-- Panel Tabel Petugas -->
    <?php if (in_array($menu, ['petugas', 'dokter', 'asisten-dokter', 'karyawan-rumah-sakit', 'apoteker', 'administrator'], true)): ?>
    <div class="panel">
        <h2>Tabel Petugas</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($staffByRole as $p): ?>
                    <tr>
                        <td><?= esc($p['username']) ?></td>
                        <td><span class="role role-<?= esc(strtolower(str_replace(' ', '-', $p['role']))) ?>"><?= esc(ucfirst($p['role'])) ?></span></td>
                        <td>
                            <div class="aksi">
                                <button type="button" data-modal="dlg-edit-petugas"
                                    data-isi='<?= esc(json_encode([
                                        '_judul'   => 'Edit Petugas',
                                        '_action'  => base_url('admin/petugas/update/'.$p['id_petugas']),
                                        'username' => $p['username'],
                                        'role'     => $p['role'],
                                    ]), 'attr') ?>'>Edit</button>
                                <?php if ((int)session()->get('id_petugas') !== (int)$p['id_petugas']): ?>
                                    <a class="btn btn-bahaya" href="<?= base_url('admin/petugas/delete/'.$p['id_petugas']) ?>"
                                       data-konfirmasi="Hapus akun <?= esc($p['username']) ?>? Tindakan ini tidak bisa dibatalkan.">Hapus</a>
                                <?php endif ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif ?>

    <!-- Panel Tabel Pasien -->
    <?php if (in_array($menu, ['pasien', 'penugasan', 'pemeriksaan', 'hasil', 'resep', 'ringkasan'], true)): ?>
    <div class="panel">
        <h2><?= esc(ucfirst(str_replace('-', ' ', $menu))) ?></h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Antrian</th><th>Nama</th><th>Usia</th><th>Status</th><th>Pemeriksa</th><th>Hasil / Kesimpulan</th><th>Resep</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($pelanggan as $p): ?>
                    <tr>
                        <td><?= esc($p['no_antrian']) ?></td>
                        <td><?= esc($p['nama']) ?></td>
                        <td><?= esc($p['usia']) ?></td>
                        <td><span class="badge <?= esc($p['status']) ?>"><?= esc(ucfirst($p['status'])) ?></span></td>
                        <td><?php if (!empty($p['id_dokter'])): ?>Dokter ID <?= esc($p['id_dokter']) ?><?php elseif (!empty($p['id_asisten_dokter'])): ?>Asisten ID <?= esc($p['id_asisten_dokter']) ?><?php else: ?>Belum ditentukan<?php endif ?></td>
                        <td><?= esc($p['hasil_pemeriksaan'] ? substr($p['hasil_pemeriksaan'], 0, 60).'…' : ($p['kesimpulan'] ?? '-')) ?></td>
                        <td><?= esc($p['resep'] ?? '-') ?></td>
                        <td>
                            <div class="aksi">
                                <?php if (in_array($menu, ['penugasan', 'ringkasan', 'pasien'], true)): ?>
                                    <button type="button" data-modal="dlg-assign"
                                        data-isi='<?= esc(json_encode([
                                            '_judul'  => 'Tugaskan Pemeriksa',
                                            '_action' => base_url('dashboard/assign/'.$p['id_pelanggan']),
                                            'id_dokter' => $p['id_dokter'] ?? '',
                                            'id_asisten_dokter' => $p['id_asisten_dokter'] ?? '',
                                        ]), 'attr') ?>'>Tugaskan</button>
                                <?php endif ?>
                                <a class="btn btn-garis" href="<?= base_url('pelanggan/edit/'.$p['id_pelanggan']) ?>">Edit</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif ?>
</div>

<!-- ===== MODAL: TAMBAH PETUGAS ===== -->
<dialog class="modal" id="dlg-tambah-petugas">
    <div class="modal-head">
        <h3>Tambah Petugas Baru</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <form class="modal-form" method="post" action="<?= base_url('admin/petugas/store') ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
            <label>Username</label>
            <input name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>Role</label>
            <select name="role">
                <option value="administrator">Administrator</option>
                <option value="dokter">Dokter</option>
                <option value="asisten dokter">Asisten Dokter</option>
                <option value="apoteker">Apoteker</option>
                <option value="karyawan rumah sakit">Karyawan Rumah Sakit</option>
            </select>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Tambah Akun</button>
        </div>
    </form>
</dialog>

<!-- ===== MODAL: EDIT PETUGAS ===== -->
<dialog class="modal" id="dlg-edit-petugas">
    <div class="modal-head">
        <h3>Edit Petugas</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <form class="modal-form" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body">
            <label>Username</label>
            <input name="username" required>
            <label>Role</label>
            <select name="role">
                <?php foreach (['administrator', 'dokter', 'asisten dokter', 'apoteker', 'karyawan rumah sakit'] as $r): ?>
                    <option value="<?= esc($r) ?>"><?= esc(ucfirst($r)) ?></option>
                <?php endforeach ?>
            </select>
            <label>Password Baru <span class="hint">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password" placeholder="Password baru">
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</dialog>

<!-- ===== MODAL: ASSIGN PEMERIKSA ===== -->
<dialog class="modal" id="dlg-assign">
    <div class="modal-head">
        <h3>Tugaskan Pemeriksa</h3>
        <button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <form class="modal-form" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body">
            <label>Dokter</label>
            <select name="id_dokter">
                <option value="">-- Pilih Dokter --</option>
                <?php foreach ($dokter as $d): ?>
                    <option value="<?= $d['id_petugas'] ?>"><?= esc($d['username']) ?></option>
                <?php endforeach ?>
            </select>
            <label>Asisten Dokter</label>
            <select name="id_asisten_dokter">
                <option value="">-- Pilih Asisten --</option>
                <?php foreach ($asisten as $a): ?>
                    <option value="<?= $a['id_petugas'] ?>"><?= esc($a['username']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn-garis" data-tutup>Batal</button>
            <button type="submit">Tugaskan</button>
        </div>
    </form>
</dialog>

</body>
</html>