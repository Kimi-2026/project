<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Log Masuk</title>
</head>
<body>
    <h2>Log Masuk Sistem</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('message')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('message')) ?></p>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <p>
            <label>Nama Pengguna:</label><br>
            <input type="text" name="username" value="<?= old('username') ?>" required>
        </p>
        <p>
            <label>Kata Laluan:</label><br>
            <input type="password" name="password" required>
        </p>
        <button type="submit">Log Masuk</button>
    </form>
</body>
</html>