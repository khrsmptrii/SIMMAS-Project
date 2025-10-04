<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;
use App\Models\guruModel;
use App\Models\siswaModel;

class login extends Controller
{
    public function index()
    {
        return view('form_login');
    }

    public function auth()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $db = Database::connect();
        $user = $db->table('users')->where('email', $email)->get()->getRow();

        if ($user) {
            // cek password
            if (password_verify($password, $user->password)) {

                // cek verifikasi
                if ($user->email_verified_at === null) {
                    return redirect()->back()->with('error', 'Akun belum diverifikasi admin.');
                }

                // default data session
                $sessionData = [
                    'id'=> $user->id,
                    'nama' => $user->name,
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'role' => $user->role,
                    'logged_in' => true
                ];

                // kalau role guru → cari guru_id
                // setelah user berhasil login
                if ($user->role === 'guru') {
                    $guruModel = new guruModel();
                    $guru = $guruModel->where('user_id', $user->id)->first();
                    if ($guru) {
                        session()->set('guru_id', $guru['id']);
                    }
                }


                if ($user->role === 'siswa') {
                    $siswaModel = new SiswaModel();
                    $siswa = $siswaModel->where('user_id', $user->id)->first();
                    if ($siswa) {
                        session()->set('siswa_id', $siswa['id']); // simpan siswa_id di session
                    }
                }



                session()->set($sessionData);
                // dd(session()->get());


                return redirect()->to('/dashboard');
            } else {
                return redirect()->back()->with('error', 'Password salah.');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
