<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>
    <span><strong>TAMBAH PENGGUNA</strong></span>

    <p>
        <a href="<?= site_url('contacts') ?>">Tambah Pengguna</a> |
        <a href="<?= site_url('users') ?>">Senarai Pengguna</a> |
        <a href="<?= site_url('logout') ?>">Log Keluar</a>
    </p>

    <h2>Tambah Pengguna</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('message')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('contacts/store') ?>" method="post">
        <?= csrf_field() ?>
        <input type="text" name="name" placeholder="Nama" value="<?= old('name') ?>">
        <input type="email" name="email" placeholder="Emel" value="<?= old('email') ?>">
        <input type="text" name="phone" placeholder="No. Telefon" value="<?= old('phone') ?>">
        <br><br>
        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="<?= site_url('login') ?>"><button type="button">Kembali</button></a>
</body>
</html>