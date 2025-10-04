<?php

namespace App\Controllers\dudiController;

use App\Controllers\BaseController;
use App\Models\dudiModel;
use App\Models\magangModel;
use App\Models\siswaModel;

class dudiSiswa extends BaseController
{
    protected $dudiModel;
    protected $magangModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->dudiModel = new DudiModel();
        $this->magangModel = new MagangModel();
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $user_id = session('id');
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();

        // ambil semua pendaftaran magang siswa ini
        $magangSiswa = $this->magangModel
            ->where('siswa_id', $siswa['id'])
            ->findAll();

        // cek apakah sudah ada magang diterima
        $sudahDiterima = false;
        foreach ($magangSiswa as $m) {
            if (in_array($m['status'], ['diterima', 'berlangsung'])) {
                $sudahDiterima = true;
                break;
            }
        }

        // 🔎 Ambil keyword dari input search
        $keyword = $this->request->getGet('keyword');

        $builder = $this->dudiModel->where('status', 'aktif'); // hanya ambil DUDI aktif

        if ($keyword) {
            $builder = $builder->groupStart()
                ->like('LOWER(nama_perusahaan)', strtolower($keyword))
                ->orLike('LOWER(alamat)', strtolower($keyword))
                ->groupEnd();
        }

        $data = [
            'dudi' => $builder->findAll(),
            'magangSiswa' => $magangSiswa,
            'sudahDiterima' => $sudahDiterima,
            'title' => 'Daftar DUDI',
            'keyword' => $keyword // kirim ke view untuk isi ulang input search
        ];

        return view('Siswa/Dudi/dudi_siswa', $data);
    }





    public function detail($id)
    {
        $dudi = $this->dudiModel->find($id);

        if ($dudi) {
            $jumlah_daftar = $this->magangModel->where('dudi_id', $id)->countAllResults();
            $kuota_awal = $dudi['kuota'];
            $sisa_kuota = $dudi['kuota'] - $jumlah_daftar;

            $dudi['kuota_awal'] = $kuota_awal;
            $dudi['sisa_kuota'] = $sisa_kuota;
        }

        // cek siswa sudah diterima?
        $user_id = session('id');
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();

        $sudah_diterima = false;
        if ($siswa) {
            $cekMagang = $this->magangModel
                ->where('siswa_id', $siswa['id'])
                ->where('status', 'approved')
                ->first();
            $sudah_diterima = $cekMagang ? true : false;
        }

        return view('Siswa/Dudi/dudi_detail', [
            'dudi' => $dudi,
            'sudah_diterima' => $sudah_diterima
        ]);
    }





    // siswa daftar mandiri
    // siswa daftar mandiri
    public function simpanDaftar($dudi_id)
    {
        $user_id = session()->get('user_id');
        if (!$user_id) {
            return redirect()->to('/dudi/siswa')->with('error', 'Silakan login terlebih dahulu.');
        }

        $siswa = $this->siswaModel->where('user_id', $user_id)->first();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $siswa_id = $siswa['id'];

        $dudi = $this->dudiModel->find($dudi_id);
        if (!$dudi) {
            return redirect()->back()->with('error', 'Perusahaan tidak ditemukan.');
        }

        // Cek kuota
        if ($dudi['kuota'] <= 0) {
            return redirect()->back()->with('error', 'Kuota perusahaan ini sudah penuh.');
        }

        // cek total pendaftaran siswa
        $jumlahPendaftaran = $this->magangModel->where('siswa_id', $siswa_id)->countAllResults();
        if ($jumlahPendaftaran >= 3) {
            return redirect()->back()->with('error', 'Batas maksimal 3 pendaftaran perusahaan.');
        }

        // cek apakah sudah daftar di perusahaan ini
        $existing = $this->magangModel
            ->where('siswa_id', $siswa_id)
            ->where('dudi_id', $dudi_id)
            ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah mendaftar di perusahaan ini.');
        }

        // data untuk insert
        $data = [
            'siswa_id' => $siswa_id,
            'dudi_id' => $dudi_id,
            'guru_id' => null,
            'status' => 'pending',
            'tanggal_mulai' => null,
            'tanggal_selesai' => null,
            'nilai_akhir' => null
        ];

        // Insert pendaftaran
        if (!$this->magangModel->insert($data)) {
            dd($this->magangModel->errors(), $this->magangModel->db->error());
        }

        // Kurangi kuota perusahaan 1
        $this->dudiModel->update($dudi_id, [
            'kuota' => $dudi['kuota'] - 1
        ]);

        return redirect()->to('/dudi/siswa')->with('success', 'Pendaftaran berhasil, tunggu konfirmasi guru.');
    }


}
