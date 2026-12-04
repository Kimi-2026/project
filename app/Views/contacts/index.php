<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Kenalan</title>
</head>
<body>
    <h2>Senarai Kenalan</h2>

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
        <button type="submit">Simpan</button>
    </form>

    <hr>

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
</body>
</html>