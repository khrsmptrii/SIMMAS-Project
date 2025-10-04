<?php

namespace App\Models;

use CodeIgniter\Model;

class dudiModel extends Model
{
    protected $table = 'dudi';
    protected $primaryKey = 'id';
    public $useAutoIncrement = true;
    protected $allowedFields = ['nama_perusahaan', 'alamat', 'telepon', 'email', 'status', 'penanggung_jawab','kuota','deskripsi'];

    public function countAllDudi()
    {
        return $this->countAllResults();
    }

    public function countDudiAktif()
    {
        return $this->where('LOWER(status)', 'aktif')
            ->countAllResults();
    }

    public function countDudiNonAktif()
    {
        return $this->where('LOWER(status)', 'nonaktif')
            ->countAllResults();
    }

    public function getDudiAktifDenganJumlahSiswa()
    {
        return $this->select('dudi.nama_perusahaan AS nama, COUNT(magang.id) AS jumlah, dudi.alamat, dudi.telepon,dudi.email')
            ->join('magang', 'magang.dudi_id = dudi.id', 'left')
            ->where('dudi.status', 'aktif')
            ->groupBy('dudi.id, dudi.nama_perusahaan')
            ->findAll();
    }

    public function getDudiTidakAktif()
    {
        return $this->select('dudi.nama_perusahaan AS nama, COUNT(magang.id) AS jumlah, dudi.alamat, dudi.telepon,dudi.email')
            ->join('magang', 'magang.dudi_id = dudi.id', 'left')
            ->where('dudi.status', 'nonaktif')
            ->groupBy('dudi.id, dudi.nama_perusahaan')
            ->findAll();
    }

    public function getAllDudiWithInfo($keyword = null)
    {
        $builder = $this->select('
            dudi.id,
            dudi.nama_perusahaan,
            dudi.alamat,
            dudi.telepon,
            dudi.email,
            dudi.penanggung_jawab,
            dudi.status,
            dudi.kuota,
            dudi.deskripsi,
            COUNT(magang.id) as jumlah_siswa
        ')
            ->join('magang', 'magang.dudi_id = dudi.id', 'left')
            ->groupBy('dudi.id, dudi.nama_perusahaan, dudi.alamat, dudi.telepon, dudi.email, dudi.penanggung_jawab, dudi.status, dudi.kuota, dudi.deskripsi');

        if ($keyword) {
            $keyword = strtolower($keyword); // ubah keyword ke huruf kecil

            $builder->where("LOWER(dudi.nama_perusahaan) LIKE '%{$keyword}%'")
                ->orWhere("LOWER(dudi.penanggung_jawab) LIKE '%{$keyword}%'")
                ->orWhere("LOWER(dudi.alamat) LIKE '%{$keyword}%'");
        }

        $builder->whereIn('dudi.status', ['aktif', 'nonaktif','pending']);

        return $builder->findAll();
    }



    public function getsiswaDudiByGuru($guru_id)
    {
        $builder = $this->db->table('dudi');
        $builder->select('
        dudi.id,
        dudi.nama_perusahaan,
        dudi.alamat,
        dudi.telepon,
        dudi.email,
        dudi.penanggung_jawab,
        dudi.status,
        COUNT(siswa.id) as jumlah_siswa
    ');
        $builder->join('magang', 'magang.dudi_id = dudi.id', 'left');
        $builder->join('siswa', 'siswa.id = magang.siswa_id', 'left');
        $builder->where('siswa.user_id', $guru_id);
        $builder->groupBy('dudi.id, dudi.nama_perusahaan, dudi.alamat, dudi.telepon, dudi.email, dudi.penanggung_jawab, dudi.status');

        $query = $builder->get();

        if (!$query) {
            // kalau query error, tampilkan debug
            throw new \Exception($this->db->getLastQuery());
        }

        return $query->getResultArray();
    }


    public function getJumlahDudiByGuru($guru_id)
    {
        return $this->select('COUNT(DISTINCT dudi.id) as jumlah_dudi')
            ->join('magang', 'magang.dudi_id = dudi.id', 'inner')
            ->join('siswa', 'siswa.id = magang.siswa_id', 'inner')
            ->where('magang.guru_id', $guru_id) // ambil berdasarkan guru_id
            ->get()
            ->getRowArray()['jumlah_dudi']; // ambil hasilnya
    }




    public function getRataRataSiswaPerDudiByGuru($guru_id)
    {
        return $this->select('AVG(jumlah_siswa) as rata_rata')
            ->fromSubquery(
                $this->select('dudi.id, COUNT(siswa.id) as jumlah_siswa')
                    ->join('magang', 'magang.dudi_id = dudi.id', 'inner')
                    ->join('siswa', 'siswa.id = magang.siswa_id', 'inner')
                    ->where('siswa.guru_id', $guru_id)
                    ->groupBy('dudi.id'),
                'subquery'
            )
            ->first();
    }

    public function getAllDudi()
    {
        return $this->findAll();
    }

    public function dudiguru($guru_id)
    {
        return $this->select('
            dudi.id,
            dudi.nama_perusahaan,
            dudi.alamat,
            dudi.telepon,
            dudi.email,
            dudi.penanggung_jawab,
            COUNT(magang.id) as jumlah_siswa
        ')
            ->join('magang', 'magang.dudi_id = dudi.id', 'inner') // hanya yang ada siswa
            ->where('magang.guru_id', $guru_id) // filter berdasarkan guru pembimbing
            ->groupBy('dudi.id, dudi.nama_perusahaan, dudi.alamat, dudi.telepon, dudi.email, dudi.penanggung_jawab')
            ->findAll();
    }








}
