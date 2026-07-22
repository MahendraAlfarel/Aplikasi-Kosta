  <?= $this->extend('layout/admin/template'); ?>

  <?= $this->section('content'); ?>

  <h1 class="h3 mb-2 text-gray-800">Form Ubah Data Admin</h1>
  <p class="mb-4">Form untuk mengubah data admins Kosta</p>

  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Form Ubah Data Admin</h6>
      </div>
      <div class="card-body">
          <form action="<?= base_url('admin/admin/update/') . $admin['id']; ?>" method="post">
              <input type="hidden" name="id" value="<?= $admin['id']; ?>">
              <div class="input-group mb-3">
                  <input type="text" class="form-control <?= (validation_show_error('nama')) ? 'is-invalid' : '' ?>" value="<?= (old('nama')) ? old('nama') : $admin['nama']; ?>" id="nama" name="nama">
                  <div class="invalid-feedback">
                      <?= validation_show_error('nama') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="text" class="form-control <?= (validation_show_error('no_hp')) ? 'is-invalid' : '' ?>" value="<?= (old('no_hp')) ? old('no_hp') : $admin['no_hp']; ?>" id="no_hp" name="no_hp">
                  <div class="invalid-feedback">
                      <?= validation_show_error('no_hp') ?>
                  </div>
              </div>
              <label for="" class="form-label">Jenis Kelamin : </label>&nbsp;
              <?php $jk_now = old('jk') ? old('jk') : $admin['jk'] ?>
              <div class="input-group mb-3 d-sm-flex">
                  <div class="form-check form-check-inline">
                      <input class="form-check-input <?= (validation_show_error('jk')) ? 'is-invalid' : '' ?>" type="radio" name="jk" id="laki" value="Laki-laki" <?= ($jk_now == 'Laki-laki') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="laki">Laki-Laki</label>
                  </div>
                  <div class="form-check form-check-inline">
                      <input class="form-check-input <?= (validation_show_error('jk')) ? 'is-invalid' : '' ?>" type="radio" name="jk" id="perempuan" value="Perempuan" <?= ($jk_now == 'Perempuan') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="perempuan">Perempuan</label>
                  </div>

                  <?php if (validation_show_error('jk')) : ?>
                      <div class="invalid-feedback d-block">
                          <?= validation_show_error('jk'); ?>
                      </div>
                  <?php endif; ?>
              </div>
              <div class="input-group mb-3">
                  <input type="text" class="form-control <?= (validation_show_error('username')) ? 'is-invalid' : '' ?>" value="<?= (old('username')) ? old('username') : $admin['username']; ?>" id="username" name="username">
                  <div class="invalid-feedback">
                      <?= validation_show_error('username') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="password" class="form-control <?= (validation_show_error('password')) ? 'is-invalid' : '' ?>" value="<?= old('password') ?>" placeholder=" Masukan Password Baru" id="password" name="password">
                  <div class="invalid-feedback">
                      <?= validation_show_error('password') ?>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="password" class="form-control <?= (validation_show_error('password2')) ? 'is-invalid' : '' ?>" value="<?= old('password2') ?>" placeholder=" Masukan Password Baru Kembali" id="password2" name="password2">
                  <div class="invalid-feedback">
                      <?= validation_show_error('password2') ?>
                  </div>
              </div>
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="/admin/admin/" class="btn btn-outline-primary">Kembali</a>
          </form>
      </div>
  </div>

  <?= $this->endSection(''); ?>