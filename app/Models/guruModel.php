<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'nama', 'nip', 'alamat', 'telepon'];

    // Ambil semua guru dengan data user
    public function AllGuru()
    {
        return $this->db->table('guru')
            ->select('guru.id, guru.user_id, guru.nama, guru.nip, guru.alamat, guru.telepon, users.email, users.status')
            ->join('users', 'users.id = guru.user_id', 'left')
            ->orderBy('guru.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    // Hitung total guru (role guru di users)
    public function countAllGuru()
    {
        return $this->db->table('guru')
            ->join('users', 'users.id = guru.user_id', 'left')
            ->where('users.role', 'guru')
            ->countAllResults();
    }
}
