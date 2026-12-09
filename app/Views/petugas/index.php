<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Monitoring Petugas</title>
</head>
<body>
    <h2>Dashboard Monitoring Petugas</h2>

    <p>
        Login sebagai: <b><?= esc(session()->get('username')) ?></b>
        (<?= esc(session()->get('role')) ?>)
        | <a href="<?= base_url('logout') ?>">Logout</a>
    </p>

    <?php if (session()->getFlashdata('success')): ?>
        <p style="color:green;"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <p style="color:red;"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <p>
        Total: <b><?= count($pelanggan) ?></b> |
        Menunggu: <b><?= $menunggu ?></b> |
        Diperiksa: <b><?= $diperiksa ?></b> |
        Selesai: <b><?= $selesai ?></b>
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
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

        <?php if (empty($pelanggan)): ?>
            <tr>
                <td colspan="8" align="center">Belum ada data pelanggan</td>
            </tr>
        <?php else: ?>
            <?php foreach ($pelanggan as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($p['no_antrian']) ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <td><?= esc($p['no_telp']) ?></td>
                    <td><?= esc($p['usia']) ?></td>
                    <td><?= esc(ucfirst($p['rujukan'])) ?></td>
                    <td>
                        <form action="<?= base_url('pelanggan/status/' . $p['id_pelanggan']) ?>" method="post">
                            <?= csrf_field() ?>
                            <select name="status">
                                <?php foreach (['menunggu', 'diperiksa', 'selesai'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>>
                                        <?= ucfirst($s) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit">Ubah</button>
                        </form>
                    </td>
                    <td>
                        <a href="<?= base_url('pelanggan/edit/' . $p['id_pelanggan']) ?>">Edit</a> |
                        <a href="<?= base_url('pelanggan/delete/' . $p['id_pelanggan']) ?>"
                           onclick="return confirm('Hapus data <?= esc($p['nama'], 'js') ?>?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>