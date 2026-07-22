<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\App;
use App\Models\KamarModel;
use App\Models\PenyewaModel;
use App\Models\TransaksiModel;
use App\Models\AdminModel;

class Pages extends BaseController
{
    protected $kamarModel;
    protected $penyewaModel;
    protected $transaksiModel;
    protected $adminModel;

    public function __construct()
    {
        $this->kamarModel = new KamarModel();
        $this->penyewaModel = new PenyewaModel();
        $this->transaksiModel = new TransaksiModel();
        $this->adminModel = new AdminModel();
    }

    public function index()
    {
        $totalPendapatan = $this->transaksiModel->selectSum('total_harga')->where('status_pembayaran', 'Lunas')->get()->getRow()->total_harga;
        $jumlahKamar = $this->transaksiModel->where('status', 'Aktif')->where('status_pembayaran', 'Lunas')->countAllResults();

        $pendapatanBulanan = array_fill(0, 12, 0);
        $query = $this->transaksiModel->select('MONTH(tgl_pembayaran) as bulan, SUM(total_harga) as total')->where('status_pembayaran', 'Lunas')->where('YEAR(tgl_pembayaran)', date('Y'))->groupBy('MONTH(tgl_pembayaran)')->get()->getResultArray();
        foreach ($query as $row) {
            $pendapatanBulanan[$row['bulan'] - 1] = (int) $row['total'];
        }

        $aktif = $this->transaksiModel->where('status', 'Aktif')->countAllResults();
        $selesai = $this->transaksiModel->where('status', 'Selesai')->countAllResults();
        $dibatalkan = $this->transaksiModel->where('status', 'Dibatalkan')->countAllResults();

        $pieStatus = [$aktif, $selesai, $dibatalkan];

        $data = [
            'title' => 'Dashboard Admin',
            'totalPenyewa' => $this->penyewaModel->countAllResults(),
            'totalKamar' => $jumlahKamar,
            'totalTransaksi' => $this->transaksiModel->countAllResults(),
            'jumlahTransaksi' => $totalPendapatan,
            'chartPendapatan' => json_encode($pendapatanBulanan),
            'pieStatus' => json_encode($pieStatus)
        ];
        return view('/admin/dashboard', $data);
    }

    public function profil()
    {
        $id = session()->get('id_admin');

        $data = [
            'title' => 'Profil Admin',
            'profil' => $this->adminModel->find($id)
        ];
        return view('/admin/profil', $data);
    }
}
