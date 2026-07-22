  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Daftar Kamar</h1>
  <p class="mb-4">Daftar Kamar Yang Ada Pada Kosta</p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Detail Data Kamar</h6>
      </div>
      <img src="/img/<?= $kamar['gambar']; ?>" class="card-img-top" alt="...">
      <div class="card-body">
          <h5 class="card-title">Tipe Kamar : <?= $kamar['tipe']; ?></h5>
          <p class="card-text">Fasilitas Kamar : <?= $kamar['fasilitas']; ?></p>
          <p class="card-text">Harga Sewa : Rp. <?= number_format($kamar['harga'], 0, ',', '.'); ?></p>
          <p class="card-text">Deskripsi : <?= $kamar['deskripsi']; ?></p>
          <a href="/admin/kamar/" class="btn btn-primary">Kembali</a>
      </div>
  </div>

  <?= $this->endSection(''); ?>