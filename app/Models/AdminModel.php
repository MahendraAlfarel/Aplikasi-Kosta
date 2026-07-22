<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'no_hp', 'jk', 'username', 'password', 'role_id', 'is_active'];

    public function getAdmin($id = false)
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

        return $this->table('admin')->like('nama', $keyword);
    }
}
