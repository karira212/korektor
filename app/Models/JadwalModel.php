<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['mapel', 'kelas', 'tanggal', 'jam_mulai', 'jam_selesai', 'ruang'];

    // Validation
    protected $validationRules      = [
        'mapel'       => 'required|min_length[2]',
        'kelas'       => 'required',
        'tanggal'     => 'required|valid_date',
        'jam_mulai'   => 'required',
        'jam_selesai' => 'required',
    ];
}
