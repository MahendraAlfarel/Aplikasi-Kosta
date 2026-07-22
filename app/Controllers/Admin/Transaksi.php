<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\KamarModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $kamarModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->kamarModel = new KamarModel();
    }

    public function index()
    {
        $currentPage = $this->request->getVar('page_transaksi') ? $this->request->getVar('page_transaksi') : 1;
        $data = [
            'title' => 'Data Transaksi Penyewaan',
            'transaksi' => $this->transaksiModel->getTransaksi()->paginate(5, 'transaksi'),
            'pager' => $this->transaksiModel->pager,
            'currentPage' => $currentPage
        ];
        return view('admin/transaksi/daftar', $data);
    }

    public function detail($id)
    {
        $data = [
            'title' => 'Detail Data Transaksi Penyewaan',
            'transaksi' => $this->transaksiModel->getTransaksi($id)
        ];

        if (empty($data['transaksi'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Transaksi Tidak Ditemukan');
        }

        return view('admin/transaksi/detail', $data);
    }

    public function update($id)
    {
        $transaksiLama = $this->transaksiModel->find($id);
        $idKamar = $transaksiLama['id_kamar'];

        $statusPembayaran = $this->request->getVar('status_pembayaran');
        $status = $this->request->getVar('status');

        if ($transaksiLama['status'] != 'Dibatalkan' && $transaksiLama['status'] != 'Selesai') {
            if ($statusPembayaran == 'Dibatalkan' || $status == 'Dibatalkan' || $status = 'Selesai') {
                $this->kamarModel->where('id', $idKamar)->set('sisa', 'sisa + 1', false)->update();
            }
        }

        $this->transaksiModel->save([
            'id' => $id,
            'status_pembayaran' => $statusPembayaran,
            'status' => $status
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(base_url('admin/transaksi'));
    }
}
