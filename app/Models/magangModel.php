<?php

namespace App\Models;

use CodeIgniter\Model;

class magangModel extends Model
{
    protected $table = 'magang';
    protected $primaryKey = 'id';

    // Kolom yang boleh diinsert/update
    protected $allowedFields = [
        'siswa_id',
        'dudi_id',
        'guru_id',
        'status',
        'nilai_akhir',
        'tanggal_mulai',
        'tanggal_selesai'
    ];

   

    // Hitung semua magang
    public function countAllMagang()
    {
        return $this->countAllResults();
    }

    // Hitung magang aktif (status = 'berlangsung')
    public function countAktifMagang()
    {
        return $this->where('status', 'berlangsung')->countAllResults();
    }



    // Ambil daftar magang terbaru, limit misal 5
    public function getMagangTerbaru($limit = 5)
    {
        return $this->select('magang.*, siswa.nama as siswa_nama, dudi.nama_perusahaan as dudi_nama')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->join('dudi', 'dudi.id = magang.dudi_id')
            ->orderBy('tanggal_mulai', 'DESC')
            ->limit($limit)
            ->findAll();
    }


    public function getAllMagangWithRelasi($keyword = null, $status = null, $guru_id = null, $role = null)
    {
        $builder = $this->select('
        magang.*,
        siswa.nama AS nama_siswa,
        siswa.nis AS nis,
        siswa.kelas AS kelas,
        siswa.jurusan AS jurusan,
        guru.nama AS nama_guru,
        guru.nip as nip_guru,
        dudi.nama_perusahaan AS nama_dudi
    ')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->join('guru', 'guru.id = magang.guru_id', 'left') // biar yang null ikut
            ->join('dudi', 'dudi.id = magang.dudi_id');

        // 🔹 Filter: guru hanya lihat siswa bimbingannya atau yang belum ada pembimbing
        if ($role === 'guru' && $guru_id) {
            $builder->groupStart()
                ->where('magang.guru_id', $guru_id)
                ->orWhere('magang.guru_id IS NULL')
                ->groupEnd();
        }

        // 🔹 Filter keyword
        if ($keyword) {
            $builder->groupStart()
                ->like('LOWER(siswa.nama)', strtolower($keyword))
                ->orLike('LOWER(siswa.nis)', strtolower($keyword))
                ->orLike('LOWER(siswa.kelas)', strtolower($keyword))
                ->orLike('LOWER(siswa.jurusan)', strtolower($keyword))
                ->orLike('LOWER(guru.nama)', strtolower($keyword))
                ->orLike('LOWER(guru.nip)', strtolower($keyword))
                ->orLike('LOWER(dudi.nama_perusahaan)', strtolower($keyword))
                ->groupEnd();
        }

        // 🔹 Filter status
        if ($status) {
            $builder->where('magang.status', $status);
        }

        return $builder->orderBy('magang.id', 'ASC')->findAll();
    }



    public function getMagangDetail($id)
    {
        return $this->select('
            magang.*,
            siswa.nama AS nama_siswa,
            siswa.nis AS nis,
            siswa.kelas AS kelas,
            siswa.jurusan AS jurusan,
            guru.nama AS nama_guru,
            guru.nip as nip_guru,
            dudi.nama_perusahaan AS nama_dudi,
            dudi.alamat, dudi.telepon, dudi.email
        ')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->join('guru', 'guru.id = magang.guru_id')
            ->join('dudi', 'dudi.id = magang.dudi_id')
            ->where('magang.id', $id)
            ->first();
    }

    public function countByGuru($guruId)
    {
        return $this->where('guru_id', $guruId)->countAllResults();
    }


    public function getMagangBySiswa($siswaId)
    {
        return $this->select('
        magang.*,
        siswa.nama as nama_siswa,
        siswa.nis,
        siswa.kelas,
        siswa.jurusan,
        dudi.nama_perusahaan as nama_dudi,
        dudi.alamat as alamat_dudi,
        magang.tanggal_mulai,
        magang.tanggal_selesai,
        magang.status,
        magang.nilai_akhir
    ')
            ->join('siswa', 'siswa.id = magang.siswa_id')
            ->join('dudi', 'dudi.id = magang.dudi_id')
            ->where('magang.siswa_id', $siswaId)
            ->first(); // pakai first() bukan findAll()
    }



    // public function getMagangBySiswa($siswaId)
    // {
    //     return $this->where('siswa_id', $siswaId)->first();
    // }

    public function countBySiswa($siswaId)
    {
        return $this->where('siswa_id', $siswaId)->countAllResults();
    }



    public function countSiswaRegistrations($siswa_id)
    {
        return $this->where('siswa_id', $siswa_id)->countAllResults();
    }

    public function register($data)
    {
        // Cek siswa maksimal 3 pendaftaran
        if ($this->countSiswaRegistrations($data['siswa_id']) >= 3) {
            return false; // tidak boleh mendaftar lebih dari 3
        }
        return $this->insert($data);
    }

    public function getApprovedByGuru($guru_id)
    {
        return $this->where('guru_id', $guru_id)
            ->where('status', 'approved')
            ->findAll();
    }
    


}
