<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\PenyewaModel;

class Penyewa extends BaseController
{
    protected $penyewaModel;

    public function __construct()
    {
        $this->penyewaModel = new PenyewaModel();
    }

    public function save()
    {
        if (!$this->validate(
            [
                'nama' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'no_hp' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Nomor Headphone tidak boleh kosong', 'numeric' => 'Nomor Headphone hanya boleh angka']],
                'jk' => ['rules' => 'required', 'errors' => ['required' => 'Jenis Kelamin harus dipilih']],
                'alamat' => ['rules' => 'required', 'errors' => ['required' => 'Alamat tidak boleh kosong']],
                'username' => ['rules' => 'required|alpha_dash|is_unique[penyewa.username]', 'errors' => ['required' => 'Username tidak boleh kosong', 'alpha_dash' => 'Username tidak boleh menggunakan spasi', 'is_unique' => 'Username sudah digunakan']],
                'password' => ['rules' => 'required|min_length[5]', 'errors' => ['required' => 'Password tidak boleh kosong', 'min_length' => 'Password tidak boleh kurang dari 5 huruf']],
                'password2' => ['rules' => 'required|matches[password]', 'errors' => ['required' => 'Konfirmasi Password tidak boleh kosong', 'matches' => 'Konfirmasi Password tidak sesuai dengan Password']]
            ]
        )) {
            return redirect()->to(base_url('/registrasi'))->withInput()->with('validation', $this->validator);
        }

        $this->penyewaModel->save([
            'nama' => $this->request->getVar('nama'),
            'no_hp' => $this->request->getVar('no_hp'),
            'jk' => $this->request->getVar('jk'),
            'alamat' => $this->request->getVar('alamat'),
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role_id' => 2,
            'is_active' => 1
        ]);

        session()->setFlashdata('pesan', 'Anda Berhasil Registrasi Akun');
        return redirect()->to(base_url('/login'));
    }

    public function update($id)
    {
        //Validasi
        $userLama = $this->penyewaModel->getPenyewa($this->request->getVar('id'));
        if ($userLama['username'] == $this->request->getVar('username')) {
            $rule_username = 'required|min_length[5]|alpha_dash';
        } else {
            $rule_username = 'required|min_length[5]|alpha_dash|is_unique[admin.username]';
        }

        if (!$this->validate(
            [
                'nama' => ['rules' => 'required', 'errors' => ['required' => 'Nama tidak boleh kosong']],
                'no_hp' => ['rules' => 'required|numeric', 'errors' => ['required' => 'Nomor Headphone tidak boleh kosong', 'numeric' => 'Nomor Headphone hanya boleh angka']],
                'jk' => ['rules' => 'required', 'errors' => ['required' => 'Jenis Kelamin harus dipilih']],
                'alamat' => ['rules' => 'required', 'errors' => ['required' => 'Alamat tidak boleh kosong']],
                'username' => ['rules' => $rule_username, 'errors' => ['required' => 'Username tidak boleh kosong', 'min_length' => 'Username tidak boleh kurang dari 5', 'alpha_dash' => 'Username tidak boleh menggunakan spasi', 'is_unique' => 'Username sudah digunakan']],
                'password' => ['rules' => 'permit_empty|min_length[5]', 'errors' => ['min_length' => 'Password tidak boleh kurang dari 5 huruf']],
                'password2' => ['rules' => 'permit_empty|matches[password]', 'errors' => ['matches' => 'Konfirmasi Password tidak sesuai dengan Password']]
            ]
        )) {
            return redirect()->to(base_url('/edit'))->withInput();
        }

        $updateData = [
            'id' => $id,
            'nama' => $this->request->getVar('nama'),
            'no_hp' => $this->request->getVar('no_hp'),
            'jk' => $this->request->getVar('jk'),
            'alamat' => $this->request->getVar('alamat'),
            'username' => $this->request->getVar('username')
        ];

        $pass = $this->request->getVar('password');
        if ($pass) {
            $updateData['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }

        $this->penyewaModel->save($updateData);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(base_url('/profil'));
    }
}
