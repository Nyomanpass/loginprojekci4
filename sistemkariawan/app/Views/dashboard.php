<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Sistem Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <span class="navbar-brand">
            Sistem Karyawan
        </span>

        <form action="<?= site_url('logout') ?>" method="POST">
            <?= csrf_field() ?>

            <button class="btn btn-danger">
                Logout
            </button>
        </form>

    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <a href="<?= site_url('karyawan') ?>"
        class="btn btn-primary">
            Data Karyawan
        </a>
        <?php if ($role === 'admin'): ?>
            <a href="<?= site_url('akun') ?>" class="btn btn-outline-primary mt-2">Setting Akun</a>
        <?php endif; ?>
        <div class="card-body">

            <h3>Selamat Datang, <?= esc($nama) ?></h3>

            <hr>

            <p>Username: <?= esc($username) ?></p>
            <p>Role: <?= esc($role) ?></p>

        </div>
    </div>
</div>

</body>
</html>