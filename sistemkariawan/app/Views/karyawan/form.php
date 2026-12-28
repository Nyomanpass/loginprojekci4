<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3><?= esc($title) ?></h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (session()->getFlashdata('errors')): ?>

                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

            <form action="<?= esc($action, 'attr') ?>" method="POST">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text"
                           name="nik"
                           class="form-control"
                           value="<?= old('nik', $karyawan['nik'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Karyawan</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= old('nama', $karyawan['nama'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text"
                           name="jabatan"
                           class="form-control"
                           value="<?= old('jabatan', $karyawan['jabatan'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>

                    <select name="jenis_kelamin" class="form-select" required>

                        <?php foreach (['Laki-laki', 'Perempuan'] as $jk): ?>

                            <option value="<?= esc($jk) ?>"
                                <?= old('jenis_kelamin', $karyawan['jenis_kelamin'] ?? '') === $jk
                                    ? 'selected' : '' ?>>

                                <?= esc($jk) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text"
                           name="no_hp"
                           class="form-control"
                           value="<?= old('no_hp', $karyawan['no_hp'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"><?= old('alamat', $karyawan['alamat'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select">

                        <?php foreach (['aktif', 'nonaktif'] as $status): ?>

                            <option value="<?= esc($status) ?>"
                                <?= old('status', $karyawan['status'] ?? 'aktif') === $status
                                    ? 'selected' : '' ?>>

                                <?= esc(ucfirst($status)) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="<?= site_url('karyawan') ?>"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>