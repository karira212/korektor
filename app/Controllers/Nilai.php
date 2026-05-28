<?php

namespace App\Controllers;

use App\Models\NilaiModel;
use App\Models\SiswaModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Nilai extends BaseController
{
    public function index()
    {
        $model = new NilaiModel();
        $siswaModel = new SiswaModel();
        
        $role = session()->get('role');
        $guruMapel = session()->get('mapel');

        $filters = [
            'kelas' => $this->request->getGet('kelas'),
            'mapel' => $this->request->getGet('mapel'),
        ];

        // Jika role adalah Guru, paksa filter mapel sesuai mapel yang diampu
        if ($role == 'guru') {
            $filters['mapel'] = $guruMapel;
        }

        $data = [
            'title'   => 'Data Nilai',
            'nilai'   => $model->getNilaiWithSiswa($filters),
            'kelas'   => $siswaModel->distinct()->select('kelas')->findAll(),
            'mapel'   => ($role == 'guru') ? [] : $model->distinct()->select('mapel')->findAll(),
            'filter'  => $filters,
            'role'    => $role
        ];

        return view('nilai/index', $data);
    }

    public function saya()
    {
        $model = new NilaiModel();
        // Assume student username is their no_ujian
        $no_ujian = session()->get('username');
        
        $data = [
            'title' => 'Nilai Saya',
            'nilai' => $model->getNilaiWithSiswa(['no_ujian' => $no_ujian]),
        ];

        return view('nilai/saya', $data);
    }

    public function import()
    {
        return view('nilai/import', ['title' => 'Import Nilai']);
    }

    public function do_import()
    {
        $file = $this->request->getFile('file_excel');
        $mapel = $this->request->getPost('mapel');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', $file->getErrorString());
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $data = $spreadsheet->getActiveSheet()->toArray();

        $nilaiModel = new NilaiModel();
        $count = 0;

        foreach ($data as $idx => $row) {
            if ($idx == 0) continue; // Skip header

            $no_ujian = $row[0];
            $benar    = $row[1];
            $salah    = $row[2];
            $nilai    = $row[3];

            if (empty($no_ujian)) continue;

            $insertData = [
                'no_ujian'    => $no_ujian,
                'benar'       => $benar,
                'salah'       => $salah,
                'nilai_akhir' => $nilai,
                'mapel'       => $mapel,
            ];

            // Check if exists, update or insert
            $existing = $nilaiModel->where(['no_ujian' => $no_ujian, 'mapel' => $mapel])->first();
            if ($existing) {
                $nilaiModel->update($existing['id'], $insertData);
            } else {
                $nilaiModel->insert($insertData);
            }
            $count++;
        }

        return redirect()->to(base_url('nilai'))->with('success', "$count data nilai berhasil diimport.");
    }
}
