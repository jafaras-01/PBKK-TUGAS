<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->findAll(),
        ];
        return view('mahasiswa/index', $data);
    }

    public function store()
    {
        $rules = [
            'nim'   => 'required|is_unique[mahasiswa.nim]',
            'nama'  => 'required',
            'email' => 'required|valid_email',
            'foto'  => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto');
        $namaFoto = 'default.png';
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFoto = $file->getRandomName();
            $file->move(FCPATH . 'uploads/mahasiswa', $namaFoto);
        }

        $this->mahasiswaModel->save([
            'nim'           => $this->request->getPost('nim'),
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'jurusan'       => $this->request->getPost('jurusan'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'foto'          => $namaFoto,
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $mhs = $this->mahasiswaModel->find($id);
        if ($mhs && $mhs['foto'] !== 'default.png' && file_exists(FCPATH . 'uploads/mahasiswa/' . $mhs['foto'])) {
            unlink(FCPATH . 'uploads/mahasiswa/' . $mhs['foto']);
        }
        $this->mahasiswaModel->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
