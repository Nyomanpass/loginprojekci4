<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Dashboard Sistem Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h3>Dashboard Sistem Barang</h3>

    <div class="card shadow-sm mt-3">

        <div class="card-body">

            <h4>
                Selamat datang, <?= esc(session()->get('nama')) ?>
            </h4>

            <hr>

            <p>User ID: <?= esc(session()->get('user_id')) ?></p>

            <p>Username: <?= esc(session()->get('username')) ?></p>

            <p>Role: <?= esc(session()->get('role')) ?></p>

            <form action="<?= site_url('logout') ?>" method="POST">
                <a href="<?= site_url('barang') ?>" class="btn btn-primary me-2">Daftar Barang</a>

                <?= csrf_field() ?>

                <button type="submit" class="btn btn-danger">
                    Logout
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
