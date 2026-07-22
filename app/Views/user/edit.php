<?= $this->extend('layout/auth_user') ?>

<?= $this->section('content'); ?>
<div class="container auth-body">
    <form action="<?= base_url('penyewa/update/') . $profil['id']; ?>" class="auth-container" method="post">
        <?= csrf_field(); ?>
        <h4 class="auth-judul mb-3">Form Edit Profil</h4>
        <input type="hidden" name="id" value="<?= $profil['id']; ?>">
        <div class="auth-input-group">
            <label for="nama" class="auth-label">Nama</label>
            <input type="text" class="form-control <?= (validation_show_error('nama')) ? 'is-invalid' : '' ?>" value="<?= (old('nama')) ? old('nama') : $profil['nama']; ?>" name="nama" id="nama">
            <div class="invalid-feedback">
                <?= validation_show_error('nama') ?>
            </div>
        </div>
        <div class="auth-input-group">
            <label for="no_hp" class="auth-label">No Headphone (Aktif WhatsApp)</label>
            <input type="text" class="form-control <?= (validation_show_error('no_hp')) ? 'is-invalid' : '' ?>" value="<?= (old('no_hp')) ? old('no_hp') : $profil['no_hp']; ?>" name="no_hp" id="no_hp">
            <div class=" invalid-feedback">
                <?= validation_show_error('no_hp') ?>
            </div>
        </div>
        <div class="auth-input-group mb-3 d-flex align-items-center">
            <label class="auth-label mb-0" style="min-width: fit-content; white-space: nowrap; margin-right: 20px;">
                Jenis Kelamin :
            </label>
            <?php $jk_now = old('jk') ? old('jk') : $profil['jk'] ?>
            <div class="d-flex align-items-center flex-wrap" style="gap: 25px;">
                <div class="form-check d-flex align-items-center mb-0">
                    <input type="radio" name="jk" id="laki" class="form-check-input me-2  <?= (validation_show_error('jk')) ? 'is-invalid' : '' ?>" value="Laki-laki" <?= ($jk_now == 'Laki-laki') ? 'checked' : '' ?> style="margin: 0;">
                    <label for="laki" class="auth-label-sm mb-0">Laki-laki</label>
                </div>
                <div class="form-check d-flex align-items-center mb-0">
                    <input type="radio" name="jk" id="perempuan" class="form-check-input me-2  <?= (validation_show_error('jk')) ? 'is-invalid' : '' ?>" value="Perempuan" <?= ($jk_now == 'Perempuan') ? 'checked' : '' ?> style="margin: 0;">
                    <label for="perempuan" class="auth-label-sm mb-0">Perempuan</label>
                </div>
            </div>
        </div>
        <?php if (validation_show_error('jk')) : ?>
            <div class="invalid-feedback d-block">
                <?= validation_show_error('jk'); ?>
            </div>
        <?php endif; ?>
        <div class="auth-input-group">
            <label for="alamat" class="auth-label">Alamat Asal</label>
            <input type="text" class="form-control <?= (validation_show_error('alamat')) ? 'is-invalid' : '' ?>" value="<?= (old('alamat')) ? old('alamat') : $profil['alamat']; ?>" name="alamat" id="alamat">
            <div class="invalid-feedback">
                <?= validation_show_error('alamat') ?>
            </div>
        </div>
        <div class="auth-input-group">
            <label for="username" class="auth-label">Username</label>
            <input type="text" class="form-control <?= (validation_show_error('username')) ? 'is-invalid' : '' ?>" value="<?= (old('username')) ? old('username') : $profil['username']; ?>" id="username" name="username">
            <div class="invalid-feedback">
                <?= validation_show_error('username') ?>
            </div>
        </div>
        <div class="auth-input-group">
            <label for="password" class="auth-label">Password</label>
            <input type="password" class="form-control <?= (validation_show_error('password')) ? 'is-invalid' : '' ?>" value="<?= old('password') ?>" name="password" placeholder="Masukan Password">
            <div class="invalid-feedback">
                <?= validation_show_error('password') ?>
            </div>
        </div>
        <div class="auth-input-group">
            <label for="password2" class="auth-label">Konfirmasi Password</label>
            <input type="password" class="form-control <?= (validation_show_error('password2')) ? 'is-invalid' : '' ?>" value="<?= old('password2') ?>" name="password2" placeholder="Masukan Konfirmasi Password">
            <div class="invalid-feedback">
                <?= validation_show_error('password2') ?>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-outline-primary w-100 auth-btn mb-2" name="tambah">Ubah</button>
            <a href="<?= base_url('/profil'); ?>" class="btn btn-outline-danger w-100 auth-btn mb-2">KEMBALI</a>
        </div>
    </form>
</div>

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<?= $this->endSection(''); ?>