<?php

namespace App\Controllers\usersController;

use App\Controllers\BaseController;
use App\Models\UserModel;

class verify extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // kirim email verifikasi
    public function sendVerification($userId)
    {
        $user = $this->userModel->find($userId);
        if (!$user)
            return redirect()->back()->with('error', 'User tidak ditemukan.');

        $email = \Config\Services::email();
        $email->setTo($user['email']);
        $email->setSubject("Verifikasi Email Akun Anda");
        $email->setMailType('html');

        $verificationLink = base_url("verify-email/{$user['id']}");

        $email->setMessage("
            <h3>Halo, {$user['name']}</h3>
            <p>Klik link berikut untuk verifikasi email:</p>
            <p><a href='{$verificationLink}'>Verifikasi Email</a></p>
        ");

        $email->send();
        return redirect()->back()->with('success', 'Email verifikasi telah dikirim.');
    }

    // proses klik link
    public function verify($userId)
    {
        $user = $this->userModel->find($userId);
        if (!$user)
            return redirect()->to('/')->with('error', 'User tidak ditemukan.');

        if (!empty($user['email_verified_at'])) {
            return redirect()->to('/')->with('info', 'Email sudah diverifikasi.');
        }

        $this->userModel->update($userId, ['email_verified_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/')->with('success', 'Email berhasil diverifikasi.');
    }
}
