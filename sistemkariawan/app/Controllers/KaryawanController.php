<?php

namespace App\Controllers;

use App\Models\KaryawanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class KaryawanController extends BaseController
{
    protected $karyawanModel;

    public function __construct()
    {
        $this->karyawanModel = new KaryawanModel();
    }

    // READ
    public function index()
    {
        $data = [
            'karyawan' => $this->karyawanModel->findAll()
        ];

        return view('karyawan/index', $data);
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('karyawan/create');
    }

    // CREATE
    public function store()
    {
        if (!$this->validate($this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->karyawanModel->insert($this->formData());

        return redirect()->to(site_url('karyawan'))
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $karyawan = $this->karyawanModel->find($id);

        if (!$karyawan) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('karyawan/edit', [
            'karyawan' => $karyawan
        ]);
    }

    // UPDATE
    public function update($id)
    {
        if (!$this->karyawanModel->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (!$this->validate($this->rules($id))) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->karyawanModel->update($id, $this->formData());

        return redirect()->to(site_url('karyawan'))
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // DELETE
    public function delete($id)
    {
        if (!$this->karyawanModel->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $this->karyawanModel->delete($id);

        return redirect()->to(site_url('karyawan'))
            ->with('success', 'Data karyawan berhasil dihapus.');
    }

    // Validasi input
    private function rules($id = null)
    {
        $nikRule = $id === null
            ? 'is_unique[karyawan.nik]'
            : "is_unique[karyawan.nik,id,$id]";

        return [
            'nik' => 'required|max_length[50]|' . $nikRule,
            'nama' => 'required|max_length[100]',
            'jabatan' => 'required|max_length[100]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'no_hp' => 'permit_empty|max_length[20]',
            'alamat' => 'permit_empty',
            'status' => 'required|in_list[aktif,nonaktif]'
        ];
    }

    // Mengambil data dari form
    private function formData()
    {
        return $this->request->getPost([
            'nik',
            'nama',
            'jabatan',
            'jenis_kelamin',
            'no_hp',
            'alamat',
            'status'
        ]);
    }
}