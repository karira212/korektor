<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table            = 'nilai';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['no_ujian', 'benar', 'salah', 'nilai_akhir', 'mapel'];

    public function getNilaiWithSiswa($filters = [])
    {
        $builder = $this->db->table($this->table);
        $builder->select('nilai.*, siswa.nama, siswa.kelas');
        $builder->join('siswa', 'siswa.no_ujian = nilai.no_ujian');

        if (!empty($filters['kelas'])) {
            $builder->where('siswa.kelas', $filters['kelas']);
        }

        if (!empty($filters['mapel'])) {
            $builder->where('nilai.mapel', $filters['mapel']);
        }

        if (!empty($filters['no_ujian'])) {
            $builder->where('nilai.no_ujian', $filters['no_ujian']);
        }

        return $builder->get()->getResultArray();
    }

    public function getRanking($kelas, $mapel)
    {
        return $this->select('nilai.*, siswa.nama, siswa.kelas')
            ->join('siswa', 'siswa.no_ujian = nilai.no_ujian')
            ->where('siswa.kelas', $kelas)
            ->where('nilai.mapel', $mapel)
            ->orderBy('nilai_akhir', 'DESC')
            ->findAll();
    }

    public function getAverage($kelas, $mapel)
    {
        return $this->selectAvg('nilai_akhir')
            ->join('siswa', 'siswa.no_ujian = nilai.no_ujian')
            ->where('siswa.kelas', $kelas)
            ->where('nilai.mapel', $mapel)
            ->first();
    }
}
