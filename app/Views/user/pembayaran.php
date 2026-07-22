<?= $this->extend('layout/user/pesan') ?>
<?= $this->section('content'); ?>

<div class="form-wrapper-pesan">
    <div class="receipt-card">
        <div class="receipt-header">
            <h4>PESANAN BERHASIL</h4>
            <p>Terima kasih telah melakukan pemesanan</p>
            <div class="dashed-line"></div>
        </div>

        <div class="receipt-body">
            <div class="receipt-row">
                <span>No Transaksi</span>
                <span><?= $transaksi['no_transaksi']; ?></span>
            </div>
            <div class="receipt-row">
                <span>Nama</span>
                <span><?= $transaksi['nama']; ?></span>
            </div>
            <div class="receipt-row">
                <span>No. Handphone</span>
                <span><?= $transaksi['no_hp']; ?></span>
            </div>
            <div class="receipt-row">
                <span>Tipe Kamar</span>
                <span>Kamar Tipe <?= $transaksi['tipe']; ?></span>
            </div>
            <div class="receipt-row">
                <span>Harga Sewa Bulanan</span>
                <span>Rp <?= number_format($transaksi['harga'], 0, ',', '.'); ?></span>
            </div>
            <div class="receipt-row">
                <span>Durasi Sewa</span>
                <span><?= $transaksi['durasi_sewa']; ?> Bulan</span>
            </div>
            <div class="receipt-row">
                <span>Tgl. Masuk</span>
                <span><?= $transaksi['tgl_masuk']; ?></span>
            </div>
            <div class="receipt-row">
                <span>Tgl. Keluar</span>
                <span><?= $transaksi['tgl_keluar']; ?></span>
            </div>
            <div class="receipt-row">
                <span>Metode</span>
                <span><?= $transaksi['metode_pembayaran']; ?></span>
            </div>

            <div class="dashed-line"></div>

            <div class="receipt-total">
                <span>TOTAL BAYAR</span>
                <span>Rp <?= number_format($transaksi['total_harga'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <form action="<?= base_url('transaksi/update/' . $transaksi['transaksi_id']); ?>" method="POST" enctype="multipart/form-data">
            <div class="mt-3">
                <?php if ($transaksi['bukti_pembayaran']) : ?>
                    <label class="form-label small fw-bold">Bukti Pembayaran:</label>
                    <div class="d-flex justify-content-betwen align-items-center mb-3">
                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalBukti">
                            <i class="fas fa-eye"></i>Lihat Bukti
                        </button>
                    </div>

                    <button type="button" class="btn btn-secondary w-100 mb-2">
                        <?= $transaksi['status']; ?>
                    </button>
                <?php else : ?>
                    <label class="form-label small fw-bold">Upload Bukti Pembayaran:</label>
                    <div class="input-group mb-3">
                        <input type="file" name="bukti" class="form-control <?= (validation_show_error('bukti')) ? 'is-invalid' : ''; ?>" id=" bukti">
                    </div>
            </div>
            <button type="submit" class="btn btn-success w-100 mb-2">Lakukan Pembayaran</button>
        <?php endif; ?>
        <a href="/transaksi" class="btn btn-outline-danger w-100">Kembali ke Beranda</a>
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
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>