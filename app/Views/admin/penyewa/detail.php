  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Daftar Penyewa</h1>
  <p class="mb-4">Daftar Penyewa Pada Kosta</p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Detail Data Penyewa</h6>
      </div>
      <div class="card-body">
          <h5 class="card-title">Nama Lengkap : <?= $penyewa['nama']; ?></h5>
          <p class="card-text">Nomor Headphone : <?= $penyewa['no_hp']; ?></p>
          <p class="card-text">Jenis Kelamin : <?= $penyewa['jk']; ?></p>
          <p class="card-text">Username : <?= $penyewa['username']; ?></p>
          <a href="/admin/penyewa/" class="btn btn-primary">Kembali</a>
      </div>
  </div>

  <?= $this->endSection(''); ?>