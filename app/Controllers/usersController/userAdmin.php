<?php

namespace App\Controllers\usersController;

use App\Controllers\BaseController;

use App\Models\userModel;


class userAdmin extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel= new userModel();
    }

    public function index()
    {
        $role = strtolower(session()->get('role'));
        $keyword = $this->request->getGet('keyword');
        $role_filter = $this->request->getGet('role_filter'); // ✅ ambil role dari dropdown

        $data = [
            'title' => "Manajemen User " . ucfirst($role),
            'role' => $role,
            'tanggal' => date('d-m-Y'),
            'keyword' => $keyword,
            'role_filter' => $role_filter
        ];

        if ($role === 'admin') {
            $data['users'] = $this->userModel->AllUsers($keyword, $role_filter);
            return view('Admin/manage_user/manajemen_user', $data);
        } else {
            return "halo role tidak terdeteksi";
        }
    }




    public function create()
    {
        return view('Admin/manage_user/create_user');
    }

    // CREATE - simpan data
    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email|is_unique[users.email]',
            'role' => 'required',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'email_verified_at' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // cek status verifikasi
        $status = $this->request->getPost('email_verified_at');
        $verifiedAt = ($status === 'done') ? date('Y-m-d H:i:s') : null;

        $data['cards'] = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'email_verified_at' => $verifiedAt,
        ];

        $this->userModel->insert($data);

        return redirect()->to(base_url('users/admin'))
            ->with('success', 'Data berhasil ditambahkan');
    }


    public function edit($id)
    {
        $data = [
            'users' => $this->userModel->find($id)
        ];
        return view('Admin/manage_user/edit_user', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to(base_url('users/admin'))->with('error', 'User tidak ditemukan.');
        }

        // Data umum
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
        ];

        // Password (opsional, jika diisi baru update)
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        }

        // ✅ Email verification logic
        if (empty($user['email_verified_at'])) {
            // Kalau BELUM diverifikasi, boleh update dari form
            $email_verified_at = $this->request->getPost('email_verified_at');
            if (!empty($email_verified_at)) {
                $data['email_verified_at'] = $email_verified_at;
            }
        } else {
            // Kalau SUDAH diverifikasi → abaikan input form, tetap pakai data lama
            $data['email_verified_at'] = $user['email_verified_at'];
        }

        $this->userModel->update($id, $data);

        return redirect()->to(base_url('users/admin'))
            ->with('success', 'Data user berhasil diperbarui.');
    }



    public function delete($id)
    {
        $userModel = new UserModel();

        // Cek apakah user ada
        $user = $userModel->find($id);
        if ($user) {
            $userModel->delete($id);
            return redirect()->to('/users/admin')->with('success', 'User berhasil dihapus.');
        } else {
            return redirect()->to('/users/admin')->with('error', 'User tidak ditemukan.');
        }
    }









}