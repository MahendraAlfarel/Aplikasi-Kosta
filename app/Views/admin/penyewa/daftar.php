<?= $this->extend('layout/admin/template'); ?>

<?= $this->section('content'); ?>
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar Penyewa</h1>
<p class="mb-4">Daftar Penyewa Pada Kosta</p>
<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('pesan'); ?>
    </div>
<?php endif; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
        <h5 class=" m-0 font-weight-bold text-primary">Data Penyewa</h5>
        <form class="ml-md-3 my-2 my-md-0 mw-100 navbar-search" action="" method="post">
            <div class="input-group">
                <input type="text" class="form-control small" placeholder="Cari Penyewa..."
                    aria-label="Search" aria-describedby="basic-addon2" name="keyword">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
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
                    <?php foreach ($penyewa as $p) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $p['nama']; ?></td>
                            <td><?= $p['no_hp']; ?></td>
                            <td><?= $p['jk']; ?></td>
                            <td>
                                <a href="<?= base_url('admin/penyewa/') . $p['id']; ?>" class="btn btn-primary">Detail</a>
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