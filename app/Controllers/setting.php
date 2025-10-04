<?php

namespace App\Controllers;

use App\Models\schoolModel;
use CodeIgniter\Controller;

class setting extends Controller
{
    protected $schoolModel;

    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
    }

    public function index()
    {
        $school = $this->schoolModel->first(); // ambil 1 data
        return view('Admin/setting/main_setting', ['school' => $school]);
    }

    public function edit($id)
    {
        $school = $this->schoolModel->find($id);
        return view('Admin/setting/edit_setting', ['school' => $school]);
    }

    public function update($id)
    {
        $data = [
            'logo_url' => $this->request->getPost('logo_url'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
            'email' => $this->request->getPost('email'),
            'website' => $this->request->getPost('website'),
            'kepala_sekolah' => $this->request->getPost('kepala_sekolah'),
            'npsn' => $this->request->getPost('npsn'),
            'title' => 'Pengaturan Sekolah',
        ];

        $this->schoolModel->update($id, $data);

        return redirect()->to('/settings')->with('success', 'Pengaturan sekolah berhasil diperbarui!');
    }
}
