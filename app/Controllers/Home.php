<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\ProdiModel;

class Home extends BaseController
{
    protected $mahasiswaModel;
    protected $prodiModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->prodiModel = new ProdiModel();
    }

    public function index()
    {
        $data['mahasiswa'] = $this->mahasiswaModel
            ->select('mahasiswa.*, prodi.nama_prodi')
            ->join('prodi', 'prodi.kd_prodi = mahasiswa.kd_prodi', 'left')
            ->findAll();

        return view('mahasiswa/index', $data);
    }

    public function tambah()
    {
        $data['prodi'] = $this->prodiModel->findAll();
        return view('mahasiswa/tambah', $data);
    }

    public function simpan()
    {
        $this->mahasiswaModel->insert([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'kd_prodi' => $this->request->getPost('kd_prodi'),
        ]);

        return redirect()->to('/mahasiswa');
    }

    public function edit($nim)
    {
        $data['mahasiswa'] = $this->mahasiswaModel->find($nim);
        $data['prodi'] = $this->prodiModel->findAll();

        return view('mahasiswa/edit', $data);
    }

    public function update($nim)
    {
        $this->mahasiswaModel->update($nim, [
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'kd_prodi' => $this->request->getPost('kd_prodi'),
        ]);

        return redirect()->to('/mahasiswa');
    }

    public function hapus($nim)
    {
        $this->mahasiswaModel->delete($nim);
        return redirect()->to('/mahasiswa');
    }
}