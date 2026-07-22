<?= $this->extend('layout/user/template'); ?>

<?= $this->section('content'); ?>

<div class="first-widget parallax" id="contact">
    <div class="parallax-overlay">
        <div class="container pageTitle">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2 class="page-title">Contact Us</h2>
                </div> <!-- /.col-md-6 -->
                <div class="col-md-6 col-sm-6 text-right">
                    <span class="page-location">Home / Contact</span>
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
                    <div class="contact-wrapper">
                        <h3><b>Hubungi Kami</b></h3>
                        <p><img src="<?= base_url('img/icon/location.png'); ?>" widht="24px" height="24px"> Alamat: Jalan Pahlawan No 99 RT/RW 06/09</img></p>
                        <p><img src="<?= base_url('img/icon/facebook.png'); ?>" widht="24px" height="24px"> Facebook : kosta</p>
                        <p><img src="<?= base_url('img/icon/instagram.png'); ?>" widht="24px" height="24px"> Instagram : thekosta</p>
                        <p><img src="<?= base_url('img/icon/tiktok.png'); ?>" widht="24px" height="24px"> Tiktok : thekosta</p>
                        <p><img src="<?= base_url('img/icon/email.png'); ?>" widht="24px" height="24px"> Email : info@kosta.com</p>
                        <p><img src="<?= base_url('img/icon/whatsapp.png'); ?>" widht="24px" height="24px"> No Telpon : 0896 - 6365 - 3275</p>
                        <div class="contact-map">
                            <!-- <div class="google-map-canvas" id="map-canvas" style="height: 320px;">
                            </div> -->
                        </div>
                    </div> <!-- /.contact-wrapper -->
                </div> <!-- /.col-md-12 -->
            </div> <!-- /.row -->
        </div> <!-- /.col-md-8 -->

    </div> <!-- /.row -->
</div> <!-- /.container -->

<?= $this->endSection(''); ?>