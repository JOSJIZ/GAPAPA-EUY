<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="15">
    <title>Antrian Saya</title>
</head>
<body>
    <h2>Antrian Saya</h2>

    <h1>Nomor Antrian: <?= esc($pelanggan['no_antrian']) ?></h1>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <td>Nama</td>
            <td><?= esc($pelanggan['nama']) ?></td>
        </tr>
        <tr>
            <td>No. Telepon</td>
            <td><?= esc($pelanggan['no_telp']) ?></td>
        </tr>
        <tr>
            <td>Usia</td>
            <td><?= esc($pelanggan['usia']) ?> tahun</td>
        </tr>
        <tr>
            <td>Rujukan</td>
            <td><?= esc(ucfirst($pelanggan['rujukan'])) ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td><b><?= esc(ucfirst($pelanggan['status'])) ?></b></td>
        </tr>
    </table>

    <p><small>Halaman ini diperbarui otomatis setiap 15 detik.</small></p>
</body>
</html>