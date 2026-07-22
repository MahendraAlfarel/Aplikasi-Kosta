<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\KamarModel;
use CodeIgniter\I18n\Time;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $kamarModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->kamarModel = new KamarModel();
    }

    public function save()
    {
        if (!$this->validate(
            [
                'nama' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'no_hp' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Nomor Headphone tidak boleh kosong', 'numeric' => 'Nomor Headphone hanya boleh angka']],
                'kamar' => ['rules' => 'required', 'errors' => ['required' => 'Tipe Kamar harus dipilih']],
                'harga' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'durasi' => ['rules' => 'required', 'errors' => ['required' => 'Durasi harus dipilih']],
                'total' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'tgl_msk' => ['rules' => 'required', 'errors' => ['required' => 'Tanggal Masuk harus dipilih']],
                'tgl_klr' => ['rules' => 'required', 'errors' => ['required' => 'Tanggal Keluar harus dipili']],
                'metode' => ['rules' => 'required', 'errors' => ['required' => 'Metode Pembayaran harus dipilih']]
            ]
        )) {
            return redirect()->to(base_url('/pesan'))->withInput();
        }
        $noTransaksi = strtoupper(uniqid());
        $idKamar = $this->request->getVar('kamar');

        $this->transaksiModel->save([
            'id_penyewa' => $this->request->getVar('user'),
            'id_kamar' => $idKamar,
            'no_transaksi' => $noTransaksi,
            'durasi_sewa' => $this->request->getVar('durasi'),
            'total_harga' => preg_replace('/[^0-9]/', '', $this->request->getVar('total')),
            'tgl_masuk' => $this->request->getVar('tgl_msk'),
            'tgl_keluar' => $this->request->getVar('tgl_klr'),
            'metode_pembayaran' => $this->request->getVar('metode'),
            'status_pembayaran' => 'Menunggu Pembayaran',
            'status' => 'Aktif'
        ]);
        $dataKamar = $this->kamarModel->find($idKamar);
        $sisaBaru = $dataKamar['sisa'] - 1;
        $this->kamarModel->save([
            'id' => $idKamar,
            'sisa' => $sisaBaru
        ]);

        return redirect()->to(base_url('/pembayaran/' . $noTransaksi));
    }

    public function pembayaran($noTransaksi)
    {
        $data = [
            'title' => 'Pembayaran',
            'transaksi' => $this->transaksiModel->getTransaksi($noTransaksi)
        ];
        return view('user/pembayaran', $data);
    }

    public function update($id)
    {
        if (!$this->validate(
            [
                'bukti' =>  ['rules' => 'max_size[bukti,1024]|is_image[bukti]|mime_in[bukti,image/jpg,image/jpeg,image/png]', 'errors' => ['max_size' => 'Ukuran terlalu besar', 'is_image' => 'Yang anda pilih bukan gambar', 'mime_in' => 'Yang anda pilih bukan gambar']]
            ]
        )) {
            return redirect()->to(base_url('/pembayaran/' . $id))->withInput();
        }

        $fileGambar = $this->request->getFile('bukti');
        if ($fileGambar->getError() == 4) {
            $namaGambar = 'default.jpg';
        } else {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('img/bukti', $namaGambar);
        }

        $this->transaksiModel->save([
            'id' => $id,
            'bukti_pembayaran' => $namaGambar,
            'tgl_pembayaran' => Time::now(),
            'status_pembayaran' => 'Menunggu Konfirmasi'
        ]);

        return redirect()->to(base_url('/'));
    }
}
