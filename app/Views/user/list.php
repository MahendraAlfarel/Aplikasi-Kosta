<?= $this->extend('layout/user/template'); ?>

<?= $this->section('content'); ?>

<div class="first-widget parallax" id="blog">
    <div class="parallax-overlay">
        <div class="container pageTitle">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2 class="page-title">List Kamar</h2>
                </div> <!-- /.col-md-6 -->
                <div class="col-md-6 col-sm-6 text-right">
                    <span class="page-location">Home / List</span>
                </div> <!-- /.col-md-6 -->
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div> <!-- /.parallax-overlay -->
</div> <!-- /.pageTitle -->

<div class="container">
    <div class="row">
        <div class="col-md-8 blog-posts">
            <div class="row">
                <div class="col-md-12">
                    <?php foreach ($kamar as $k) : ?>
                        <div class="post-blog">
                            <div class="blog-image">
                                <img src="<?= base_url('img/' . $k['gambar']); ?>" alt="gambar" class="img-top" onclick="zoomImage(this)">
                            </div> <!-- /.blog-image -->
                            <div class="blog-content">
                                <h3><a href="blog-single.html">Kamar Tipe <?= $k['tipe']; ?></a></h3>
                                <p class="light-text">Fasilitas : <?= $k['fasilitas']; ?></p>
                                <p><?= $k['deskripsi']; ?></p>
                                <p class="text-primary">Jumlah Kamar Yang Tersisa : <?= $k['jumlah']; ?> Kamar</p>
                            </div> <!-- /.blog-content -->
                        </div> <!-- /.post-blog -->
                    <?php endforeach; ?>
                </div> <!-- /.col-md-12 -->
            </div> <!-- /.row -->
        </div> <!-- /.col-md-8 -->
    </div> <!-- /.row -->
</div> <!-- /.container -->

<?= $this->endSection(''); ?>