<?php

namespace App\Controllers;

use App\Models\guruModel;
use App\Models\siswaModel;
use CodeIgniter\Controller;

class registerController extends Controller
{

    public function index()
    {
        return view('register');
    }

    public function simpan()
    {
        $role = $this->request->getPost('role');
        $email = $this->request->getPost('email');
        $password = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        $nama = $this->request->getPost('nama');
        $alamat = $this->request->getPost('alamat');
        $telepon = $this->request->getPost('telepon');
        $nip = $this->request->getPost('nip');
        $nis = $this->request->getPost('nis');
        $kelas = $this->request->getPost('kelas');
        $jurusan = $this->request->getPost('jurusan');

        // Simpan user ke tabel users
        $db = \Config\Database::connect();
        // Simpan user ke tabel users
        $db = \Config\Database::connect();
        $db->table('users')->insert([
            'name' => $nama,   // WAJIB karena kolom users.name NOT NULL
            'email' => $email,
            'password' => $password,
            'role' => $role
            
        ]);

        if ($db->affectedRows() <= 0) {
            var_dump($db->error());
            exit;
        }

        $user_id = $db->insertID(); // ambil ID user terakhir


        if ($role === 'guru') {
            $guruModel = new guruModel();
            $guruModel->insert([
                'user_id' => $user_id,
                'nama' => $nama,
                'alamat' => $alamat,
                'telepon' => $telepon,
                'nip' => $nip,
            ]);
        } elseif ($role === 'siswa') {
            $siswaModel = new siswaModel();
            $siswaModel->insert([
                'user_id' => $user_id,
                'nama' => $nama,
                'alamat' => $alamat,
                'telepon' => $telepon,
                'nis' => $nis,
                'kelas' => $kelas,
                'jurusan' => $jurusan,
            ]);
        }

        return  "Sukses simpan data!, tunggu verifikasi dari admin.";

    }

}
