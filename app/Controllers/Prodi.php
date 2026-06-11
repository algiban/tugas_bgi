<?php

namespace App\Controllers;

use App\Models\ProdiModel;

class Prodi extends BaseController
{
    protected $prodiModel;

    public function __construct()
    {
        $this->prodiModel = new ProdiModel();
    }

    public function index()
    {
        $data['prodi'] = $this->prodiModel->findAll();

        return view('prodi/index', $data);
    }

    public function tambah()
    {
        return view('prodi/tambah');
    }

    public function simpan()
    {
        $this->prodiModel->insert([
            'kd_prodi'   => $this->request->getPost('kd_prodi'),
            'nama_prodi' => $this->request->getPost('nama_prodi'),
        ]);

        return redirect()->to('/prodi');
    }

    public function edit($kd_prodi)
    {
        $data['prodi'] = $this->prodiModel->find($kd_prodi);

        if (!$data['prodi']) {
            return redirect()->to('/prodi');
        }

        return view('prodi/edit', $data);
    }

    public function update($kd_prodi)
    {
        $this->prodiModel->update($kd_prodi, [
            'nama_prodi' => $this->request->getPost('nama_prodi'),
        ]);

        return redirect()->to('/prodi');
    }

    public function hapus($kd_prodi)
    {
        $this->prodiModel->delete($kd_prodi);

        return redirect()->to('/prodi');
    }
}