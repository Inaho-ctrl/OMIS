<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;

class Anggota extends BaseController
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Data Anggota',
            'anggota' => $this->anggotaModel->findAll()
        ];

        return view('master/anggota/index', $data);
    }

    public function save()
    {
        $this->anggotaModel->insert([
            'ID_ANGGOTA' => $this->request->getPost('ID_ANGGOTA'),
            'NAMA_ANGGOTA' => $this->request->getPost('NAMA_ANGGOTA'),
            'JENIS_KELAMIN' => $this->request->getPost('JENIS_KELAMIN'),
            'ALAMAT' => $this->request->getPost('ALAMAT'),
            'TANGGAL_LAHIR' => $this->request->getPost('TANGGAL_LAHIR'),
            'NO_TELPON' => $this->request->getPost('NO_TELPON'),
            'EMAIL' => $this->request->getPost('EMAIL')
        ]);

        return redirect()->to('/master/anggota')->with('message', 'Data anggota berhasil ditambahkan');
    }

    public function delete($id)
    {
        $this->anggotaModel->delete($id);
        return redirect()->to('/master/anggota')->with('message', 'Data anggota berhasil dihapus');
    }
}
