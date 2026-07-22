<?= $this->extend('layout/user/template'); ?>

<?= $this->section('content'); ?>

<div class="first-widget parallax" id="blogId">
    <div class="parallax-overlay">
        <div class="container pageTitle">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2 class="page-title">About Us</h2>
                </div> <!-- /.col-md-6 -->
                <div class="col-md-6 col-sm-6 text-right">
                    <span class="page-location">Home / About</span>
                </div> <!-- /.col-md-6 -->
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div> <!-- /.parallax-overlay -->
</div> <!-- /.pageTitle -->

<div class="container">
    <div class="row project-single">
        <div class="col-md-8">
            <div class="project-img">
                <img src="<?= base_url('img/bg.jpg'); ?>" alt="Project Image 1">
            </div> <!-- /.project-img -->
        </div> <!-- /.col-md-8 -->
        <div class="col-md-4">
            <div class="project-info">
                <span class="subtitle">Tentang Kami</span>
                <h3 class="project-title">KOSTA</h3>
                <p class="description">KOSTA adalah salah satu platform yang dimanfaatkan oleh masyarakat khususnya mahasiswa atau para pekerja untuk mencari kamar kost dengan mudah, cepat dan praktis.<br><br>Sistem yang terdapat di platform ini adalah bekerja secara online, sehingga pengguna bisa dengan mudah memilih tipe kamar kost yang sesuai dengan kebutuhannya.</p>
                <ul class="meta-post">
                    <li><span>Date:</span>16 Mei 2023</li>
                    <li><span>Location:</span>Pamulang, Tangerang Selatan</li>
                </ul>
            </div> <!-- /.project-info -->
        </div> <!-- /.col-md-4 -->
    </div> <!-- /.row -->
</div> <!-- /.container -->

<?= $this->endSection(''); ?>