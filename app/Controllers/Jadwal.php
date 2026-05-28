<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\SiswaModel;
use CodeIgniter\Controller;

class Jadwal extends BaseController
{
    public function index()
    {
        $model = new JadwalModel();
        $siswaModel = new SiswaModel();
        
        $data = [
            'title'  => 'Jadwal Ujian',
            'jadwal' => $model->orderBy('tanggal', 'ASC')->orderBy('jam_mulai', 'ASC')->findAll(),
            'kelas'  => $siswaModel->distinct()->select('kelas')->findAll(),
        ];
        
        return view('jadwal/index', $data);
    }

    public function create()
    {
        $model = new JadwalModel();
        $data = [
            'mapel'       => $this->request->getPost('mapel'),
            'kelas'       => $this->request->getPost('kelas'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'ruang'       => $this->request->getPost('ruang'),
        ];

        if ($model->save($data)) {
            session()->setFlashdata('success', 'Jadwal berhasil ditambahkan.');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan jadwal.');
        }

        return redirect()->to(base_url('jadwal'));
    }

    public function update($id = null)
    {
        $model = new JadwalModel();
        $data = [
            'id'          => $id,
            'mapel'       => $this->request->getPost('mapel'),
            'kelas'       => $this->request->getPost('kelas'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'ruang'       => $this->request->getPost('ruang'),
        ];

        if ($model->save($data)) {
            session()->setFlashdata('success', 'Jadwal berhasil diperbarui.');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui jadwal.');
        }

        return redirect()->to(base_url('jadwal'));
    }

    public function delete($id = null)
    {
        $model = new JadwalModel();
        if ($model->delete($id)) {
            session()->setFlashdata('success', 'Jadwal berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus jadwal.');
        }
        return redirect()->to(base_url('jadwal'));
    }
}
