<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\NilaiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $siswaModel = new SiswaModel();
        $nilaiModel = new NilaiModel();
        
        $role = session()->get('role');
        $guruMapel = session()->get('mapel');

        $data = [
            'title' => 'Dashboard',
            'total_siswa' => $siswaModel->countAllResults(),
            'total_nilai' => ($role == 'guru') 
                             ? $nilaiModel->where('mapel', $guruMapel)->countAllResults() 
                             : $nilaiModel->countAllResults(),
            'mapel_count' => ($role == 'guru') ? 1 : $nilaiModel->distinct()->select('mapel')->countAllResults(),
        ];

        // Add ranking/avg if filter is present
        $kelas = $this->request->getGet('kelas');
        $mapel = ($role == 'guru') ? $guruMapel : $this->request->getGet('mapel');

        $data['selected_kelas'] = $kelas;
        $data['selected_mapel'] = $mapel;
        $data['all_kelas'] = $siswaModel->distinct()->select('kelas')->findAll();
        $data['all_mapel'] = ($role == 'guru') ? [] : $nilaiModel->distinct()->select('mapel')->findAll();

        if ($kelas && $mapel) {
            $data['ranking'] = $nilaiModel->getRanking($kelas, $mapel);
            $data['average'] = $nilaiModel->getAverage($kelas, $mapel);
        }

        return view('dashboard/index', $data);
    }
}
