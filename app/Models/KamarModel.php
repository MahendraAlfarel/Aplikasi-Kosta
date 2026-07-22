<?php

namespace App\Models;

use CodeIgniter\Model;

class KamarModel extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['tipe', 'fasilitas', 'harga', 'deskripsi', 'jumlah', 'sisa', 'gambar'];

    public function getKamar($tipe = false)
    {
        if ($tipe == false) {
            return $this->findAll();
        }

        return $this->where(['tipe' => $tipe])->first();
    }

    public function search($keyword)
    {
        // $builder = $this->table('penyewa');
        // $builder->like('nama', $keyword);
        // return $builder;

        return $this->table('kamar')->like('tipe', $keyword);
    }
}
