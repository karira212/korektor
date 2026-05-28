<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\InstansiModel;
use App\Models\NilaiModel;

class Cetak extends BaseController
{
    protected $instansi;

    public function __construct()
    {
        $instansiModel = new InstansiModel();
        $this->instansi = $instansiModel->getInstansi();
    }

    public function kartu($kelas)
    {
        $siswaModel = new SiswaModel();
        $data = [
            'instansi' => $this->instansi,
            'siswa'    => $siswaModel->where('kelas', $kelas)->findAll(),
            'kelas'    => $kelas
        ];

        return view('cetak/kartu', $data);
    }

    public function daftar_hadir($kelas)
    {
        $siswaModel = new SiswaModel();
        $data = [
            'instansi' => $this->instansi,
            'siswa'    => $siswaModel->where('kelas', $kelas)->findAll(),
            'kelas'    => $kelas,
            'mapel'    => $this->request->getGet('mapel') ?? '....................'
        ];

        return view('cetak/daftar_hadir', $data);
    }

    public function berita_acara()
    {
        $data = [
            'instansi' => $this->instansi,
            'mapel'    => $this->request->getGet('mapel') ?? '....................',
            'kelas'    => $this->request->getGet('kelas') ?? '....................',
            'tanggal'  => $this->request->getGet('tanggal') ?? date('Y-m-d')
        ];

        return view('cetak/berita_acara', $data);
    }
}
