  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Daftar Admin</h1>
  <p class="mb-4">Daftar Admin Pada Kosta</p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Detail Data Admin</h6>
      </div>
      <div class="card-body">
          <h5 class="card-title">Nama Lengkap : <?= $admin['nama']; ?></h5>
          <p class="card-text">Nomor Headphone : <?= $admin['no_hp']; ?></p>
          <p class="card-text">Jenis Kelamin : <?= $admin['jk']; ?></p>
          <p class="card-text">Username : <?= $admin['username']; ?></p>
          <a href="/" class="btn btn-primary">Kembali</a>
      </div>
  </div>

  <?= $this->endSection(''); ?>