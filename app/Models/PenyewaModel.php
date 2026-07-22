<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyewaModel extends Model
{
    protected $table = 'penyewa';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'no_hp', 'jk', 'alamat', 'username', 'password', 'role_id', 'is_active'];

    public function getPenyewa($id = false)
    {
        if ($id == false) {
            return $this->findAll();
        }

        return $this->where(['id' => $id])->first();
    }

    public function search($keyword)
    {
        // $builder = $this->table('penyewa');
        // $builder->like('nama', $keyword);
        // return $builder;

        return $this->table('penyewa')->like('nama', $keyword);
    }
}
