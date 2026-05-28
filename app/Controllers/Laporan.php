<?php

namespace App\Controllers;

use App\Models\NilaiModel;
use App\Models\SiswaModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    public function index()
    {
        $siswaModel = new SiswaModel();
        $nilaiModel = new NilaiModel();

        $data = [
            'title' => 'Laporan Nilai',
            'kelas' => $siswaModel->distinct()->select('kelas')->findAll(),
            'mapel' => $nilaiModel->distinct()->select('mapel')->findAll(),
        ];

        return view('laporan/index', $data);
    }

    public function export()
    {
        $kelas = $this->request->getGet('kelas');
        $mapel = $this->request->getGet('mapel');

        if (empty($kelas) || empty($mapel)) {
            return redirect()->back()->with('error', 'Silakan pilih Kelas dan Mata Pelajaran.');
        }

        $nilaiModel = new NilaiModel();
        $dataNilai = $nilaiModel->getRanking($kelas, $mapel);

        if (empty($dataNilai)) {
            return redirect()->back()->with('error', 'Data tidak ditemukan untuk filter tersebut.');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->setCellValue('A1', 'DAFTAR NILAI');
        $sheet->setCellValue('A2', 'KELAS: ' . $kelas);
        $sheet->setCellValue('A3', 'MAPEL: ' . $mapel);

        // Header
        $sheet->setCellValue('A5', 'No');
        $sheet->setCellValue('B5', 'Nama Siswa');
        $sheet->setCellValue('C5', 'No Ujian');
        $sheet->setCellValue('D5', 'Jumlah Benar');
        $sheet->setCellValue('E5', 'Jumlah Salah');
        $sheet->setCellValue('F5', 'Nilai Akhir');

        // Style header
        $sheet->getStyle('A5:F5')->getFont()->setBold(true);

        $row = 6;
        $no = 1;
        foreach ($dataNilai as $n) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $n['nama']);
            $sheet->setCellValue('C' . $row, $n['no_ujian']);
            $sheet->setCellValue('D' . $row, $n['benar']);
            $sheet->setCellValue('E' . $row, $n['salah']);
            $sheet->setCellValue('F' . $row, $n['nilai_akhir']);
            $row++;
        }

        // Auto size columns
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = "Laporan_Nilai_{$kelas}_{$mapel}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
