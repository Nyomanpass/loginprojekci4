<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Data Barang') ?> — Sistem Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar bg-white border-bottom">
    <div class="container gap-3">
        <a class="navbar-brand" href="<?= site_url('dashboard') ?>">Sistem Barang</a>
        <div class="d-flex align-items-center gap-3">
            <span><?= esc(session()->get('nama')) ?> <span class="badge text-bg-secondary"><?= esc(session()->get('role')) ?></span></span>
            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php if ($message = session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="status"><?= esc($message) ?></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
