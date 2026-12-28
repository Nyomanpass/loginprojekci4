<?= $this->extend('barang/layout') ?>
<?= $this->section('content') ?>
<?php
$isEdit = $barang !== null;
$value = static fn ($field, $default = '') => old($field, $barang[$field] ?? $default, false);
$errors = session()->getFlashdata('errors') ?? [];
?>
<div class="mx-auto" style="max-width: 760px;">
    <a href="<?= site_url('barang') ?>" class="text-decoration-none">&larr; Daftar Barang</a>
    <h1 class="h3 mt-3 mb-4"><?= $isEdit ? 'Ubah Barang' : 'Tambah Barang' ?></h1>
    <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Periksa kembali data barang:</strong>
            <ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
    <form method="post" action="<?= site_url($isEdit ? 'barang/update/' . $barang['id'] : 'barang/store') ?>" class="card card-body shadow-sm p-4">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="kode" class="form-label">Kode barang</label>
                <input id="kode" name="kode" class="form-control" maxlength="30" required value="<?= esc($value('kode'), 'attr') ?>">
                <div class="form-text">Kode harus unik.</div>
            </div>
            <div class="col-md-8">
                <label for="nama" class="form-label">Nama barang</label>
                <input id="nama" name="nama" class="form-control" maxlength="150" required value="<?= esc($value('nama'), 'attr') ?>">
            </div>
            <div class="col-md-4">
                <label for="stok" class="form-label">Stok</label>
                <input id="stok" name="stok" type="number" class="form-control" min="0" max="2147483647" step="1" required value="<?= esc($value('stok', '0'), 'attr') ?>">
            </div>
            <div class="col-md-4">
                <label for="satuan" class="form-label">Satuan</label>
                <input id="satuan" name="satuan" class="form-control" maxlength="30" placeholder="Contoh: pcs, unit, kg" required value="<?= esc($value('satuan'), 'attr') ?>">
            </div>
            <div class="col-md-4">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input id="harga" name="harga" type="number" class="form-control" min="0" max="9999999999999.99" step="0.01" required value="<?= esc($value('harga', '0'), 'attr') ?>">
            </div>
            <div class="col-12">
                <label for="keterangan" class="form-label">Keterangan (opsional)</label>
                <textarea id="keterangan" name="keterangan" class="form-control" rows="3" maxlength="2000"><?= esc($value('keterangan')) ?></textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' ?></button>
            <a class="btn btn-outline-secondary" href="<?= site_url('barang') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
