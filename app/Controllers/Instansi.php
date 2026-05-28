<?php

namespace App\Controllers;

use App\Models\InstansiModel;

class Instansi extends BaseController
{
    public function index()
    {
        $model = new InstansiModel();
        $data = [
            'title'    => 'Data Instansi Sekolah',
            'instansi' => $model->getInstansi(),
        ];
        return view('instansi/index', $data);
    }

    public function save()
    {
        $model = new InstansiModel();
        $existing = $model->getInstansi();

        $data = [
            'nama_sekolah'        => $this->request->getPost('nama_sekolah'),
            'npsn'                => $this->request->getPost('npsn'),
            'nss'                 => $this->request->getPost('nss'),
            'alamat'              => $this->request->getPost('alamat'),
            'desa_kelurahan'      => $this->request->getPost('desa_kelurahan'),
            'kecamatan'           => $this->request->getPost('kecamatan'),
            'kabupaten_kota'      => $this->request->getPost('kabupaten_kota'),
            'provinsi'            => $this->request->getPost('provinsi'),
            'kode_pos'            => $this->request->getPost('kode_pos'),
            'telepon'             => $this->request->getPost('telepon'),
            'email'               => $this->request->getPost('email'),
            'website'             => $this->request->getPost('website'),
            'kepala_sekolah'     => $this->request->getPost('kepala_sekolah'),
            'nip_kepala_sekolah' => $this->request->getPost('nip_kepala_sekolah'),
        ];

        $logo = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $newName = $logo->getRandomName();
            $logo->move(ROOTPATH . 'public/uploads/logo', $newName);
            $data['logo'] = $newName;
        }

        if ($existing) {
            $model->update($existing['id'], $data);
            $message = 'Data instansi berhasil diperbarui.';
        } else {
            $model->insert($data);
            $message = 'Data instansi berhasil disimpan.';
        }

        return redirect()->to(base_url('instansi'))->with('success', $message);
    }
}
