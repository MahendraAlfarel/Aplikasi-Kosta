<?= $this->extend('layout/auth_user') ?>

<?= $this->section('content'); ?>
<div class="container auth-body">
    <form action="<?= base_url('penyewa/loginProcess') ?>" class="auth-container" method="post">
        <h4 class="auth-judul mb-3">LOGIN</h4>
        <?php if (session()->getFlashdata(' ')) : ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('pesan'); ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>
        <?= csrf_field(); ?>
        <div class="auth-input-group">
            <label for="username" class="auth-label">Username</label>
            <div class="input-group">
                <span class="input-group-text" id="basic-addon1"><img src="<?= base_url('img/icon/user.png') ?>" widht="20px" height="20px"></i></span>
                <input type="text" class="form-control <?= (validation_show_error('username')) ? 'is-invalid' : '' ?>" value="<?= old('username') ?>" name="username" placeholder="Masukan Username">
                <div class="invalid-feedback">
                    <?= validation_show_error('username') ?>
                </div>
            </div>
        </div>

        <div class="auth-input-group">
            <label for="password" class="auth-label">Password</label>
            <div class="input-group">
                <span class="input-group-text" id="basic-addon1"><img src="<?= base_url('img/icon/key.png') ?>" widht="20px" height="20px"></i></span>
                <input type="password" class="form-control <?= (validation_show_error('password')) ? 'is-invalid' : '' ?>" value="<?= old('password') ?>" name="password" placeholder="Masukan Password">
                <div class="invalid-feedback">
                    <?= validation_show_error('password') ?>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-outline-primary w-100 auth-btn mb-2">MASUK</button>
            <a href="<?= base_url('/'); ?>" class="btn btn-outline-danger w-100 auth-btn mb-2">KEMBALI</a>
            <div class="auth-link-text">
                Belum Punya Akun? <a href="<?= base_url('/registrasi'); ?>" class="auth-link-hover">Daftar</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection(''); ?>