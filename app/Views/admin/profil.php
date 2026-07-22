  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Profil Anda</h1>
  <p class="mb-4">Profil <?= $profil['nama']; ?></p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Detail Profil Anda</h6>
      </div>
      <div class="card-body">
          <h5 class="card-title">Nama Lengkap : <?= $profil['nama']; ?></h5>
          <p class="card-text">Nomor Headphone : <?= $profil['no_hp']; ?>
              <br>Jenis Kelamin : <?= $profil['jk']; ?><br>
              Username : <?= $profil['username']; ?>
          </p>
          <a href="/admin" class="btn btn-primary">Kembali</a>
      </div>
  </div>

  <?= $this->endSection(''); ?>