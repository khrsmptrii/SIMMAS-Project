<?php

namespace App\Models;

use CodeIgniter\Model;

class schoolModel extends Model
{
    protected $table = 'school_settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['logo_url', 'nama_sekolah', 'alamat', 'telepon', 'email','website','kepala_sekolah','npsn'];
}
