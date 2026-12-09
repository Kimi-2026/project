<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title><?= $this->renderSection('title') ?: 'Sistem Kenalan' ?></title>
</head>
<body>
    <?= $this->renderSection('back_button') ?>
    <?= $this->renderSection('breadcrumb') ?>

    <p>
        <a href="<?= site_url('contacts') ?>">Tambah Pengguna</a> |
        <a href="<?= site_url('users') ?>">Senarai Pengguna</a> |
        <a href="<?= site_url('audit-logs') ?>">Audit Trail</a>
    </p>

    <hr>

    <?= $this->renderSection('content') ?>
</body>
</html>