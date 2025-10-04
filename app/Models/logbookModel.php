<?php
namespace App\Models;

use CodeIgniter\Model;

class logbookModel extends Model
{
    protected $table = 'logbook';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'magang_id',
        'tanggal',
        'kegiatan',
        'kendala',
        'file',
        'status_verifikasi',
        'catatan_guru',
        'catatan_dudi',
        'updated_at'
    ];
    protected $useTimeStamps = true;

    public function softDelete($id)
    {
        $data = [
            'updated_at' => date('Y-m-d H:i:s') // tanda sudah dihapus
        ];
        return $this->update($id, $data);
    }

    /**
     * Ambil data yang “belum dihapus”
     */
    public function findActive($id = null)
    {
        $builder = $this->builder();
        $builder->where('updated_at IS NULL');

        if ($id) {
            $builder->where($this->primaryKey, $id);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }
    // Hitung semua logbook
    public function countAllLogbook()
    {
        return $this->countAllResults();
    }

    // Hitung logbook hari ini berdasarkan guru pembimbing
    public function countLogbookTodayByGuru($guru_id)
    {
        return $this->db->table('logbook')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.guru_id', $guru_id)
            ->where('logbook.tanggal', date('Y-m-d')) // kolom logbook.tanggal bertipe DATE
            ->countAllResults();
    }


    // Statistik logbook berdasarkan status
    public function getStatistikGuru($guru_id)
    {
        $today = date('Y-m-d');

        // Total logbook hari ini
        $totalHariIni = $this->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.guru_id', $guru_id)
            ->where('DATE(logbook.tanggal)', $today)
            ->countAllResults();

        // Total pending
        $pending = $this->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.guru_id', $guru_id)
            ->where('logbook.status_verifikasi', 'pending')
            ->countAllResults();

        // Total disetujui
        $diterima = $this->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.guru_id', $guru_id)
            ->where('logbook.status_verifikasi', 'diterima')
            ->countAllResults();

        // Total ditolak
        $ditolak = $this->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.guru_id', $guru_id)
            ->where('logbook.status_verifikasi', 'ditolak')
            ->countAllResults();

        return [
            'totalHariIni' => $totalHariIni,
            'pending' => $pending,
            'diterima' => $diterima,
            'ditolak' => $ditolak
        ];
    }


    // Ambil semua logbook siswa bimbingan guru dengan filter
    public function getLogbookByGuru($guru_id, $filters = [], $perPage = 10)
    {
        $builder = $this->select('logbook.*, siswa.nama as nama_siswa, siswa.nis')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->where('magang.guru_id', $guru_id)
            ->orderBy('logbook.tanggal', 'DESC');

        if (!empty($filters['status'])) {
            $builder->where('logbook.status_verifikasi', $filters['status']);
        }
        if (!empty($filters['bulan'])) {
            $builder->where("EXTRACT(MONTH FROM logbook.tanggal) =", $filters['bulan']);
        }
        if (!empty($filters['tahun'])) {
            $builder->where("EXTRACT(YEAR FROM logbook.tanggal) =", $filters['tahun']);
        }
        if (!empty($filters['tanggal'])) {
            $builder->where("CAST(logbook.tanggal AS DATE) =", $filters['tanggal']);
        }

        return $builder->paginate($perPage);
    }

    // Detail logbook
    public function getDetail($id)
    {
        return $this->select('logbook.*, siswa.nama as nama_siswa, siswa.nis, magang.guru_id')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->where('logbook.id', $id)
            ->first();
    }


    public function getLogbookBySiswa($siswa_id, $status = null, $bulan = null, $tahun = null)
    {
        $this->select('logbook.*')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->where('magang.siswa_id', $siswa_id);

        if ($status)
            $this->where('logbook.status_verifikasi', $status);
        if ($bulan) {
            $this->where("EXTRACT(MONTH FROM logbook.tanggal) =", $bulan);
        }

        if ($tahun) {
            $this->where("EXTRACT(YEAR FROM logbook.tanggal) =", $tahun);
        }

        return $this; // return Model untuk paginate() aman
    }



    public function countLogbookByStatus($siswa_id)
    {
        $builder = $this->select('status_verifikasi, COUNT(*) as jumlah')
            ->join('magang', 'magang.id = logbook.magang_id')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->where('siswa.id', $siswa_id)
            ->groupBy('status_verifikasi')
            ->findAll();

        // Susun hasil biar rapi
        $result = [
            'total' => 0,
            'pending' => 0,
            'disetujui' => 0,
            'ditolak' => 0,
        ];

        foreach ($builder as $row) {
            $result['total'] += $row['jumlah'];
            if ($row['status_verifikasi'] === 'pending') {
                $result['pending'] = $row['jumlah'];
            } elseif ($row['status_verifikasi'] === 'disetujui') {
                $result['disetujui'] = $row['jumlah'];
            } elseif ($row['status_verifikasi'] === 'ditolak') {
                $result['ditolak'] = $row['jumlah'];
            }
        }

        return $result;
    }

    public function checkJurnalHariIni($siswa_id)
    {
        $today = date('Y-m-d');
        return $this->where('siswa_id', $siswa_id)
            ->where('tanggal', $today)
            ->first(); // jika ada jurnal, kembalikan data; kalau tidak ada, null
    }


    public function totalhariini()
    {
        $today = date('Y-m-d');

        // Total logbook hari ini (semua siswa)
        $totalHariIni = $this->where('DATE(logbook.tanggal)', $today)->countAllResults();

        return $totalHariIni;
    }




}
