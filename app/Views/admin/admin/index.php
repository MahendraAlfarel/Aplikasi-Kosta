<?= $this->extend('layout/admin/template'); ?>

<?= $this->section('content'); ?>
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar Admin</h1>
<p class="mb-4">Daftar Admin Pada Kosta</p>
<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('pesan'); ?>
    </div>
<?php endif; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
        <h5 class=" m-0 font-weight-bold text-primary">Data Admin</h5>
        <a href="/admin/admin/tambah" class="btn btn-outline-primary">Tambah Data Admin</a>
    </div>
    <div class="card-body">
        <div class="input-group mb-3">
            <form class="my-2 my-md-0 mw-100 navbar-search" action="" method="post">
                <div class="input-group">
                    <input type="text" class="form-control small" placeholder="Cari Nama Admin..."
                        aria-label="Search" aria-describedby="basic-addon2" name="keyword">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit" name="submit">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>No Headpone</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1 + (5 * ($currentPage - 1)); ?>
                    <?php foreach ($admin as $a) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $a['nama']; ?></td>
                            <td><?= $a['no_hp']; ?></td>
                            <td><?= $a['jk']; ?></td>
                            <td>
                                <a href="<?= base_url('admin/admin/') . $a['id']; ?>" class="btn btn-primary">Detail</a>
                                <a href="<?= base_url('admin/admin/ubah/') . $a['id']; ?>" class="btn btn-warning">Edit</a>
                                <form action="<?= base_url('admin/admin/') . $a['id']; ?>" method="post" class="d-inline">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?= $pager->links('penyewa', 'pagination'); ?>
        </div>
    </div>
</div>

<?= $this->endSection(''); ?>