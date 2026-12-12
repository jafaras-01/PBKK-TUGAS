<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Pages extends BaseController
{
    public function dashboard()
    {
        $model = new MahasiswaModel();
        $data = [
            'title'           => 'Dashboard Akademik - SIAKAD',
            'total_mahasiswa' => $model->countAllResults(),
            'total_user'      => 1294,
            'dosen_aktif'     => 84,
            'mata_kuliah'     => 156,
            'mahasiswa'       => $model->orderBy('id', 'DESC')->findAll(5),
        ];

        return view('pages/dashboard', $data);
    }

    public function profile()
    {
        return view('pages/profile', ['title' => 'Profil Saya']);
    }

    public function about()
    {
        return view('pages/about', ['title' => 'Tentang Sistem']);
    }

    public function contact()
    {
        return view('pages/contact', ['title' => 'Bantuan & Kontak']);
    }
}
