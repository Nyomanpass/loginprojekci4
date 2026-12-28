<?= view('karyawan/form', [
    'title' => 'Edit Karyawan',
    'action' => site_url('karyawan/update/' . $karyawan['id']),
    'karyawan' => $karyawan
]) ?>