<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use Config\App;
use App\Models\KamarModel;
use App\Models\PenyewaModel;
use App\Models\TransaksiModel;

class Pages extends BaseController
{
    protected $kamarModel;
    protected $penyewaModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->kamarModel = new KamarModel();
        $this->penyewaModel = new PenyewaModel();
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $data = ['title' => 'Home'];
        return view('user/home', $data);
    }

    public function about()
    {
        $data = ['title' => 'About Us'];
        return view('user/about', $data);
    }

    public function contact()
    {
        $data = ['title' => 'Contact Us'];
        return view('user/contact', $data);
    }

    public function list()
    {
        $data = [
            'title' => 'List Kamar',
            'kamar' => $this->kamarModel->getKamar()
        ];
        return view('user/list', $data);
    }

    public function registrasi()
    {
        $data = [
            'title' => 'Registrasi',
            'validation' => $this->session->getFlashdata('validation') ?? \Config\Services::validation()
        ];
        return view('user/registrasi', $data);
    }

    public function login()
    {
        $data = [
            'title' => 'Login Kosta',
        ];

        if (session()->get('id_user')) {
            return redirect()->to(base_url('/'));
        }

        return view('user/login', $data);
    }

    public function pesan()
    {
        $id = session()->get('id_user');
        $data = [
            'title' => 'Pesan Kamar',
            'profil' => $this->penyewaModel->find($id),
            'kamar' => $this->kamarModel->findAll(),
            'validation' => $this->session->getFlashdata('validation') ?? \Config\Services::validation()
        ];
        return view('user/pesan', $data);
    }

    public function profil()
    {
        $id = session()->get('id_user');
        $data = [
            'title' => 'Profil',
            'profil' => $this->penyewaModel->find($id)
        ];
        return view('user/profil', $data);
    }

    public function edit()
    {
        $id = session()->get('id_user');
        $data = [
            'title' => 'Profil',
            'profil' => $this->penyewaModel->find($id)
        ];
        return view('user/edit', $data);
    }

    public function transaksi()
    {
        $id = session()->get('id_user');
        $data = [
            'title' => 'Profil',
            'profil' => $this->penyewaModel->find($id),
            'transaksi' => $this->transaksiModel->getTransaksiByUser($id)
        ];
        return view('user/transaksi', $data);
    }
}
