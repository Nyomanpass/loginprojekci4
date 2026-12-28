<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setting Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>Setting Akun</h3>
    <p class="text-muted">Kelola akun, hak akses, dan password pengguna.</p>
    <div class="mb-3">
        <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">Kembali ke Dashboard</a>
        <a href="<?= site_url('akun/create') ?>" class="btn btn-primary">+ Tambah Akun</a>
    </div>
    <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $style): ?>
        <?php if ($message = session()->getFlashdata($key)): ?>
            <div class="alert alert-<?= $style ?>" role="alert"><?= esc($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="card shadow-sm"><div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (!$users): ?><tr><td colspan="5" class="text-center">Belum ada akun.</td></tr><?php endif; ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['nama']) ?></td><td><?= esc($user['username']) ?></td>
                    <td><?= esc($user['role']) ?></td><td><?= $user['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="<?= site_url('akun/edit/' . $user['id']) ?>">Edit / Ubah Password</a>
                        <?php if ((int) $user['id'] !== (int) session()->get('user_id')): ?>
                            <form class="d-inline" action="<?= site_url('akun/delete/' . $user['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                <?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        <?php else: ?><span class="badge bg-secondary">Akun Anda</span><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div></div>
</div>
</body>
</html>
