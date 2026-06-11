<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
	protected $table = 'mahasiswa';
	protected $primaryKey = 'nim';
	protected $allowedFields = ['nim', 'nama', 'alamat', 'kd_prodi'];

	public function getAllMahasiswa()
	{
		return $this->findAll();
	}

	public function getMahasiswaById($id)
	{
		return $this->find($id);
	}

	public function getByNim(string $nim)
	{
		return $this->where('nim', $nim)->first();
	}
}

