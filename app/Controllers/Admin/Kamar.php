<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KamarModel;

class Kamar extends BaseController
{
    protected $kamarModel;

    public function __construct()
    {
        $this->kamarModel = new KamarModel();
    }

    public function index()
    {
        $currentPage = $this->request->getVar('page_kamar') ? $this->request->getVar('page_kamar') : 1;
        $keyword = $this->request->getVar('keyword');
        if ($keyword) {
            $kamar = $this->kamarModel->search($keyword);
        } else {
            $kamar = $this->kamarModel;
        }
        $data = [
            'title' => 'Daftar Kamar',
            'kamar' => $kamar->paginate(5, 'kamar'),
            'pager' => $this->kamarModel->pager,
            'currentPage' => $currentPage
        ];
        return view('admin/kamar/index', $data);
    }

    public function detail($tipe)
    {
        $data = [
            'title' => 'Detail Data Kamar',
            'kamar' => $this->kamarModel->getKamar($tipe)
        ];

        if (empty($data['kamar'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Kamar Tidak Ditemukan');
        }

        return view('admin/kamar/detail', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Kamar',
            'validation' => $this->session->getFlashdata('validation') ?? \Config\Services::validation()
        ];

        return view('admin/kamar/tambah', $data);
    }

    public function save()
    {
        //Validasi
        if (!$this->validate(
            [
                'tipe' => ['rules' => 'required|is_unique[kamar.tipe]', 'errors' => ['required' => 'Tipe tidak boleh kosong', 'is_unique' => 'Tipe sudah ada']],
                'fasilitas' => ['rules' => 'required', 'errors' => ['required' => 'Fasilitas harus dipilih']],
                'harga' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Harga tidak boleh kosong', 'numeric' => 'Harga hanya boleh angka']],
                'deskripsi' => ['rules' => 'required', 'errors' => ['required' => 'Deskrispi tidak boleh kosong']],
                'jumlah' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Jumlah tidak boleh kosong', 'numeric' => 'Jumlah hanya boleh angka']],
                'gambar' => ['rules' => 'max_size[gambar,1024]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]', 'errors' => ['max_size' => 'Ukuran terlalu besar', 'is_image' => 'Yang anda pilih bukan gambar', 'mime_in' => 'Yang anda pilih bukan gambar']],
            ]
        )) {
            return redirect()->to(base_url('admin/kamar/tambah'))->withInput();
        }

        $fasilitas_list = $this->request->getVar('fasilitas');
        $fasilitas = ($fasilitas_list) ? implode(', ', $fasilitas_list) : '';

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar->getError() == 4) {
            $namaGambar = 'default.jpg';
        } else {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('img', $namaGambar);
        }

        $this->kamarModel->save([
            'tipe' => $this->request->getVar('tipe'),
            'fasilitas' => $fasilitas,
            'harga' => $this->request->getVar('harga'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'jumlah' => $this->request->getVar('jumlah'),
            'sisa' => $this->request->getVar('jumlah'),
            'gambar' => $namaGambar
        ]);

        session()->setFlashdata('pesan', 'Data berhasil disimpan');
        return redirect()->to(base_url('admin/kamar'));
    }

    public function ubah($tipe)
    {
        $data = [
            'title' => 'Form Ubah Data Admin',
            'validation' => $this->session->getFlashdata('validation') ?? \Config\Services::validation(),
            'kamar' => $this->kamarModel->getKamar($tipe)
        ];

        if (empty($data['kamar'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Kamar Tidak Ditemukan');
        }

        return view('admin/kamar/ubah', $data);
    }

    public function update($id)
    {
        //Validasi
        $kamarLama = $this->kamarModel->getKamar($this->request->getVar('tipe'));
        if ($kamarLama['tipe'] == $this->request->getVar('tipe')) {
            $rule_tipe = 'required';
        } else {
            $rule_tipe = 'required|is_unique[kamar.tipe]';
        }

        if (!$this->validate(
            [
                'tipe' => ['rules' => $rule_tipe, 'errors' => ['required' => 'Kamar Tipe tidak boleh kosong', 'is_unique' => 'Kamar Tipe sudah ada']],
                'fasilitas' => ['rules' => 'required', 'errors' => ['required' => 'Fasilitas harus dipilih']],
                'harga' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Harga tidak boleh kosong', 'numeric' => 'Harga hanya boleh angka']],
                'deskripsi' => ['rules' => 'required', 'errors' => ['required' => 'Deskrispi tidak boleh kosong']],
                'jumlah' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Jumlah tidak boleh kosong', 'numeric' => 'Jumlah hanya boleh angka']],
                'sisa' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Jumlah Sisa tidak boleh kosong', 'numeric' => 'Sisa hanya boleh angka']],
                'gambar' => ['rules' => 'max_size[gambar,1024]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]', 'errors' => ['max_size' => 'Ukuran terlalu besar', 'is_image' => 'Yang anda pilih bukan gambar', 'mime_in' => 'Yang anda pilih bukan gambar']],
            ]
        )) {
            return redirect()->to(base_url('admin/kamar/ubah/' . $this->request->getVar('tipe')))->withInput();
        }

        $fasilitas_list = $this->request->getVar('fasilitas');
        $fasilitas = ($fasilitas_list) ? implode(', ', $fasilitas_list) : '';

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar->getError() == 4) {
            $namaGambar = $this->request->getVar('gambarLama');
        } else {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('img', $namaGambar);
            unlink('img/' . $this->request->getVar('gambarLama'));
        }

        $this->kamarModel->save([
            'id' => $id,
            'tipe' => $this->request->getVar('tipe'),
            'fasilitas' => $fasilitas,
            'harga' => $this->request->getVar('harga'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'jumlah' => $this->request->getVar('jumlah'),
            'sisa' => $this->request->getVar('sisa'),
            'gambar' => $namaGambar
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(base_url('admin/kamar'));
    }

    public function delete($id)
    {
        $kamar = $this->kamarModel->find($id);

        if (!$kamar) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data tidak ditemukan');
        }

        $this->kamarModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to(base_url('admin/kamar'));
    }
}
