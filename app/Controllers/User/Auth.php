<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserModel;
use PSpell\Config;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel;
    }

    public function loginProcess()
    {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        if (!$this->validate([
            'username' => [
                'rules' => 'required',
                'errors' => ['required' => 'Username tidak boleh kosong']
            ],
            'password' => [
                'rules' => 'required',
                'errors' => ['required' => 'Password tidak boleh kosong']
            ]
        ])) {
            return redirect()->to(base_url('/login'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $penyewa = $this->userModel->join('penyewa', 'role_id = user.id')->where('username', $username)->first();
        if ($penyewa) {
            //if ($password == $admin['password']) { <-- Password gak pake hash    
            if (password_verify($password, $penyewa['password'])) { //<-- Password pake hash
                $sessionData = [
                    'isLogin' => true,
                    'id_user' => $penyewa['id'],
                    'role_id' => $penyewa['role_id'],
                    'logged_in' => true
                ];;
                session()->set($sessionData);
                session()->setFlashdata('login', 'Login Berhasil');
                return redirect()->to(base_url('/'));
            } else {
                return redirect()->to(base_url('/login'))->with('error', 'Password Salah');
            }
        } else {
            return redirect()->to(base_url('/login'))->with('error', 'Username tidak ditemukan');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/login'));
    }
}
