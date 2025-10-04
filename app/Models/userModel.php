<?php

namespace App\Models;

use CodeIgniter\Model;

class userModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password', 'role', 'email_verified_at'];


    public function AllUsers($keyword = null, $role_filter = null)
    {
        $builder = $this->db->table('users u')
            ->select("u.*, 
            CASE 
                WHEN u.role = 'admin' THEN 'admin'
                WHEN g.id IS NOT NULL THEN 'guru'
                WHEN s.id IS NOT NULL THEN 'siswa'
                ELSE 'unknown'
            END AS role_name")
            ->join('guru g', 'g.user_id = u.id', 'left')
            ->join('siswa s', 's.user_id = u.id', 'left');

        // 🔎 Pencarian bebas
        if ($keyword) {
            $builder->groupStart()
                ->like('u.name', strtolower($keyword))
                ->orLike('u.email', strtolower($keyword))
                ->orLike('role_name', strtolower($keyword))
                ->groupEnd();
        }

        // ✅ Filter berdasarkan role
        if ($role_filter) {
            $builder->where("(
            (u.role = 'admin' AND '$role_filter' = 'admin')
            OR (g.id IS NOT NULL AND '$role_filter' = 'guru')
            OR (s.id IS NOT NULL AND '$role_filter' = 'siswa')
        )");
        }

        return $builder->orderBy('u.created_at', 'DESC')->get()->getResultArray();
    }


    public function countByRole($role)
    {
        return $this->where('role', $role)->countAllResults();
    }
}
