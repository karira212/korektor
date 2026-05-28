<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $data = [
            'title' => 'Manajemen User',
            'users' => $model->findAll(),
        ];
        return view('user/index', $data);
    }

    public function create()
    {
        $model = new UserModel();
        
        $password = $this->request->getPost('password');
        
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => $this->request->getPost('role'),
            'mapel'    => $this->request->getPost('role') == 'guru' ? $this->request->getPost('mapel') : null,
        ];

        if ($model->save($data)) {
            session()->setFlashdata('success', 'User berhasil ditambahkan.');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan user.');
        }

        return redirect()->to(base_url('user'));
    }

    public function update()
    {
        $model = new UserModel();
        $id = $this->request->getPost('id');
        
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'role'  => $this->request->getPost('role'),
            'mapel' => $this->request->getPost('role') == 'guru' ? $this->request->getPost('mapel') : null,
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if ($model->update($id, $data)) {
            session()->setFlashdata('success', 'User berhasil diperbarui.');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui user.');
        }

        return redirect()->to(base_url('user'));
    }

    public function delete($id = null)
    {
        $model = new UserModel();
        
        if ($id == session()->get('id')) {
            session()->setFlashdata('error', 'Anda tidak dapat menghapus akun sendiri.');
            return redirect()->to(base_url('user'));
        }

        if ($model->delete($id)) {
            session()->setFlashdata('success', 'User berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus user.');
        }
        return redirect()->to(base_url('user'));
    }
}
