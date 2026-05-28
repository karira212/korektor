<?php

namespace App\Models;

use CodeIgniter\Model;

class InstansiModel extends Model
{
    protected $table            = 'instansi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_sekolah', 'npsn', 'nss', 'alamat', 'desa_kelurahan',
        'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos',
        'telepon', 'email', 'website', 'logo', 'kepala_sekolah', 'nip_kepala_sekolah'
    ];

    public function getInstansi()
    {
        return $this->first();
    }
}
