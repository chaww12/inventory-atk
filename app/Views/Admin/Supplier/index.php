<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Supplier - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Daftar Supplier</h1>

    <!-- Tampilkan pesan jika ada -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('/admin/supplier/create') ?>" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Tambah Supplier
    </a>

    <!-- Tabel Supplier -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List Supplier</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Supplier</th>
                            <th>Kode Supplier</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>  <!-- Kolom untuk tombol Edit dan Hapus -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($suppliers as $supplier): ?>
                            <tr>
                                <td><?= $no++ ?></td> <!-- Nomor urut -->
                                <td><?= $supplier['name'] ?></td>
                                <td><?= $supplier['code'] ?></td>
                                <td><?= $supplier['phone'] ?></td>
                                <td><?= $supplier['address'] ?></td>
                                <td>
                                    <!-- Tombol Edit -->
                                    <a href="<?= base_url('/admin/supplier/edit/'.$supplier['id']) ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <!-- Tombol Hapus -->
                                    <a href="<?= base_url('/admin/supplier/delete/'.$supplier['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">
                                        <i class="fas fa-trash"></i> Hapus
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
