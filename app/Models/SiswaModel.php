<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama', 'nisn', 'nis', 'no_ujian', 'kelas', 'agama'];

    // Validation
    protected $validationRules      = [
        'nama'     => 'required|min_length[3]|max_length[100]',
        'no_ujian' => 'required|max_length[50]|is_unique[siswa.no_ujian,id,{id}]',
        'kelas'    => 'required|max_length[50]',
        'nisn'     => 'permit_empty|max_length[20]',
        'nis'      => 'permit_empty|max_length[20]',
        'agama'    => 'permit_empty|max_length[50]',
    ];
}
