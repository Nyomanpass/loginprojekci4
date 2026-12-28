<?php

namespace App\Controllers;

use App\Models\BarangModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class BarangController extends BaseController
{
    public function index()
    {
        $model = new BarangModel();
        return view('barang/index', [
            'barang' => $model->orderBy('id', 'DESC')->paginate(15),
            'pager' => $model->pager,
        ]);
    }

    public function create()
    {
        return view('barang/form', ['barang' => null]);
    }

    public function store()
    {
        return $this->persist();
    }

    public function edit($id)
    {
        return view('barang/form', ['barang' => $this->findBarang($id)]);
    }

    public function update($id)
    {
        $this->findBarang($id);
        return $this->persist((int) $id);
    }

    public function delete($id)
    {
        $this->findBarang($id);
        (new BarangModel())->delete($id);
        return redirect()->to(site_url('barang'))->with('success', 'Barang berhasil dihapus.');
    }

    private function findBarang($id): array
    {
        $barang = (new BarangModel())->find($id);
        if (!$barang) {
            throw PageNotFoundException::forPageNotFound('Barang tidak ditemukan.');
        }
        return $barang;
    }

    private function persist(?int $id = null)
    {
        $data = $this->request->getPost(['kode', 'nama', 'stok', 'satuan', 'harga', 'keterangan']);
        foreach (['kode', 'nama', 'satuan', 'keterangan'] as $field) {
            if (is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }
        $unique = 'is_unique[barang.kode' . ($id === null ? '' : ',id,' . $id) . ']';
        $rules = [
            'kode' => ['label' => 'Kode barang', 'rules' => 'required|max_length[30]|' . $unique,
                'errors' => ['is_unique' => 'Kode barang sudah digunakan.']],
            'nama' => ['label' => 'Nama barang', 'rules' => 'required|max_length[150]'],
            'stok' => ['label' => 'Stok', 'rules' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[2147483647]'],
            'satuan' => ['label' => 'Satuan', 'rules' => 'required|max_length[30]'],
            'harga' => ['label' => 'Harga', 'rules' => 'required|regex_match[/^\d{1,13}(\.\d{1,2})?$/]'],
            'keterangan' => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[2000]'],
        ];
        if (!$this->validateData($data, $rules)) {
            return redirect()->to(site_url($id === null ? 'barang/create' : 'barang/edit/' . $id))
                ->withInput()->with('errors', $this->validator->getErrors());
        }
        $model = new BarangModel();
        if ($id === null) {
            $model->insert($data);
        } else {
            $model->update($id, $data);
        }
        return redirect()->to(site_url('barang'))
            ->with('success', $id === null ? 'Barang berhasil ditambahkan.' : 'Barang berhasil diperbarui.');
    }
}
