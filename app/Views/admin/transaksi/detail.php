  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Data Transaksi Penyewa</h1>
  <p class="mb-4">Data Transaksi Penyewa Pada Kosta</p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Detail Data Transaksi Penyewa</h6>
      </div>
      <div class="card-body">
          <h5 class="card-title">Nama Lengkap : <?= $transaksi['nama']; ?></h5>
          <p class="card-text">Nomor Headphone : <?= $transaksi['no_hp']; ?></p>
          <p class="card-text">Tipe Kamar : <?= $transaksi['tipe']; ?></p>
          <p class="card-text">Durasi Sewa : <?= $transaksi['durasi_sewa']; ?></p>
          <p class="card-text">Harga Bulanan : <?= number_format($transaksi['harga'], 0, ',', '.'); ?></p>
          <p class="card-text">Total Harga : <?= number_format($transaksi['harga'], 0, ',', '.'); ?></p>
          <p class="card-text">Tanggal Masuk : <?= $transaksi['tgl_masuk']; ?></p>
          <p class="card-text">Tanggal Keluar : <?= $transaksi['tgl_keluar']; ?></p>
          <p class="card-text">Metode Pembayaran : <?= $transaksi['metode_pembayaran']; ?></p>
          <form action="<?= base_url('admin/transaksi/update/' . $transaksi['transaksi_id']); ?>" method="post">
              <input type="hidden" name="id" id="id" value="<?= $transaksi['transaksi_id']; ?>">
              <p class="card-text">Status Pembayaran :
                  <select class="form-select" name="status_pembayaran" id="status_pembayaran">
                      <option selected><?= $transaksi['status_pembayaran']; ?></option>
                      <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                      <option value="Lunas">Lunas</option>
                      <option value="Dibatalkan">Dibatalkan</option>
                  </select>
              </p>

              <p class="card-text">Status :
                  <select class="form-select" name="status" id="status">
                      <option selected><?= $transaksi['status']; ?></option>
                      <option value="Selesai">Selesai</option>
                      <option value="Dibatalkan">Dibatalkan</option>
                  </select>
              </p>

              <p class="card-text">Tanggal Pembayaran : <?= $transaksi['tgl_pembayaran']; ?></p>
              <p class="card-text">Bukti Pembayaran :
                  <?php if ($transaksi['bukti_pembayaran']) : ?>
                      <a href="#" class="btn btn-sm btn-info" data-toggle="modal" data-target="#modalBukti">
                          <i class="fas fa-eye"></i> Lihat Bukti
                      </a>
                  <?php else : ?>
                      <span class="badge badge-secondary">Belum ada bukti</span>
                  <?php endif; ?>
              </p>
              <a href="/admin/transaksi/" class="btn btn-primary">Kembali</a>
              <button type="submit" class="btn btn-outline-primary">Ubah Status</button>
          </form>
      </div>
  </div>

  <div class="modal fade" id="modalBukti" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title">Bukti Pembayaran - <?= $transaksi['nama']; ?></h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body text-center">
                  <img src="<?= base_url('img/bukti/' . $transaksi['bukti_pembayaran']); ?>" class="img-fluid rounded shadow" alt="Bukti Bayar">
              </div>
              <div class="modal-footer">
                  <a href="<?= base_url('img/bukti/' . $transaksi['bukti_pembayaran']); ?>" target="_blank" class="btn btn-success">
                      <i class="fas fa-download"></i> Buka Fullscreen
                  </a>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
              </div>
          </div>
      </div>
  </div>

  <?= $this->endSection(''); ?>