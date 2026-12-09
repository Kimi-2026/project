<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Tambah Pengguna<?= $this->endSection() ?>

<?= $this->section('back_button') ?>
    <a href="<?= site_url('login') ?>"><button type="button">Back</button></a>
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <span><strong>TAMBAH PENGGUNA</strong></span>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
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
        <p><a href="<?= site_url('logout') ?>">Log Keluar</a></p>
        <button type="submit">Simpan</button>
    </form>
<?= $this->endSection() ?>