<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AkunController extends BaseController
{
    public function index()
    {
        return view('akun/index', ['users' => (new UserModel())->select('id,nama,username,role,is_active')->orderBy('id', 'DESC')->findAll()]);
    }

    public function create()
    {
        return view('akun/form', ['user' => null]);
    }

    public function edit($id)
    {
        return view('akun/form', ['user' => $this->findUser($id)]);
    }

    public function store()
    {
        return $this->saveAccount();
    }

    public function update($id)
    {
        $this->findUser($id);
        return $this->saveAccount((int) $id);
    }

    private function saveAccount(?int $id = null)
    {
        $data = $this->request->getPost(['nama', 'username', 'role', 'is_active', 'password', 'password_confirm']);
        foreach (['nama', 'username'] as $field) {
            if (is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }
        $rules = [
            'nama' => 'required|max_length[100]',
            'username' => 'required|alpha_numeric_punct|max_length[100]|is_unique[users.username' . ($id === null ? '' : ',id,' . $id) . ']',
            'role' => 'required|in_list[admin,staff]',
            'is_active' => 'required|in_list[0,1]',
            'password' => ($id === null ? 'required' : 'permit_empty') . '|min_length[8]|max_length[72]',
            'password_confirm' => ($id === null || ($data['password'] ?? '') !== '' ? 'required|' : 'permit_empty|') . 'matches[password]',
        ];
        if (is_string($data['password']) && strlen($data['password']) > 72) {
            return redirect()->to(site_url($id === null ? 'akun/create' : 'akun/edit/' . $id))
                ->with('errors', ['Password maksimal 72 byte.']);
        }
        if (!$this->validateData($data, $rules)) {
            // Never persist password fields in flashdata or repopulate them.
            return redirect()->to(site_url($id === null ? 'akun/create' : 'akun/edit/' . $id))
                ->with('errors', $this->validator->getErrors())
                ->with('account_input', array_intersect_key($data, array_flip(['nama', 'username', 'role', 'is_active'])));
        }
        if ($id === (int) session()->get('user_id') && ($data['role'] !== 'admin' || $data['is_active'] !== '1')) {
            return redirect()->to(site_url('akun/edit/' . $id))->with('errors', ['Akun sendiri harus tetap admin dan aktif.']);
        }
        $record = array_intersect_key($data, array_flip(['nama', 'username', 'role', 'is_active']));
        if (is_string($data['password']) && $data['password'] !== '') {
            $record['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $model = new UserModel();
        $saved = $id === null ? $model->insert($record) : $model->update($id, $record);
        if ($saved === false) {
            return redirect()->to(site_url('akun'))->with('error', 'Akun gagal disimpan.');
        }
        if ($id === (int) session()->get('user_id')) {
            session()->set(array_intersect_key($record, array_flip(['nama', 'username', 'role'])));
        }
        return redirect()->to(site_url('akun'))->with('success', $id === null ? 'Akun berhasil ditambahkan.' : 'Akun berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->findUser($id);
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->to(site_url('akun'))->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }
        if (!(new UserModel())->delete($id)) {
            return redirect()->to(site_url('akun'))->with('error', 'Akun gagal dihapus.');
        }
        return redirect()->to(site_url('akun'))->with('success', 'Akun berhasil dihapus.');
    }

    private function findUser($id): array
    {
        $user = (new UserModel())->select('id,nama,username,role,is_active')->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $user;
    }
}
