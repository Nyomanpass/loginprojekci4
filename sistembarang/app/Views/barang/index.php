<?= $this->extend('barang/layout') ?>
<?= $this->section('content') ?>
<?php $isAdmin = session()->get('role') === 'admin'; ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3">Daftar Barang</h1>
        <p class="text-muted mb-0"><?= $isAdmin ? 'Kelola data dan persediaan barang.' : 'Anda dapat melihat data barang. Perubahan hanya dapat dilakukan admin.' ?></p>
    </div>
    <?php if ($isAdmin): ?>
        <a class="btn btn-primary" href="<?= site_url('barang/create') ?>">Tambah Barang</a>
    <?php endif ?>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr>
                <th scope="col">Kode</th><th scope="col">Nama Barang</th><th scope="col" class="text-end">Stok</th>
                <th scope="col">Satuan</th><th scope="col" class="text-end">Harga</th><th scope="col">Keterangan</th>
                <?php if ($isAdmin): ?><th scope="col">Aksi</th><?php endif ?>
            </tr></thead>
            <tbody>
            <?php if (!$barang): ?>
                <tr><td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center text-muted py-5">Belum ada barang.<?= $isAdmin ? ' Klik Tambah Barang untuk memulai.' : '' ?></td></tr>
            <?php endif ?>
            <?php foreach ($barang as $item): ?>
                <tr>
                    <td><?= esc($item['kode']) ?></td><td><?= esc($item['nama']) ?></td>
                    <td class="text-end"><?= number_format((int) $item['stok'], 0, ',', '.') ?></td>
                    <td><?= esc($item['satuan']) ?></td>
                    <td class="text-end text-nowrap">Rp <?= number_format((float) $item['harga'], 2, ',', '.') ?></td>
                    <td style="max-width: 280px; overflow-wrap: anywhere;"><?= esc($item['keterangan'] ?? '') ?></td>
                    <?php if ($isAdmin): ?>
                        <td><div class="d-flex gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="<?= site_url('barang/edit/' . $item['id']) ?>">Ubah</a>
                            <form method="post" action="<?= site_url('barang/delete/' . $item['id']) ?>" onsubmit="return confirm('Hapus barang ini? Tindakan ini tidak dapat dibatalkan.');">
                                <?= csrf_field() ?>
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div></td>
                    <?php endif ?>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($pager->getPageCount() > 1): ?>
    <div class="mt-3"><?= $pager->links() ?></div>
<?php endif ?>
<?= $this->endSection() ?>
