<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'kd_dosen';
    protected $allowedFields = ['kd_dosen', 'nama_dosen', 'alamat', 'kd_prodi'];

    public function getDosenById($kd_dosen)
        {
            return $this->find($kd_dosen);
    }
        public function getDosenWithProdi()
    {
        return $this->select('dosen.*, prodi.nama_prodi')
                    ->join('prodi', 'prodi.kd_prodi = dosen.kd_prodi', 'left')
                    ->findAll();
    }

}
