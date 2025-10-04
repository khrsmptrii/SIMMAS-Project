<?php

namespace App\Controllers\logbook;

use App\Controllers\BaseController;
use App\Models\logbookModel;
use App\Models\siswaModel;
use App\Models\magangModel;

class logbookSiswa extends BaseController
{
    protected $logbookModel;
    protected $siswaModel;
    protected $magangModel;

    public function __construct()
    {
        $this->logbookModel = new logbookModel();
        $this->siswaModel   = new siswaModel();
        $this->magangModel  = new magangModel();
    }

    // Halaman list jurnal siswa
    public function index()
    {
        $user_id = session()->get('id');
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();
        $siswa_id = $siswa['id'];

        $status = $this->request->getGet('status');
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        $perPage = $this->request->getGet('per_page') ?? 10;

        $logbookQuery = $this->logbookModel->getLogbookBySiswa($siswa_id, $status, $bulan, $tahun);

        // Ambil ID logbook yang "dihapus sementara" dari session
        $deleted = session()->get('logbook_deleted') ?? [];
        if (!empty($deleted)) {
            $logbookQuery->whereNotIn('logbook.id', $deleted);
        }

        $data['logbooks'] = $logbookQuery->orderBy('tanggal', 'DESC')->paginate($perPage);
        $data['pager'] = $this->logbookModel->pager;
        $data['title'] = 'Laporan Harian';

        // Statistik
        $data['statistik'] = $this->logbookModel->countLogbookByStatus($siswa_id);

        // Reminder jurnal hari ini
        $hariIni = date('Y-m-d');
        $cekHariIni = $this->logbookModel
            ->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.siswa_id', $siswa_id)
            ->where('tanggal', $hariIni)
            ->first();

        $data['reminder'] = $cekHariIni ? null : "Anda belum menambahkan jurnal hari ini!";

        return view('Siswa/logbook/main_logbook', $data);
    }





    // Form tambah jurnal
    public function create()
    {
        $user_id = session()->get('id'); // id user login
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();

        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        // Cek apakah hari ini sudah mengirim logbook
        $hariIni = date('Y-m-d');
        $logbookHariIni = $this->logbookModel
            ->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.siswa_id', $siswa['id'])
            ->where('tanggal', $hariIni)
            ->first();

        if ($logbookHariIni) {
            return redirect()->to('logbook/siswa')->with('error', 'Anda sudah mengirim logbook hari ini.');
        }

        // Cari magang_id berdasarkan siswa
        $magang = $this->magangModel->where('siswa_id', $siswa['id'])->first();
        if (!$magang) {
            return redirect()->back()->with('error', 'Anda belum terdaftar magang.');
        }

        $data = [
            'magang_id' => $magang['id'], // kirim ke view
        ];

        return view('Siswa/logbook/create', $data);
    }



    // Simpan jurnal baru
    public function store()
    {
        $user_id = session()->get('id');
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();
        $magang = $this->magangModel->where('siswa_id', $siswa['id'])->first();

        // Handle file upload
        $file = $this->request->getFile('file');
        $namaFile = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move(FCPATH . 'uploads/logbook', $namaFile);
        }

        $data = [
            'magang_id' => $magang['id'],
            'tanggal' => $this->request->getPost('tanggal'),
            'kegiatan' => $this->request->getPost('kegiatan'),
            'kendala' => $this->request->getPost('kendala') ?: null, // <= bisa null
            'file' => $namaFile,
            'status_verifikasi' => 'pending'
        ];

        $this->logbookModel->insert($data);

        return redirect()->to('logbook/siswa')->with('success', 'Jurnal berhasil ditambahkan');
    }


    // Edit jurnal
    public function edit($id)
    {
        $data['logbook'] = $this->logbookModel->find($id);
        return view('Siswa/logbook/edit', $data);
    }

    // Update jurnal
    public function update($id)
    {
        $logbook = $this->logbookModel->find($id);

        if (!$logbook) {
            return redirect()->to('logbook/siswa')->with('error', 'Jurnal tidak ditemukan.');
        }

        // Ambil input dari form
        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'kegiatan' => $this->request->getPost('kegiatan'),
            'kendala' => $this->request->getPost('kendala')
        ];

        // Jika status sebelumnya 'ditolak', ubah menjadi 'pending' otomatis
        if ($logbook['status_verifikasi'] === 'ditolak') {
            $data['status_verifikasi'] = 'pending';
        }

        // Handle file upload baru jika ada
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move(FCPATH . 'uploads/logbook', $namaFile);
            $data['file'] = $namaFile;
        }

        $this->logbookModel->update($id, $data);

        return redirect()->to('logbook/siswa')->with('success', 'Jurnal berhasil diperbarui');
    }



    public function detail($id)
    {
        $user_id = session()->get('id');
        $siswa = $this->siswaModel->where('user_id', $user_id)->first();

        if (!$siswa) {
            return redirect()->to('/')->with('error', 'Data siswa tidak ditemukan');
        }

        // Ambil logbook dengan join ke magang & siswa
        $logbook = $this->logbookModel
            ->select('logbook.*, magang.siswa_id, siswa.nama AS nama_siswa')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->where('logbook.id', $id)
            ->first();

        if (!$logbook) {
            return redirect()->to('logbook/siswa')->with('error', 'Data logbook tidak ditemukan.');
        }

        // Validasi: siswa hanya bisa lihat logbook miliknya
        if ($logbook['siswa_id'] != $siswa['id']) {
            return redirect()->to('logbook/siswa')->with('error', 'Anda tidak boleh mengakses data ini.');
        }

        // Jika ada file, buatkan path akses
        if (!empty($logbook['file'])) {
            $logbook['file_url'] = base_url('uploads/logbook/' . $logbook['file']);
        } else {
            $logbook['file_url'] = null;
        }

        $data['logbook'] = $logbook;

        return view('Siswa/logbook/detail', $data);
    }




    // Hapus jurnal
    public function delete($id)
    {
        $deleted = session()->get('logbook_deleted') ?? [];
        if (!in_array($id, $deleted)) {
            $deleted[] = $id;
            session()->set('logbook_deleted', $deleted);
        }

        return redirect()->to('logbook/siswa')->with('success', 'Jurnal berhasil disembunyikan dari tampilan');
    }

}