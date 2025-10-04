<?php

namespace App\Models;

use CodeIgniter\Model;

class siswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['user_id', 'nama', 'kelas', 'jurusan','nis','alamat','telepon'];


    public function AllSiswa()
    {
        return $this->db->table('siswa')
            ->select('siswa.id, siswa.user_id, siswa.nama, siswa.kelas, siswa.jurusan, users.email')
            ->join('users', 'users.id = siswa.user_id', 'left')
            ->orderBy('siswa.id', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function countAllSiswa()
    {
        return $this->db->table('siswa')
            ->join('users', 'users.id = siswa.user_id', 'right')
            ->where('users.role', 'siswa')
            ->countAllResults();
    }

    public function getSiswaByUserId($userId)
    {
        return $this->where('user_id', $userId)->first();
    }

}
