<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaModel;

class Penyewa extends BaseController
{
    protected $penyewaModel;

    public function __construct()
    {
        $this->penyewaModel = new PenyewaModel();
    }

    public function index()
    {
        $keyword = $this->request->getVar('keyword');
        if ($keyword) {
            $penyewa = $this->penyewaModel->search($keyword);
        } else {
            $penyewa = $this->penyewaModel;
        }
        $currentPage = $this->request->getVar('page_penyewa') ? $this->request->getVar('page_penyewa') : 1;
        $data = [
            'title' => 'Data Penyewa',
            // 'admin' => $this->penyewaModel->getPenyewa(),
            'penyewa' => $penyewa->paginate(5, 'penyewa'),
            'pager' => $this->penyewaModel->pager,
            'currentPage' => $currentPage
        ];
        return view('admin/penyewa/daftar', $data);
    }

    public function detail($id)
    {
        $data = [
            'title' => 'Detail Data Penyewa',
            'penyewa' => $this->penyewaModel->getPenyewa($id)
        ];

        if (empty($data['penyewa'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Penyewa Tidak Ditemukan');
        }

        return view('admin/penyewa/detail', $data);
    }
}
