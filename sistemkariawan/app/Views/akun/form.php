<?php
$editing = $user !== null;
$values = session()->getFlashdata('account_input') ?? $user ?? [];
$title = $editing ? 'Edit Akun / Ubah Password' : 'Tambah Akun';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 720px">
    <h3><?= esc($title) ?></h3>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger" role="alert"><ul class="mb-0">
            <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <form class="card card-body shadow-sm" method="post" action="<?= site_url($editing ? 'akun/update/' . $user['id'] : 'akun/store') ?>">
        <?= csrf_field() ?>
        <?php foreach (['nama' => 'Nama', 'username' => 'Username'] as $field => $label): ?>
            <div class="mb-3">
                <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
                <input class="form-control" id="<?= $field ?>" name="<?= $field ?>" maxlength="100" required value="<?= esc(is_string($values[$field] ?? null) ? $values[$field] : '', 'attr') ?>">
            </div>
        <?php endforeach; ?>
        <div class="mb-3">
            <label class="form-label" for="role">Role</label>
            <select class="form-select" id="role" name="role" required>
                <?php foreach (['staff' => 'Staff', 'admin' => 'Admin'] as $value => $label): ?>
                    <option value="<?= $value ?>" <?= ($values['role'] ?? 'staff') === $value ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="is_active">Status</label>
            <select class="form-select" id="is_active" name="is_active" required>
                <option value="1" <?= ($values['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= ($values['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <hr>
        <p class="text-muted">Password minimal 8 karakter, maksimal 72 byte. <?= $editing ? 'Kosongkan kedua kolom untuk mempertahankan password lama.' : '' ?></p>
        <div class="mb-3">
            <label class="form-label" for="password"><?= $editing ? 'Password Baru' : 'Password' ?></label>
            <input class="form-control" type="password" id="password" name="password" minlength="8" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirm">Konfirmasi Password</label>
            <input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="8" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
        </div>
        <div><button class="btn btn-primary" type="submit">Simpan</button> <a class="btn btn-secondary" href="<?= site_url('akun') ?>">Batal</a></div>
    </form>
</div>
</body>
</html>
