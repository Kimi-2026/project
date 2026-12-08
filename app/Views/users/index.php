<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Pengguna</title>
</head>
<body>
    <span>
        <a href="<?= site_url('contacts') ?>">TAMBAH PENGGUNA</a> &gt;
        <strong>SENARAI PENGGUNA</strong>
    </span>

    <p>
        <a href="<?= site_url('contacts') ?>">Tambah Pengguna</a> |
        <a href="<?= site_url('users') ?>">Senarai Pengguna</a> |
        <a href="<?= site_url('logout') ?>">Log Keluar</a>
    </p>

    <h2>Senarai Pengguna</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('message')) ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Emel</th>
                <th>Telefon</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($row['name']) ?></td>
                    <td><?= esc($row['email']) ?></td>
                    <td><?= esc($row['phone']) ?></td>
                    <td>
                        <a href="<?= site_url('contacts/edit/' . $row['id']) ?>">Edit</a>
                        <form action="<?= site_url('contacts/delete/' . $row['id']) ?>" method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit" onclick="return confirm('Padam kenalan ini?')">Padam</button>
                            
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="<?= site_url('contacts') ?>"><button type="button">Kembali</button></a>
</body>
</html>