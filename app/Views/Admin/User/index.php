<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Manajemen User - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Daftar User</h1>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

        <!-- Tombol Tambah User -->
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Tambah User
    </a>

    <!-- Tabel Daftar User -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List User</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $user['username'] ?></td> <!-- Menampilkan username -->
                                <td><?= ucfirst($user['role']) ?></td> <!-- Menampilkan role -->
                                <td>
                                    <?= $user['status'] == 'active' ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Non-aktif</span>' ?>
                                </td>
                                <td>
                                    <!-- Tombol untuk toggle status user -->
                                    <a href="<?= base_url('admin/users/toggleStatus/'.$user['id']) ?>" class="btn btn-warning btn-sm">
                                        <?= $user['status'] == 'active' ? 'Non-aktifkan' : 'Aktifkan' ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
