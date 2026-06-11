<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\ProdiModel;

class Dosen extends BaseController
{
    protected $dosenModel;
    protected $prodiModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
        $this->prodiModel = new ProdiModel();
    }

    public function index()
    {
        $data['dosen'] = $this->dosenModel->getDosenWithProdi();

        return view('dosen/index', $data);
    }

    public function tambah()
    {
        $data['prodi'] = $this->prodiModel->findAll();

        return view('dosen/tambah', $data);
    }

    public function simpan()
    {
        $this->dosenModel->insert([
            'kd_dosen'   => $this->request->getPost('kd_dosen'),
            'nama_dosen' => $this->request->getPost('nama_dosen'),
            'alamat'     => $this->request->getPost('alamat'),
            'kd_prodi'   => $this->request->getPost('kd_prodi'),
        ]);

        return redirect()->to('/dosen');
    }

    public function edit($kd_dosen)
    {
        $data['dosen'] = $this->dosenModel->getDosenById($kd_dosen);
        $data['prodi'] = $this->prodiModel->findAll();

        if (!$data['dosen']) {
            return redirect()->to('/dosen');
        }

        return view('dosen/edit', $data);
    }

    public function update($kd_dosen)
    {
        $this->dosenModel->update($kd_dosen, [
            'nama_dosen' => $this->request->getPost('nama_dosen'),
            'alamat'     => $this->request->getPost('alamat'),
            'kd_prodi'   => $this->request->getPost('kd_prodi'),
        ]);

        return redirect()->to('/dosen');
    }

    public function hapus($kd_dosen)
    {
        $this->dosenModel->delete($kd_dosen);

        return redirect()->to('/dosen');
    }
}