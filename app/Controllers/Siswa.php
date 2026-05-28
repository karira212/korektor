<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Siswa extends BaseController
{
    protected $modelName = 'App\Models\SiswaModel';

    public function index()
    {
        $model = new SiswaModel();
        $data = [
            'title' => 'Data Siswa',
            'siswa' => $model->findAll(),
        ];
        return view('siswa/index', $data);
    }

    public function import()
    {
        return view('siswa/import', ['title' => 'Import Data Siswa']);
    }

    public function do_import()
    {
        $file = $this->request->getFile('file_excel');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', $file->getErrorString());
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $data = $spreadsheet->getActiveSheet()->toArray();

        $siswaModel = new SiswaModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();
        
        $count = 0;
        $db->transStart();

        foreach ($data as $idx => $row) {
            if ($idx == 0) continue; // Skip header

            $nama     = $row[0] ?? '';
            $nisn     = $row[1] ?? '';
            $nis      = $row[2] ?? '';
            $no_ujian = $row[3] ?? '';
            $kelas    = $row[4] ?? '';
            $agama    = $row[5] ?? '';

            if (empty($no_ujian) || empty($nama)) continue;

            $insertData = [
                'nama'     => $nama,
                'nisn'     => $nisn,
                'nis'      => $nis,
                'no_ujian' => $no_ujian,
                'kelas'    => $kelas,
                'agama'    => $agama,
            ];

            // Check if exists, update or insert
            $existing = $siswaModel->where('no_ujian', $no_ujian)->first();
            if ($existing) {
                $siswaModel->update($existing['id'], $insertData);
            } else {
                $siswaModel->insert($insertData);
            }

            // Create/Update user account
            $existingUser = $userModel->where('username', $no_ujian)->first();
            $userData = [
                'nama'     => $nama,
                'username' => $no_ujian,
                'role'     => 'siswa'
            ];
            
            if (!$existingUser) {
                $userData['password'] = password_hash('password123', PASSWORD_BCRYPT);
                $userModel->insert($userData);
            } else {
                $userModel->update($existingUser['id'], $userData);
            }

            $count++;
        }

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->to(base_url('siswa'))->with('error', 'Gagal mengimport data siswa.');
        }

        return redirect()->to(base_url('siswa'))->with('success', "$count data siswa dan akun berhasil diimport.");
    }

    public function create()
    {
        $model = new SiswaModel();
        $userModel = new \App\Models\UserModel();
        
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'nisn'     => $this->request->getPost('nisn'),
            'nis'      => $this->request->getPost('nis'),
            'no_ujian' => $this->request->getPost('no_ujian'),
            'kelas'    => $this->request->getPost('kelas'),
            'agama'    => $this->request->getPost('agama'),
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        if ($model->save($data)) {
            // Create user account for student
            $userModel->save([
                'nama'     => $data['nama'],
                'username' => $data['no_ujian'],
                'password' => password_hash('password123', PASSWORD_BCRYPT),
                'role'     => 'siswa'
            ]);
            $db->transComplete();

            if ($db->transStatus() === FALSE) {
                session()->setFlashdata('error', 'Gagal menambahkan data siswa.');
            } else {
                session()->setFlashdata('success', 'Data siswa dan akun berhasil ditambahkan.');
            }
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan data siswa.');
        }

        return redirect()->to(base_url('siswa'));
    }

    public function update($id = null)
    {
        $model = new SiswaModel();
        $data = [
            'id'       => $id,
            'nama'     => $this->request->getPost('nama'),
            'nisn'     => $this->request->getPost('nisn'),
            'nis'      => $this->request->getPost('nis'),
            'no_ujian' => $this->request->getPost('no_ujian'),
            'kelas'    => $this->request->getPost('kelas'),
            'agama'    => $this->request->getPost('agama'),
        ];

        if ($model->save($data)) {
            session()->setFlashdata('success', 'Data siswa berhasil diperbarui.');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui data siswa.');
        }

        return redirect()->to(base_url('siswa'));
    }

    public function delete($id = null)
    {
        $model = new SiswaModel();
        $userModel = new \App\Models\UserModel();
        
        $siswa = $model->find($id);
        if ($siswa) {
            $db = \Config\Database::connect();
            $db->transStart();
            
            $userModel->where('username', $siswa['no_ujian'])->delete();
            $model->delete($id);
            
            $db->transComplete();
            
            if ($db->transStatus() === FALSE) {
                session()->setFlashdata('error', 'Gagal menghapus data siswa.');
            } else {
                session()->setFlashdata('success', 'Data siswa dan akun berhasil dihapus.');
            }
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
        }
        return redirect()->to(base_url('siswa'));
    }
}
