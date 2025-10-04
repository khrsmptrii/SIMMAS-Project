<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SiswaModel;
use App\Models\GuruModel;
use App\Models\DudiModel;
use App\Models\MagangModel;
use App\Models\LogbookModel;

class Dashboard extends BaseController
{
    protected $userModel;
    protected $siswaModel;
    protected $guruModel;
    protected $dudiModel;
    protected $magangModel;
    protected $logbookModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new GuruModel();
        $this->dudiModel = new DudiModel();
        $this->magangModel = new MagangModel();
        $this->logbookModel = new LogbookModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $role = strtolower(session()->get('role'));   // admin / guru / siswa / dudi
        $nama = session()->get('nama');               // sudah konsisten dari Login::auth
        $userid = session()->get('user_id');

        // data umum untuk semua role
        $data = [
            'title' => "Dashboard " . ucfirst($role),
            'nama_user' => $nama,     // ini yang dipakai di view
            'role' => $role,
            'tanggal' => date('d-m-Y'),
        ];

        // isi cards sesuai role
        if ($role === 'admin') {
            $data['cards'] = [
                'logbook_today' => $this->logbookModel->totalhariini(),
                'total_dudi' => $this->dudiModel->countAllDudi(),
                'total_siswa' => $this->siswaModel->countAllSiswa(),
                'siswa_magang' => $this->magangModel->countAktifMagang(),
            ];
            $data['magang_terbaru'] = $this->magangModel->getMagangTerbaru();
            $data['dudi_aktif'] = $this->dudiModel->getDudiAktifDenganJumlahSiswa();
            $view = 'Admin/dashboard/dashboard_admin';

        } elseif ($role === 'guru') {
            $data['cards'] = [
                'siswa_bimbingan' => $this->magangModel->countByGuru(session()->get('guru_id')),
                'total_dudi' => $this->dudiModel->countAllDudi(),
                'siswa_magang' => $this->magangModel->countAktifMagang(),
                'logbook_today' => $this->logbookModel->countLogbookTodayByGuru($userid)
            ];
            $data['magang_terbaru'] = $this->magangModel->getMagangTerbaru();
            $data['dudi_aktif'] = $this->dudiModel->getDudiAktifDenganJumlahSiswa();
            $view = 'Guru/dashboard/dashboard_guru';

        } elseif ($role === 'siswa') {
            $siswa_id = session()->get('siswa_id');
            $magang = $this->magangModel->getMagangBySiswa($siswa_id);
            // $jurnal_hari_ini = $this->logbookModel->checkJurnalHariIni($siswa_id);

            // if (!$jurnal_hari_ini) {
            //     $peringatan_jurnal = true; // belum upload
            // } else {
            //     $peringatan_jurnal = false; // sudah upload
            // }

            if ($magang) {
                $tanggal_mulai = $magang['tanggal_mulai'];
                $tanggal_selesai = $magang['tanggal_selesai'];
                $tempat_magang = $magang['nama_dudi'];
                $alamat_magang = $magang['alamat_dudi'] ?? '-';
                $status_magang = $magang['status'] ?? 'berlangsung';

                $guru_pembimbing = '-';
                if (!empty($magang['guru_id'])) {
                    $guru = $this->guruModel->find($magang['guru_id']);
                    if ($guru) {
                        $guru_pembimbing = $guru['nama'];
                    }
                }
            } else {
                $tanggal_mulai = null;
                $tanggal_selesai = null;
                $tempat_magang = "-";
                $alamat_magang = "-";
                $status_magang = 'belum_magang';
                $guru_pembimbing = '-';
            }

            // Hitung sisa hari & progress waktu
            if ($tanggal_mulai && $tanggal_selesai) {
                $today = new \DateTime();
                $start = new \DateTime($tanggal_mulai);
                $end = new \DateTime($tanggal_selesai);

                $sisa_hari = $today > $end ? 0 : $today->diff($end)->days;
                $total_hari = $start->diff($end)->days;
                $progress_waktu = $total_hari == 0 ? 100 : round(($total_hari - $sisa_hari) / $total_hari * 100);
            } else {
                $sisa_hari = 0;
                $progress_waktu = 0;
            }
            // Reminder jurnal hari ini
            $hariIni = date('Y-m-d');
            $cekHariIni = $this->logbookModel
                ->join('magang', 'magang.id = logbook.magang_id')
                ->where('magang.siswa_id', $siswa_id)
                ->where('tanggal', $hariIni)
                ->first();


            // Tambahkan semua variabel ke data view, termasuk peringatan jurnal
            $data = array_merge($data, [
                'sisa_hari' => $sisa_hari,
                'progress_waktu' => $progress_waktu,
                'tempat_magang' => $tempat_magang,
                'alamat_magang' => $alamat_magang,
                'status_magang' => $status_magang,
                'guru_pembimbing' => $guru_pembimbing,
                'peringatan_jurnal' => $cekHariIni ? null : "Anda belum upload jurnal hari ini", // <-- tambahkan ini
            ]);

            $view = 'Siswa/dashboard/dashboard_siswa';
        } else {
            return redirect()->to('/');
        }

        return view($view, $data);
    }
}
