<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Admin extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    public function index()
    {
        $currentPage = $this->request->getVar('page_admin') ? $this->request->getVar('page_admin') : 1;
        $keyword = $this->request->getVar('keyword');
        if ($keyword) {
            $admin = $this->adminModel->search($keyword);
        } else {
            $admin = $this->adminModel;
        }
        $data = [
            'title' => 'Data Admin',
            'admin' => $admin->paginate(5, 'admin'),
            'pager' => $this->adminModel->pager,
            'currentPage' => $currentPage
        ];
        return view('admin/admin/index', $data);
    }

    public function detail($id)
    {
        $data = [
            'title' => 'Detail Data Admin',
            'admin' => $this->adminModel->getAdmin($id)
        ];

        if (empty($data['admin'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Admin Tidak Ditemukan');
        }

        return view('admin/admin/detail', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Admin',
            'validation' => $this->session->getFlashdata('validation') ?? \Config\Services::validation()
        ];

        return view('admin/admin/tambah', $data);
    }

    public function save()
    {
        //Validasi
        if (!$this->validate(
            [
                'nama' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'no_hp' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Nomor Headphone tidak boleh kosong', 'numeric' => 'Nomor Headphone hanya boleh angka']],
                'jk' => ['rules' => 'required', 'errors' => ['required' => 'Jenis Kelamin harus dipilih']],
                'username' => ['rules' => 'required|alpha_dash|is_unique[admin.username]', 'errors' => ['required' => 'Username tidak boleh kosong', 'alpha_dash' => 'Username tidak boleh menggunakan spasi', 'is_unique' => 'Username sudah digunakan']],
                'password' => ['rules' => 'required|min_length[5]|matches[password2]', 'errors' => ['required' => 'Password tidak boleh kosong', 'min_length' => 'Password tidak boleh kurang dari 5', 'matches' => 'Konfirmasi Password tidak sesuai']],
                'password2' => ['rules' => 'required', 'errors' => ['required' => 'Konfirmasi Password tidak boleh kosong']]
            ]
        )) {
            return redirect()->to(base_url('admin/admin/tambah'))->withInput();
        }

        $this->adminModel->save([
            'nama' => $this->request->getVar('nama'),
            'no_hp' => $this->request->getVar('no_hp'),
            'jk' => $this->request->getVar('jk'),
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role_id' => 1,
            'is_active' => 1
        ]);

        session()->setFlashdata('pesan', 'Data berhasil disimpan');
        return redirect()->to(base_url('admin/admin/'));
    }

    public function ubah($id)
    {
        $data = [
            'title' => 'Form Ubah Data Admin',
            'admin' => $this->adminModel->getAdmin($id),
            'validation' => $this->session->getFlashdata('validation') ?? \Config\Services::validation()
        ];

        if (empty($data['admin'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Admin Tidak Ditemukan');
        }

        return view('admin/admin/ubah', $data);
    }

    public function update($id)
    {
        //Validasi
        $adminLama = $this->adminModel->getAdmin($this->request->getVar('id'));
        if ($adminLama['username'] == $this->request->getVar('username')) {
            $rule_username = 'required|min_length[5]|alpha_dash';
        } else {
            $rule_username = 'required|min_length[5]|alpha_dash|is_unique[admin.username]';
        }

        if (!$this->validate(
            [
                'nama' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'no_hp' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Nomor Headphone tidak boleh kosong', 'numeric' => 'Nomor Headphone hanya boleh angka']],
                'jk' => ['rules' => 'required', 'errors' => ['required' => 'Jenis Kelamin harus dipilih']],
                'username' => ['rules' => $rule_username, 'errors' => ['required' => 'Username tidak boleh kosong', 'min_length' => 'Username tidak boleh kurang dari 5', 'alpha_dash' => 'Username tidak boleh menggunakan spasi', 'is_unique' => 'Username sudah digunakan']],
                'password' => ['rules' => 'permit_empty|min_length[5]|matches[password2]', 'errors' => ['required' => 'Password tidak boleh kosong', 'min_length' => 'Password tidak boleh kurang dari 5', 'matches' => 'Konfirmasi Password tidak sesuai']]
            ]
        )) {
            return redirect()->to(base_url('admin/admin/ubah/' . $this->request->getVar('id')))->withInput();
        }

        $updateData = [
            'id' => $id,
            'nama' => $this->request->getVar('nama'),
            'no_hp' => $this->request->getVar('no_hp'),
            'jk' => $this->request->getVar('jk'),
            'username' => $this->request->getVar('username')
        ];

        $pass = $this->request->getVar('password');
        if ($pass) {
            $updateData['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }

        $this->adminModel->save($updateData);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(base_url('admin/admin/'));
    }

    public function delete($id)
    {
        $admin = $this->adminModel->find($id);

        if (!$admin) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data tidak ditemukan');
        }

        $this->adminModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to(base_url('admin/admin/'));
    }
}
