<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3>Data Karyawan</h3>

    <div class="mb-3">

        <a href="<?= site_url('dashboard') ?>"
           class="btn btn-secondary">
            Kembali ke Dashboard
        </a>

        <?php if (session()->get('role') === 'admin'): ?>

            <a href="<?= site_url('karyawan/create') ?>"
               class="btn btn-primary">
                + Tambah Karyawan
            </a>

        <?php endif; ?>

    </div>

    <?php if (session()->getFlashdata('success')): ?>

        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>

    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Jenis Kelamin</th>
                        <th>No HP</th>
                        <th>Status</th>

                        <?php if (session()->get('role') === 'admin'): ?>
                            <th>Aksi</th>
                        <?php endif; ?>

                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($karyawan)): ?>

                        <tr>
                            <td colspan="<?= session()->get('role') === 'admin' ? 8 : 7 ?>"
                                class="text-center">
                                Belum ada data karyawan
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($karyawan as $i => $row): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($row['nik']) ?></td>
                            <td><?= esc($row['nama']) ?></td>
                            <td><?= esc($row['jabatan']) ?></td>
                            <td><?= esc($row['jenis_kelamin']) ?></td>
                            <td><?= esc($row['no_hp']) ?></td>

                            <td>
                                <span class="badge <?= $row['status'] === 'aktif'
                                    ? 'bg-success' : 'bg-secondary' ?>">

                                    <?= esc($row['status']) ?>

                                </span>
                            </td>

                            <?php if (session()->get('role') === 'admin'): ?>

                                <td>

                                    <a href="<?= site_url('karyawan/edit/' . $row['id']) ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="<?= site_url('karyawan/delete/' . $row['id']) ?>"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        <?= csrf_field() ?>

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>