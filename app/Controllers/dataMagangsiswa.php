<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MagangModel;
use App\Models\SiswaModel;

class dataMagangsiswa extends BaseController
{
    protected $magangModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->magangModel = new MagangModel();
        $this->siswaModel = new SiswaModel();
    }

    /**
     * Halaman Data Magang Saya
     */
    public function index()
    {
        // Ambil id user login
        $user_id = session()->get('id');

        // Cari data siswa berdasarkan user_id
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();
        if (!$siswa) {
            return redirect()->to('/')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Ambil data magang siswa
        // Ambil data magang siswa (single record)
        $magang = $this->magangModel->getMagangBySiswa($siswa['id']);

        if ($magang) {
            $magang['periode'] = date('d/m/Y', strtotime($magang['tanggal_mulai'])) . ' - ' . date('d/m/Y', strtotime($magang['tanggal_selesai']));
        }


        $data = [
            'magang' => $magang,
            'title' => 'Data Saya',
        ];

        return view('Siswa/data_saya/data', $data);
    }
}
