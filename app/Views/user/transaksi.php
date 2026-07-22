<?= $this->extend('layout/user/template'); ?>

<?= $this->section('content'); ?>

<div class="first-widget parallax" id="blogId">
    <div class="parallax-overlay">
        <div class="container pageTitle">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2 class="page-title">Transaksi</h2>
                </div> <!-- /.col-md-6 -->
                <div class="col-md-6 col-sm-6 text-right">
                    <span class="page-location">Home / Transaksi</span>
                </div> <!-- /.col-md-6 -->
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div> <!-- /.parallax-overlay -->
</div> <!-- /.pageTitle -->

<div class="container">
    <div class="row project-single">
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('pesan'); ?>
            </div>
        <?php endif; ?>
        <div class="col-md-8">
            <div class="project-img">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Tipe Kamar</th>
                            <th scope="col">Durasi Sewa</th>
                            <th scope="col">Total Harga</th>
                            <th scope="col">Tanggal Masuk</th>
                            <th scope="col">Tanggal Keluar</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $t) : ?>
                            <tr>
                                <td>Kamar Tipe <?= $t['tipe']; ?></td>
                                <td><?= $t['durasi_sewa']; ?> Bulan</td>
                                <td><?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
                                <td><?= $t['tgl_masuk']; ?></td>
                                <td><?= $t['tgl_keluar']; ?></td>
                                <td><?= $t['status']; ?></td>
                                <td><a href="<?= base_url('/pembayaran/') . $t['no_transaksi'] ?>" class="btn btn-warning">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div> <!-- /.project-img -->
        </div> <!-- /.col-md-8 -->
        <div class="col-md-4">
            <div class="sidebar-widget">
                <h5 class="widget-title">Menu</h5>
                <div class="row categories">
                    <div class="col-md-12">
                        <ul>
                            <li><a href="<?= base_url('/profil'); ?>">Profil</a></li>
                            <li><a href="<?= base_url('/edit'); ?>">Edit Profil</a></li>
                            <li><a href="#">Transaksi</a></li>
                        </ul>
                    </div>
                </div> <!-- /.row -->
            </div> <!-- /.sidebar-widget -->
        </div> <!-- /.col-md-4 -->
    </div> <!-- /.row -->
</div> <!-- /.container -->

<?= $this->endSection(''); ?>