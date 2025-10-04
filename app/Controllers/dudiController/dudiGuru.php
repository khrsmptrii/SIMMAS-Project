<?php

namespace App\Controllers\dudiController;

use App\Controllers\BaseController;
use App\Models\dudiModel;
use App\Models\siswaModel;
use App\Models\magangModel;
use App\Models\guruModel;

class dudiGuru extends BaseController
{
    protected $dudiModel;
    protected $siswaModel;
    protected $magangModel;
    protected $guruModel;

    public function __construct()
    {
        $this->dudiModel = new DudiModel();
        $this->siswaModel = new SiswaModel();
        $this->magangModel = new MagangModel();
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        $role = strtolower(session()->get('role'));
        $userId = session()->get('user_id');
        $keyword = $this->request->getGet('keyword');

        if ($role === 'guru') {
            // Ambil total DUDI untuk kartu ringkas
            

            // Ambil total siswa magang bimbingan guru login
            $guru = $this->guruModel->where('user_id', $userId)->first();
            $guruId = $guru ? $guru['id'] : null;
            $totalDudi = $this->dudiModel->getJumlahDudiByGuru($guruId); // atau sesuaikan method di model
            $totalSiswa = $this->magangModel->countByGuru($guruId);

            // Ambil semua DUDI dengan info jumlah siswa
            // Ambil semua DUDI untuk guru ini saja
            $dudi = $this->dudiModel->dudiguru($guruId);


            // Siapkan data untuk view
            $data = [
                'cards' => [
                    'title' => 'Manajemen DUDI',
                    'dudibyguru' => $totalDudi,
                    'siswa_bimbingan' => $totalSiswa
                ],
                'dudi' => $dudi
            ];

            return view('Guru/Dudi/dudi_guru', $data);
        }
    }


}