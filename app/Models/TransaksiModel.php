<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'id_penyewa',
        'id_kamar',
        'no_transaksi',
        'tgl_masuk',
        'tgl_keluar',
        'durasi_sewa',
        'total_harga',
        'metode_pembayaran',
        'status_pembayaran',
        'tgl_pembayaran',
        'bukti_pembayaran',
        'status'
    ];

    public function getTransaksi($noTransaksi = false)
    {
        $this->select('transaksi.*, transaksi.id as transaksi_id,
        penyewa.*, penyewa.id as penyewa_id,
        kamar.*, kamar.id as kamar_id');

        $this->join('penyewa', 'penyewa.id = transaksi.id_penyewa');
        $this->join('kamar', 'kamar.id = transaksi.id_kamar');

        if ($noTransaksi == false) {
            return $this;
        }

        return $this->where(['no_transaksi' => $noTransaksi])->first();
    }

    public function getTransaksiByUser($id_penyewa)
    {
        return $this->select('transaksi.*, transaksi.id as transaksi_id, 
            penyewa.*, penyewa.id as penyewa_id, 
            kamar.*, kamar.id as kamar_id')
            ->join('penyewa', 'penyewa.id = transaksi.id_penyewa')
            ->join('kamar', 'kamar.id = transaksi.id_kamar')
            ->where('transaksi.id_penyewa', $id_penyewa)
            ->orderBy('transaksi.created_at', 'DESC')
            ->findAll();
    }
}
