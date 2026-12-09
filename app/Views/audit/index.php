<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Audit Trail</title>
</head>
<body>
    <a href="<?= site_url('users') ?>"><button type="button">Back</button></a>
    <span>
        <a href="<?= site_url('contacts') ?>">TAMBAH PENGGUNA</a> &gt;
        <a href="<?= site_url('users') ?>">SENARAI PENGGUNA</a> &gt;
        <strong>AUDIT TRAIL</strong>
    </span>

    <p>
        <a href="<?= site_url('contacts') ?>">Tambah Pengguna</a> |
        <a href="<?= site_url('users') ?>">Senarai Pengguna</a> |
        <a href="<?= site_url('audit-logs') ?>">Audit Trail</a>
    </p>

    <h2>Audit Trail</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>#</th>
                <th>Pengguna</th>
                <th>Tindakan</th>
                <th>Modul</th>
                <th>Butiran</th>
                <th>IP Address</th>
                <th>Masa</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($logs)): ?>
                <?php foreach ($logs as $i => $log): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($log['user_nama'] ?? '-') ?></td>
                        <td><?= esc($log['action'] ?? '-') ?></td>
                        <td><?= esc($log['module'] ?? '-') ?></td>
                        <td>
                            <?php
                                $decoded = ! empty($log['details']) ? json_decode($log['details'], true) : null;
                            ?>
                            <?php if (is_array($decoded)): ?>
                                <?php foreach ($decoded as $key => $val): ?>
                                    <div><?= esc($key) ?>: <?= esc(is_scalar($val) ? (string) $val : json_encode($val)) ?></div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <?= esc($log['details'] ?? '-') ?>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($log['ip_address'] ?? '-') ?></td>
                        <td><?= esc($log['created_at'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Tiada rekod audit ditemui.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>