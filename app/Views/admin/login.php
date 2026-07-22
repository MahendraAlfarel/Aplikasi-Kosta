<?= $this->extend('layout/auth_admin'); ?>

<?= $this->section('content'); ?>
<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">Welcome Admin Kosta!</h1>
                                </div>
                                <?php $errors = session()->getFlashdata('errors'); ?>
                                <form class="user" action="/admin/auth/loginProcess" method="post">
                                    <?= csrf_field(); ?>
                                    <?php if (session()->getFlashdata('error')) : ?>
                                        <div class="alert alert-danger"><?= session()->getFlashdata('error'); ?></div>
                                    <?php endif; ?>
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user <?= isset($errors['username']) ? 'is-invalid' : '' ?>" value="<?= old('username') ?>"
                                            id="exampleInputEmail" id="username" name="username" placeholder="Enter Your Username...">
                                        <?php if (isset($errors['username'])) : ?>
                                            <div class="invalid-feedback"><?= $errors['username']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                            id="password" name="password" placeholder="Enter Your Password">
                                        <?php if (isset($errors['password'])) : ?>
                                            <div class="invalid-feedback"><?= $errors['password']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Login
                                    </button>
                                </form>
                                <hr>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<?= $this->endSection(''); ?>