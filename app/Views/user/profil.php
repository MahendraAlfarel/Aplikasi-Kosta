<?= $this->extend('layout/user/template'); ?>

<?= $this->section('content'); ?>

<div class="first-widget parallax" id="blogId">
    <div class="parallax-overlay">
        <div class="container pageTitle">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2 class="page-title">Profil</h2>
                </div> <!-- /.col-md-6 -->
                <div class="col-md-6 col-sm-6 text-right">
                    <span class="page-location">Home / Profil</span>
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
                <!-- <img src="<?= base_url('img/default.png'); ?>" style="align: center; width: 250px;" alt="Gambar User"><br><br> -->
                <span class="subtitle">Profil Anda</span>
                <h3 class="project-title"><?= $profil['nama']; ?></h3>
                <p class="description">
                    Nomor Headphone : <?= $profil['no_hp'] ?>
                    <br>Jenis Kelamin : <?= $profil['jk']; ?>
                    <br>Alamat : <?= $profil['alamat']; ?>
                    <br>Username : <?= $profil['username']; ?>
                </p>
            </div> <!-- /.project-img -->
        </div> <!-- /.col-md-8 -->
        <div class="col-md-4">
            <div class="sidebar-widget">
                <h5 class="widget-title">Menu</h5>
                <div class="row categories">
                    <div class="col-md-12">
                        <ul>
                            <li><a href="#">Profil</a></li>
                            <li><a href="<?= base_url('/edit'); ?>">Edit Profil</a></li>
                            <li><a href="<?= base_url('/transaksi'); ?>">Transaksi</a></li>
                        </ul>
                    </div>
                </div> <!-- /.row -->
            </div> <!-- /.sidebar-widget -->
        </div> <!-- /.col-md-4 -->
    </div> <!-- /.row -->
</div> <!-- /.container -->

<?= $this->endSection(''); ?>