<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Edit Kenalan</title>
</head>
<body>
    <h2>Edit Kenalan</h2>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
<?php endif; ?>

    <form action="<?= site_url('contacts/update/' . $contact['id']) ?>" method="post">
        <?= csrf_field() ?>
        <input type="text" name="name" value="<?= old('name', $contact['name']) ?>">
        <input type="email" name="email" value="<?= old('email', $contact['email']) ?>">
        <input type="text" name="phone" value="<?= old('phone', $contact['phone']) ?>">
        <button type="submit">Kemas Kini</button>
        <a href="<?= site_url('contacts') ?>">Kembali</a>
    </form>
</body>
</html>