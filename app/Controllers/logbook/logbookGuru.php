<?php

namespace App\Controllers\logbook;

use App\Controllers\BaseController;
use App\Models\LogbookModel;
use App\Models\MagangModel;

class logbookGuru extends BaseController
{
    protected $logbookModel;
    protected $magangModel;

    public function __construct()
    {
        $this->logbookModel = new LogbookModel();
        $this->magangModel = new MagangModel();
    }

    public function index()
    {
        $guru_id = session()->get('guru_id');

        // Ambil filter dari GET
        $filters = [
            'status' => $this->request->getGet('status'),
            'tanggal' => $this->request->getGet('tanggal'),
            'bulan' => $this->request->getGet('bulan'),
            'tahun' => $this->request->getGet('tahun'),
            'title' => 'Laporan Siswa'
        ];

        $logbooks = $this->logbookModel->getLogbookByGuru($guru_id, $filters);

        // Ambil statistik
        $statistik = $this->logbookModel->getStatistikGuru($guru_id);

        return view('Guru/jurnal/main_jurnal', [
            'logbooks' => $logbooks,
            'filters' => $filters,
            'statistik' => $statistik
        ]);
    }



    public function detail($id)
    {
        // Ambil logbook dengan join ke magang, siswa, dan dudi
        $logbook = $this->logbookModel
            ->select('logbook.*, magang.siswa_id, siswa.nama AS nama_siswa, dudi.nama_perusahaan, dudi.alamat AS alamat_dudi, dudi.penanggung_jawab')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->join('dudi', 'dudi.id = magang.dudi_id')
            ->where('logbook.id', $id)
            ->first();

        if (!$logbook) {
            return redirect()->to('/logbook/guru')->with('error', 'Data logbook tidak ditemukan.');
        }



        // Jika ada file, buatkan URL
        $logbook['file_url'] = !empty($logbook['file']) ? base_url('uploads/logbook/' . $logbook['file']) : null;

        return view('Guru/jurnal/detail', ['logbook' => $logbook]);
    }


    public function verifikasi($id)
    {
        $status = $this->request->getPost('status_verifikasi');
        $catatan = $this->request->getPost('catatan_guru');

        // Ambil logbook dulu untuk memastikan ada
        $logbook = $this->logbookModel->find($id);
        if (!$logbook) {
            return redirect()->to('logbook/guru')->with('error', 'Logbook tidak ditemukan');
        }

        // Update status dan catatan guru, kendala tetap tidak diubah
        $this->logbookModel->update($id, [
            'status_verifikasi' => $status,
            'catatan_guru' => $catatan
        ]);

        return redirect()->to('logbook/guru')->with('success', 'Logbook berhasil diverifikasi');
    }

}
