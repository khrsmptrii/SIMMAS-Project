<?php

namespace App\Controllers\dudiController;

use App\Controllers\BaseController;
use App\Models\DudiModel;
use App\Models\SiswaModel;
use App\Models\MagangModel;

class dudiAdmin extends BaseController
{
    protected $dudiModel;
    protected $siswaModel;
    protected $magangModel;

    public function __construct()
    {
        $this->dudiModel = new DudiModel();
        $this->siswaModel = new SiswaModel();
        $this->magangModel = new MagangModel();
    }

    public function index()
    {
        $role = strtolower(session()->get('role'));
        $keyword = $this->request->getGet('keyword');

        $data['dudi'] = $this->dudiModel->getAllDudiWithInfo($keyword);

        if ($role === 'admin') {
            $data['cards'] = [
                'title' => 'Manajemen DUDI',
                'total_dudi' => $this->dudiModel->countAllDudi(),
                'siswa_magang' => $this->magangModel->countAktifMagang(),
                'dudi_aktif' => $this->dudiModel->countDudiAktif(),
                'dudi_nonaktif' => $this->dudiModel->countDudiNonAktif(),
            ];

            return view('Admin/dudi/dudi_admin', $data);
        } else {
            return "halo role tidak terdeteksi";
        }
    }




    public function create()
    {
        return view('Admin/Dudi/dudi_form');
    }

    // CREATE - simpan data
    public function store()
    {
        $data = [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
            'email' => $this->request->getPost('email'),
            'penanggung_jawab' => $this->request->getPost('penanggung_jawab'),
            'status' => $this->request->getPost('status'),
        ];

        $this->dudiModel->insert($data);

        return redirect()->to(base_url('dudi/admin'))
            ->with('success', 'Data berhasil ditambahkan');
    }



    // EDIT - tampil form
    public function edit($id)
    {
        $data = [
            'dudi' => $this->dudiModel->find($id)
        ];
        return view('Admin/Dudi/dudi_edit', $data);
    }

    // UPDATE - simpan perubahan
    public function update($id)
    {
        $this->dudiModel->update($id, [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
            'email' => $this->request->getPost('email'),
            'penanggung_jawab' => $this->request->getPost('penanggung_jawab'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/dudi/admin')->with('success', 'Data DUDI berhasil diperbarui');
    }



    // DELETE
    public function delete($id)
    {
        $dudi = $this->dudiModel->find($id);

        if ($dudi && $dudi['status'] !== 'pending') {
            $this->dudiModel->update($id, ['status' => 'pending']);

            return redirect()->to(base_url('dudi/admin'))
                ->with('success', 'Data DUDI berhasil dihapus.');
        }

        return redirect()->to(base_url('dudi/admin'))
            ->with('error', 'Data DUDI tidak ditemukan atau sudah dihapus.');
    }

    public function restore($id)
    {
        $dudi = $this->dudiModel->find($id);

        if ($dudi && $dudi['status'] === 'pending') {
            $this->dudiModel->update($id, ['status' => 'aktif']); // bisa pilih 'nonaktif' juga
            return redirect()->to(base_url('dudi/admin'))
                ->with('success', 'Data DUDI berhasil dikembalikan.');
        }

        return redirect()->to(base_url('dudi/admin'))
            ->with('error', 'Data DUDI tidak ditemukan atau tidak bisa direstore.');
    }



}