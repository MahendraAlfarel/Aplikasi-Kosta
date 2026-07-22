<?php

namespace App\Controllers\Admin;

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
    public function index()
    {
        $data = [
            'title' => 'Login Admin Kosta',
        ];
        return view('admin/login', $data);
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
            return redirect()->to(base_url('admin/login'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $admin = $this->userModel->join('admin', 'role_id = user.id')->where('username', $username)->first();
        if ($admin) {
            //if ($password == $admin['password']) { <-- Password gak pake hash    
            if (password_verify($password, $admin['password'])) { //<-- Password pake hash
                $sessionData = [
                    'isLogin' => true,
                    'id_admin' => $admin['id'],
                    'username' => $admin['username'],
                    'nama_user' => $admin['nama'],
                    'role_id' => $admin['role_id']
                ];;
                session()->set($sessionData);
                return redirect()->to(base_url('/admin'));
            } else {
                return redirect()->to(base_url('admin/login'))->with('error', 'Password Salah');
            }
        } else {
            return redirect()->to(base_url('admin/login'))->with('error', 'Username tidak ditemukan');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('admin/login'));
    }
}
