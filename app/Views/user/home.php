      <?= $this->extend('layout/user/template'); ?>

      <?= $this->section('content'); ?>
      <section id="homeIntro" class="parallax first-widget">
          <div class="parallax-overlay">
              <div class="container home-intro-content">
                  <div class="row">
                      <div class="col-md-12">
                          <h2>Welcome to KOSTA</h2>
                          <p>Menyediakan kamar kos terbaik<br> dengan harga murah. </p>
                          <?php if (session()->get('logged_in')) : ?>
                              <a href="/pesan" class="large-button white-color">PESAN KAMAR</a>
                          <?php else : ?>
                              <a href="javascript:void(0)" class="large-button white-color" onclick="alert('Anda harus login terlebih dahulu untuk memesan kamar!'); window.location.href='<?= base_url('/login'); ?>';">PESAN KAMAR</a>
                          <?php endif; ?>
                      </div> <!-- /.col-md-12 -->
                  </div> <!-- /.row -->
              </div> <!-- /.container -->
          </div> <!-- /.parallax-overlay -->
      </section> <!-- /#homeIntro -->

      <section class="cta clearfix">
          <div class="container">
              <div class="row">
                  <div class="col-md-12">
                      <h4 class="cta-title"><strong>Fasilitas Sekitar KOSTA</strong></h4>
                  </div> <!-- /.col-md-12 -->
              </div> <!-- /.row -->
          </div> <!-- /.container -->
      </section> <!-- /.cta -->

      <section class="light-content services">
          <div class="container">
              <div class="row">

                  <div class="col-md-4 col-sm-4">
                      <div class="service-box-wrap">
                          <div class="service-icon-wrap">
                              <img src="/img/icon/school.png" widht="50px" height="50px"></img>
                          </div> <!-- /.service-icon-wrap -->
                          <div class="service-cnt-wrap">
                              <h3 class="service-title">Dekat Dengan Universitas</h3>
                              <!--<p></p>-->
                          </div> <!-- /.service-cnt-wrap -->
                      </div> <!-- /.service-box-wrap -->
                  </div> <!-- /.col-md-4 -->

                  <div class="col-md-4 col-sm-4">
                      <div class="service-box-wrap">
                          <div class="service-icon-wrap">
                              <img src="/img/icon/mall.png" widht="50px" height="50px"></img>
                          </div> <!-- /.service-icon-wrap -->
                          <div class="service-cnt-wrap">
                              <h3 class="service-title">Dekat Dengan Mall</h3>
                          </div> <!-- /.service-cnt-wrap -->
                      </div> <!-- /.service-box-wrap -->
                  </div> <!-- /.col-md-4 -->

                  <div class="col-md-4 col-sm-4">
                      <div class="service-box-wrap">
                          <div class="service-icon-wrap">
                              <img src="/img/icon/train.png" widht="50px" height="50px"></img>
                          </div> <!-- /.service-icon-wrap -->
                          <div class="service-cnt-wrap">
                              <h3 class="service-title">Dekat Dengan Stasiun KRL </h3>
                          </div> <!-- /.service-cnt-wrap -->
                      </div> <!-- /.service-box-wrap -->
                  </div> <!-- /.col-md-4 -->


              </div>

              <div class="row">

                  <div class="col-md-4 col-sm-4">
                      <div class="service-box-wrap">
                          <div class="service-icon-wrap">
                              <img src="/img/icon/bus.png" widht="50px" height="50px"></img>
                          </div> <!-- /.service-icon-wrap -->
                          <div class="service-cnt-wrap">
                              <h3 class="service-title">Dekat Dengan Halte Bus </h3>
                          </div> <!-- /.service-cnt-wrap -->
                      </div> <!-- /.service-box-wrap -->
                  </div> <!-- /.col-md-4 -->

                  <div class="col-md-4 col-sm-4">
                      <div class="service-box-wrap">
                          <div class="service-icon-wrap">
                              <img src="/img/icon/supermarkets.png" widht="50px" height="50px"></img>
                          </div> <!-- /.service-icon-wrap -->
                          <div class="service-cnt-wrap">
                              <h3 class="service-title">Dekat Dengan Mini Market </h3>
                          </div> <!-- /.service-cnt-wrap -->
                      </div> <!-- /.service-box-wrap -->
                  </div> <!-- /.col-md-4 -->

                  <div class="col-md-4 col-sm-4">
                      <div class="service-box-wrap">
                          <div class="service-icon-wrap">
                              <img src="/img/icon/parking.png" widht="50px" height="50px"></img>
                          </div> <!-- /.service-icon-wrap -->
                          <div class="service-cnt-wrap">
                              <h3 class="service-title">Area Parkir Yang Luas </h3>
                          </div> <!-- /.service-cnt-wrap -->
                      </div> <!-- /.service-box-wrap -->
                  </div> <!-- /.col-md-4 -->


              </div> <!-- /.row -->
          </div> <!-- /.container -->
      </section> <!-- /.services -->

      <?= $this->endSection(''); ?>