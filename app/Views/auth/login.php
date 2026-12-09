<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rumah Sakit</title>
</head>
<body>
    <h1>Rumah Sakit</h1>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color:red;"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <table cellpadding="20">
        <tr valign="top">
            <!-- FORM 1: PELANGGAN -->
            <td>
                <h2>Pendaftaran Pasien</h2>
                <form action="<?= base_url('daftar/store') ?>" method="post">
                    <?= csrf_field() ?>

                    <p>
                        <label>Nama</label><br>
                        <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required>
                    </p>
                    <p>
                        <label>No. Telepon</label><br>
                        <input type="text" name="no_telp" value="<?= esc(old('no_telp')) ?>" required>
                    </p>
                    <p>
                        <label>Usia</label><br>
                        <input type="number" name="usia" min="0" max="150" value="<?= esc(old('usia')) ?>" required>
                    </p>
                    <p>
                        <label>Rujukan</label><br>
                        <select name="rujukan" required>
                            <option value="tidak" <?= old('rujukan') === 'tidak' ? 'selected' : '' ?>>Tidak</option>
                            <option value="ya" <?= old('rujukan') === 'ya' ? 'selected' : '' ?>>Ya</option>
                        </select>
                    </p>
                    <button type="submit">Daftar</button>
                </form>
            </td>

            <!-- FORM 2: PETUGAS -->
            <td>
                <h2>Login Petugas</h2>
                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>

                    <p>
                        <label>Username</label><br>
                        <input type="text" name="username" required>
                    </p>
                    <p>
                        <label>Password</label><br>
                        <input type="password" name="password" required>
                    </p>
                    <button type="submit">Login</button>
                </form>
            </td>
        </tr>
    </table>
</body>
</html>