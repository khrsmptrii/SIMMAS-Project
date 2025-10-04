<?php

namespace App\Controllers\magangController;

use App\Controllers\BaseController;
use App\Models\magangModel;
use App\Models\siswaModel;
use App\Models\guruModel;
use App\Models\dudiModel;

class guruController extends BaseController
{
    protected $magangModel;
    protected $siswaModel;
    protected $guruModel;
    protected $dudiModel;

    public function __construct()
    {
        $this->magangModel = new MagangModel();
        $this->siswaModel = new SiswaModel();
        $this->guruModel  = new GuruModel();
        $this->dudiModel  = new DudiModel();
    }

    // ✅ Halaman index (list magang)
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $status = $this->request->getGet('status');

        $role = session()->get('role');
        $guru_id = session()->get('guru_id');

        $data = [
            'title' => 'Manajemen Magang',
            'magang' => $this->magangModel->getAllMagangWithRelasi($keyword, $status, $guru_id, $role)
        ];

        return view('Guru/siswa_magang/main_panel', $data);
    }


    // ✅ Form tambah magang (guru)
    public function create()
    {
        $data = [
            'siswa_list' => $this->siswaModel->findAll(),
            'dudi_list'  => $this->dudiModel->findAll(),
        ];
        return view('Guru/siswa_magang/create', $data);
    }

    // ✅ Simpan data magang
    public function store()
    {
        $role = session()->get('role');      // role login: 'guru' atau 'siswa'
        $userId = session()->get('user_id');   // ambil user_id dari session

        $siswaId = $this->request->getPost('siswa_id');
        $dudiId = $this->request->getPost('dudi_id');
        $mulai = $this->request->getPost('tanggal_mulai');
        $selesai = $this->request->getPost('tanggal_selesai');

        // jika guru yang mendaftarkan → ambil guru_id dan status = 'diterima'
        // jika siswa sendiri yang mendaftar → guru_id = null, status = 'pending'
        if ($role === 'guru') {
            $guru = $this->guruModel->where('user_id', $userId)->first();
            $guruId = $guru ? $guru['id'] : null;
            $status = 'diterima';
        } else { // siswa
            $guruId = null;
            $status = 'pending';
        }

        // cek siswa maksimal mendaftar 3 perusahaan
        $existing = $this->magangModel->where('siswa_id', $siswaId)->countAllResults();
        if ($existing >= 3) {
            return redirect()->back()->with('error', 'Siswa hanya boleh mendaftar maksimal 3 perusahaan.');
        }

        $data = [
            'siswa_id' => $siswaId,
            'guru_id' => $guruId,
            'dudi_id' => $dudiId,
            'status' => $status,
            'nilai_akhir' => null,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
        ];

        if (!$this->magangModel->insert($data)) {
            return redirect()->back()->with('error', 'Gagal menyimpan data magang: ' . json_encode($this->magangModel->errors()));
        }

        return redirect()->to('magang/index')->with('success', 'Data magang berhasil ditambahkan.');
    }




    // ✅ Form Edit Magang
    public function edit($id)
    {
        $magang = $this->magangModel->find($id);

        if (!$magang) {
            return redirect()->to('magang/index')->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Magang',
            'magang' => $magang,
            'siswa_list' => $this->siswaModel->findAll(),
            'dudi_list' => $this->dudiModel->findAll(),
        ];

        return view('Guru/siswa_magang/edit', $data);
    }



    // ✅ Detail Magang
    public function detail($id)
    {
        $magang = $this->magangModel->getMagangDetail($id);

        if (!$magang) {
            return redirect()->to(base_url('magang/guru'))
                ->with('error', 'Data magang tidak ditemukan.');
        }

        return view('Guru/siswa_magang/magang_detail', ['magang' => $magang]);
    }

    public function update($id)
    {
        $magang = $this->magangModel->find($id);
        if (!$magang) {
            return redirect()->to('magang/index')->with('error', 'Data tidak ditemukan');
        }

        $role = session()->get('role');
        $userId = session()->get('user_id'); // user yang login

        $data = [
            'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'status' => $this->request->getPost('status'),
        ];

        // ✅ Kalau guru yang login & ubah status → otomatis isi guru_id
        if ($role === 'guru' && in_array($data['status'], ['diterima', 'berlangsung', 'selesai'])) {
            $guru = $this->guruModel->where('user_id', $userId)->first();
            if ($guru) {
                $data['guru_id'] = $guru['id'];  // isi foreign key guru
            }
        }

        // ✅ Kalau status sudah selesai → isi nilai akhir
        if ($data['status'] === 'selesai') {
            $data['nilai_akhir'] = $this->request->getPost('nilai_akhir');
        }

        if (!$this->magangModel->update($id, $data)) {
            return redirect()->back()->with('error', 'Gagal update data: ' . json_encode($this->magangModel->errors()));
        }

        return redirect()->to('magang/index')->with('success', 'Data magang berhasil diperbarui');
    }

    public function delete($id)
    {
        $magang = $this->magangModel->find($id);
        if (!$magang) {
            return redirect()->to('magang/index')->with('error', 'Data tidak ditemukan');
        }
        $this->magangModel->delete($id);
        return redirect()->to('magang/index')->with('success', 'Data magang berhasil dihapus');
}
}
