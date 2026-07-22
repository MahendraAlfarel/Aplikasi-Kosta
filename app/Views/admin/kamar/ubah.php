  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Form Ubah Data Kamar</h1>
  <p class="mb-4">Form untuk ubah data Kamar Kosta</p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Form Ubah Data Kamar</h6>
      </div>
      <div class="card-body">
          <form action="<?= base_url('admin/kamar/update/' . $kamar['id']) ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field(); ?>
              <input type="hidden" name="id" value="<?= $kamar['id']; ?>">
              <input type="hidden" name="gambarLama" value="<?= $kamar['gambar']; ?>">
              <div class="input-group mb-3">
                  <input type="text" class="form-control <?= (validation_show_error('tipe')) ? 'is-invalid' : '' ?>" value="<?= (old('tipe')) ? old('tipe') : $kamar['tipe']; ?>" id="tipe" name="tipe">
                  <div class="invalid-feedback">
                      <?= validation_show_error('tipe') ?>
                  </div>
              </div>
              <div class="form-group mb-3">
                  <label for="" class="form-label">Fasilitas Kamar : </label>&nbsp;
                  <div class="row">
                      <?php $fasilitas_list = [
                            'Tempat Tidur (160x200)',
                            'Tempat Tidur (120x200)',
                            'Tempat Tidur (100x200)',
                            'Kamar Mandi',
                            'Kulkas',
                            'AC',
                            'Kipas Angin',
                            'Lemari Pakaian',
                            'Meja Dan Kursi'
                        ];

                        $fasilitas_now = isset($kamar['fasilitas']) ? explode(', ', $kamar['fasilitas']) : [];
                        $old_fasilitas = old('fasilitas') ?? $fasilitas_now;

                        foreach ($fasilitas_list as $f) : ?>
                          <div class="col-md-4 col-6">
                              <div class="form-check-inline">
                                  <input class="form-check-input" type="checkbox" name="fasilitas[]" value="<?= $f; ?>" id="<?= url_title($f, '-', true); ?>" <?= in_array($f, $old_fasilitas) ? 'checked' : ''; ?>>
                                  <label class="form-check-label" for="<?= url_title($f, '-', true); ?>">
                                      <?= $f; ?>
                                  </label>
                              </div>
                          </div>
                      <?php endforeach; ?>
                  </div>
                  <?php if (validation_show_error('fasilitas')) : ?>
                      <div class="text-danger small mt-2 d-block">
                          <?= validation_show_error('fasilitas') ?>
                      </div>
                  <?php endif; ?>
              </div>
              <div class="input-group mb-3">
                  <input type="text" class="form-control <?= (validation_show_error('harga')) ? 'is-invalid' : '' ?>" value="<?= (old('harga')) ? old('harga') : $kamar['harga']; ?>" id="harga" name="harga">
                  <div class="invalid-feedback">
                      <?= validation_show_error('harga') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="text" class="form-control <?= (validation_show_error('deskripsi')) ? 'is-invalid' : '' ?>" value="<?= (old('deskripsi')) ? old('deskripsi') : $kamar['deskripsi']; ?>" id="deskripsi" name="deskripsi">
                  <div class="invalid-feedback">
                      <?= validation_show_error('deskripsi') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="number" class="form-control <?= (validation_show_error('jumlah')) ? 'is-invalid' : '' ?>" value="<?= (old('jumlah')) ? old('jumlah') : $kamar['jumlah']; ?>" id="jumlah" name="jumlah">
                  <div class="invalid-feedback">
                      <?= validation_show_error('jumlah') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="number" class="form-control <?= (validation_show_error('sisa')) ? 'is-invalid' : '' ?>" value="<?= (old('sisa')) ? old('sisa') : $kamar['sisa']; ?>" id="sisa" name="sisa">
                  <div class="invalid-feedback">
                      <?= validation_show_error('sisa') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <div class="custom-file">
                      <input type="file"
                          class="custom-file-input <?= (validation_show_error('gambar')) ? 'is-invalid' : ''; ?>"
                          id="gambar"
                          name="gambar"
                          onchange="previewImg()">
                      <label class="custom-file-label" for="gambar"><?= $kamar['gambar']; ?></label>
                  </div>

                  <?php if (validation_show_error('gambar')) : ?>
                      <div class="invalid-feedback d-block">
                          <?= validation_show_error('gambar'); ?>
                      </div>
                  <?php endif; ?>
              </div>
              <div class="mb-3">
                  <div class="col-sm-2">
                      <img src="/img/<?= $kamar['gambar']; ?>" class="img-thumbnail img-preview" alt="">
                  </div>
              </div>

              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="/admin/kamar/" class="btn btn-outline-primary">Kembali</a>
          </form>
      </div>
  </div>

  <?= $this->endSection(''); ?>